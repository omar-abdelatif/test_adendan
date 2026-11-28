<?php

namespace Tests\Feature\Messaging;

use App\Models\Due;
use App\Models\MemberNotification;
use App\Models\SMSFEES;
use App\Models\Subscribers;
use App\Models\TotalSafe;
use App\Models\UserUpdateStaging;
use App\Modules\Finance\Application\Actions\IssueDues;
use App\Modules\Finance\Application\Actions\PayDue;
use App\Modules\Finance\Domain\Enums\Channel;
use App\Modules\Finance\Domain\Enums\DueType;
use App\Modules\Messaging\Application\SmsSubscriptions;
use App\Modules\Messaging\Domain\PushNotifier;
use App\Modules\Messaging\Infrastructure\FcmPushNotifier;
use App\Modules\Shared\Domain\Money;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\ActsAsStaff;
use Tests\Fakes\FakePushNotifier;
use Tests\TestCase;

class MemberNotificationsTest extends TestCase
{
    use ActsAsStaff, RefreshDatabase;

    private FakePushNotifier $push;

    protected function setUp(): void
    {
        parent::setUp();
        $this->push = new FakePushNotifier;
        $this->app->instance(PushNotifier::class, $this->push);
        TotalSafe::create(['amount' => 0]);
    }

    /** @return Collection<int, MemberNotification> */
    private function inbox(Subscribers $member): Collection
    {
        return MemberNotification::where('member_id', $member->member_id)->orderBy('id')->get();
    }

    public function test_issuing_a_subscription_tells_every_member_and_pushes_to_their_phone(): void
    {
        $withPhone = Subscribers::factory()->create(['fcm_token' => 'device-1']);
        $withoutPhone = Subscribers::factory()->create(['fcm_token' => null]);

        app(IssueDues::class)->handle(DueType::Subscription, '2027', Money::pounds(300));

        foreach ([$withPhone, $withoutPhone] as $member) {
            $notice = $this->inbox($member)->sole();
            $this->assertSame('due_issued', $notice->type);
            $this->assertSame('اتنزّل عليك اشتراك 2027 بقيمة 300 ج.م. تقدر تسدده من التطبيق.', $notice->body);
        }
        $this->assertCount(1, $this->push->sent);
        $this->assertSame('device-1', $this->push->sent[0]['token']);
        $this->assertSame('due_issued', $this->push->sent[0]['data']['type']);
    }

    public function test_a_donation_due_is_announced_by_its_name(): void
    {
        $member = Subscribers::factory()->create();

        app(IssueDues::class)->handle(DueType::Donation, 'تبرع تنمية', Money::pounds(100));

        $notice = $this->inbox($member)->sole();
        $this->assertSame('مستحقات تبرع جديدة', $notice->title);
        $this->assertStringContainsString('تبرع تنمية بقيمة 100', $notice->body);
    }

    public function test_paying_at_the_office_tells_the_member_what_is_left(): void
    {
        $member = Subscribers::factory()->create();
        $due = Due::factory()->forMember($member)->create(['item' => '2027']);

        app(PayDue::class)->handle($due, Money::pounds(100), now(), 'كاش');

        $this->assertSame('100 ج.م - 2027. المتبقي 200 ج.م', $this->inbox($member)->sole()->body);
    }

    public function test_an_online_payment_is_not_announced_twice_by_pay_due(): void
    {
        $member = Subscribers::factory()->create();
        $due = Due::factory()->forMember($member)->create();

        app(PayDue::class)->handle($due, Money::pounds(300), now(), 'card', Channel::Online);

        $this->assertCount(0, $this->inbox($member));
    }

    public function test_approving_and_declining_a_data_request_tell_the_member(): void
    {
        $this->actingAsStaff('المستخدمين');
        $member = Subscribers::factory()->create();

        UserUpdateStaging::create(['member_id' => $member->member_id, 'address' => 'القاهرة']);
        $this->postJson('/admin/users/update_request', ['member_id' => $member->member_id, 'address' => 'القاهرة'])->assertOk();

        $staging = UserUpdateStaging::create(['member_id' => $member->member_id, 'address' => 'أسوان']);
        $this->deleteJson("/admin/users/decline_update_request/{$staging->id}")->assertOk();

        $this->assertSame(['profile_approved', 'profile_declined'], $this->inbox($member)->pluck('type')->all());
    }

    public function test_activating_sms_at_the_office_tells_the_member_the_number(): void
    {
        SMSFEES::create(['item' => 'رسائل', 'amount' => 60]);
        $member = Subscribers::factory()->create();

        app(SmsSubscriptions::class)->subscribeAtOffice($member->member_id, '01198765432');

        $notice = $this->inbox($member)->sole();
        $this->assertSame('تم تفعيل خدمة الرسائل', $notice->title);
        $this->assertStringContainsString('01198765432', $notice->body);
    }

    public function test_a_failing_push_never_breaks_the_dashboard_action(): void
    {
        $this->push->fails = true;
        $member = Subscribers::factory()->create(['fcm_token' => 'device-1']);

        $this->assertSame(1, app(IssueDues::class)->handle(DueType::Subscription, '2027', Money::pounds(300)));
        $this->assertCount(1, $this->inbox($member));
    }

    public function test_without_firebase_keys_nothing_is_sent_and_nothing_throws(): void
    {
        $this->assertTrue((new FcmPushNotifier(['credentials' => '', 'project_id' => '']))->send('device-1', 'عنوان', 'نص'));
    }

    public function test_the_member_reads_their_own_inbox_and_marks_it_read(): void
    {
        $member = Subscribers::factory()->create();
        $other = Subscribers::factory()->create();
        app(IssueDues::class)->handle(DueType::Subscription, '2027', Money::pounds(300));
        Sanctum::actingAs($member);

        $this->getJson('/api/notifications')
            ->assertOk()
            ->assertJsonCount(1, 'notifications')
            ->assertJsonPath('notifications.0.type', 'due_issued')
            ->assertJsonPath('notifications.0.read', false)
            ->assertJsonPath('unread', 1);

        $this->postJson('/api/notifications/read')->assertOk()->assertJson(['unread' => 0]);
        $this->getJson('/api/notifications')->assertJsonPath('unread', 0)->assertJsonPath('notifications.0.read', true);
        $this->assertNull(MemberNotification::where('member_id', $other->member_id)->first()->read_at);
    }
}
