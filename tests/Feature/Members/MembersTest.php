<?php

namespace Tests\Feature\Members;

use App\Models\CostYears;
use App\Models\Due;
use App\Models\PaymentTransaction;
use App\Models\Subscribers;
use App\Models\TotalSafe;
use App\Modules\Access\Domain\Permissions;
use App\Modules\Finance\Domain\FiscalCalendar;
use App\Modules\Members\Application\Actions\IssueAppPasswords;
use App\Modules\Messaging\Application\Jobs\SendSms;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\Concerns\ActsAsStaff;
use Tests\TestCase;

class MembersTest extends TestCase
{
    use ActsAsStaff, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        TotalSafe::create(['amount' => 0]);
    }

    private function form(array $overrides = []): array
    {
        return array_merge([
            'member_id' => 501, 'name' => 'محمد أحمد', 'ssn' => '29001011234567', 'mobile_no' => '01012345678',
            'birthdate' => '1990-01-01', 'address' => 'أدندان', 'inv_no' => 1200,
        ], $overrides);
    }

    public function test_registering_a_member_records_fees_in_the_safe_and_starting_dues(): void
    {
        $this->actingAsStaff('المشتركين');
        $year = app(FiscalCalendar::class)->subscriptionYear(now());
        CostYears::factory()->create(['year' => $year, 'cost' => 360]);
        $months = app(FiscalCalendar::class)->remainingMonths(now());

        $this->post('/admin/subscribers/store', $this->form())->assertSessionHasNoErrors()->assertSessionHas('alert-type', 'success');

        $member = Subscribers::sole();
        $this->assertSame(1, (int) $member->status);
        $this->assertStringEndsWith('-501', $member->slug);
        $first = 360 / 12 * $months + 50;
        $this->assertEqualsCanonicalizing([(int) round($first), 40], PaymentTransaction::pluck('amount')->all());
        // Both payments are cash in the safe (the annual donation used to be left out).
        $this->assertSame((int) round($first) + 40, (int) TotalSafe::first()->amount);
        $this->assertSame(2, Due::where('member_id', 501)->where('transaction_type', 'تبرعات')->count());
    }

    public function test_registration_needs_this_years_price(): void
    {
        $this->actingAsStaff('المشتركين');

        $this->post('/admin/subscribers/store', $this->form())->assertSessionHas('alert-type', 'error');

        $this->assertSame(0, Subscribers::count());
    }

    public function test_national_id_and_mobile_must_be_unique(): void
    {
        $this->actingAsStaff('المشتركين');
        Subscribers::factory()->create(['ssn' => 29001011234567, 'mobile_no' => 1012345678]);

        $this->post('/admin/subscribers/store', $this->form())->assertSessionHasErrors(['ssn', 'mobile_no']);
    }

    public function test_marking_a_member_deceased_clears_their_dues(): void
    {
        $this->actingAsStaff('المشتركين');
        $member = Subscribers::factory()->create(['member_id' => 501]);
        Due::factory()->forMember($member)->count(2)->create();

        $this->post('/admin/subscribers/update', $this->form([
            'id' => $member->id, 'ssn' => (string) $member->ssn, 'mobile_no' => '0'.$member->mobile_no, 'status' => 'on', 'name' => 'اسم جديد',
        ]))->assertSessionHasNoErrors();

        $this->assertSame(2, (int) $member->fresh()->status);
        $this->assertSame('اسم جديد', $member->fresh()->name);
        $this->assertSame(0, Due::count());
    }

    public function test_a_member_with_payments_cannot_be_deleted(): void
    {
        $this->actingAsStaff('المشتركين');
        $member = Subscribers::factory()->create();
        PaymentTransaction::factory()->create(['member_id' => $member->member_id]);

        $this->delete("/admin/subscribers/delete/{$member->id}")->assertSessionHas('alert-type', 'error');

        $this->assertNotNull($member->fresh());
        $this->assertSame(1, PaymentTransaction::count());
    }

    public function test_a_member_without_payments_can_be_deleted(): void
    {
        $this->actingAsStaff('المشتركين');
        $member = Subscribers::factory()->create();
        Due::factory()->forMember($member)->create();

        $this->delete("/admin/subscribers/delete/{$member->id}")->assertSessionHas('alert-type', 'success');

        $this->assertNull($member->fresh());
        $this->assertSame(0, Due::count());
    }

    public function test_member_table_escapes_names(): void
    {
        $this->actingAsStaff('المشتركين');
        Subscribers::factory()->create(['name' => '<script>alert(1)</script>']);

        $html = $this->getJson('/admin/subscribers/subscribers/ajax/data/subscribers?draw=1&start=0&length=10')
            ->assertOk()
            ->json('data.0.row');

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function test_member_preview_shows_the_file_and_what_is_missing(): void
    {
        $this->actingAsStaff('المشتركين');
        $member = Subscribers::factory()->create([
            'name' => '<b>حسن</b> بشير', 'job' => 'مهندس', 'job_destination' => 'بنك مصر', 'martial_status' => 'متزوج',
            'educational_qualification' => 'بكالوريوس علوم', 'img' => null, 'id_img' => null, 'address' => '',
        ]);
        $member->update(['mobile_no' => 1223456789]);

        $html = $this->get("/admin/subscribers/preview/{$member->id}")->assertOk()->getContent();

        $this->assertStringNotContainsString('<b>حسن</b>', $html);
        $this->assertStringContainsString('&lt;b&gt;حسن&lt;/b&gt; بشير', $html);
        $this->assertStringContainsString('بنك مصر', $html);
        $this->assertStringContainsString('href="tel:01223456789"', $html);
        // photo, ID image and address are missing: 7 of 10 fields
        $this->assertStringContainsString('الملف 70% كامل', $html);
        $this->assertStringContainsString('ناقص: الصورة الشخصية، صورة البطاقة، العنوان', $html);
        $this->assertStringContainsString('اتعدل: رقم المحمول', $html);
    }

    public function test_bulk_operations_open_from_a_drawer_by_permission(): void
    {
        $this->actingAsStaff('المشتركين');
        $this->get('/admin/subscribers/subscribers/all')->assertOk()->assertDontSee('id="bulk-drawer"', false);

        $this->actingAsStaff('المشتركين', 'مديونية الاشتراك');
        $this->get('/admin/subscribers/subscribers/all')->assertOk()
            ->assertSee('id="bulk-drawer"', false)
            ->assertSee('data-nb-start="#bulk-year-dues"', false)
            ->assertDontSee('data-nb-start="#generate-passwords"', false);
    }

    public function test_member_preview_needs_the_members_permission(): void
    {
        $member = Subscribers::factory()->create();

        $this->actingAsStaff('الأخبار');
        $this->get("/admin/subscribers/preview/{$member->id}")->assertForbidden();

        $this->actingAsStaff('المشتركين');
        $this->get('/admin/subscribers/preview/999999')->assertNotFound();
    }

    public function test_members_page_renders(): void
    {
        $this->actingAsStaff('المشتركين');
        $member = Subscribers::factory()->create();

        $this->get('/admin/subscribers/subscribers/all')->assertOk();
        $this->get("/admin/subscribers/update/{$member->id}")->assertOk();
    }

    public function test_app_passwords_come_back_to_staff_without_any_sms(): void
    {
        Bus::fake();
        $this->actingAsMaster();
        $member = Subscribers::factory()->create(['ssn' => 29501011234567]);
        $shortId = Subscribers::factory()->create(['ssn' => 2950101123456]);
        $deceased = Subscribers::factory()->create(['ssn' => 29501011234568, 'status' => 2]);

        $response = $this->postJson('/admin/subscribers/generate-passwords')->assertOk()
            ->assertJson(['total' => 1, 'next' => null])->assertJsonCount(1, 'members')
            ->assertJsonPath('members.0.member_id', (int) $member->member_id)
            ->assertJsonPath('members.0.ssn', '29501011234567');

        $password = $response->json('members.0.password');
        $this->assertMatchesRegularExpression('/^[1-9]\d{7}$/', $password);
        $this->assertTrue(Hash::check($password, $member->fresh()->password));
        $this->assertNull($shortId->fresh()->password);
        $this->assertNull($deceased->fresh()->password);
        Bus::assertNothingDispatched();

        // The file's details sign the member in to the app.
        $this->postJson('/api/member/login', ['ssn' => '29501011234567', 'password' => $password])->assertOk();
    }

    public function test_app_passwords_are_made_in_batches_and_never_twice(): void
    {
        $this->actingAsMaster();
        foreach (range(1, IssueAppPasswords::BATCH + 2) as $i) {
            Subscribers::factory()->create(['ssn' => 29501010000000 + $i]);
        }

        $first = $this->postJson('/admin/subscribers/generate-passwords')->assertOk()->assertJsonCount(IssueAppPasswords::BATCH, 'members');
        $this->postJson('/admin/subscribers/generate-passwords', ['after' => $first->json('next')])->assertOk()
            ->assertJsonCount(2, 'members')->assertJson(['next' => null]);

        $this->postJson('/admin/subscribers/generate-passwords')->assertOk()->assertJson(['members' => [], 'next' => null, 'total' => 0]);
    }

    public function test_members_with_an_unused_password_get_a_new_one_only_when_asked(): void
    {
        $this->actingAsMaster();
        $unused = Subscribers::factory()->create(['ssn' => 29501010000001]);
        $signedIn = Subscribers::factory()->create(['ssn' => 29501010000002]);
        foreach ([$unused, $signedIn] as $member) {
            $member->forceFill(['password' => Hash::make('old-password')])->save();
        }
        $signedIn->createToken('subscriber_token');

        $this->postJson('/admin/subscribers/generate-passwords')->assertOk()->assertJson(['total' => 0]);
        $this->postJson('/admin/subscribers/generate-passwords', ['unused' => 1])->assertOk()->assertJson(['total' => 1]);

        $this->assertFalse(Hash::check('old-password', $unused->fresh()->password));
        $this->assertTrue(Hash::check('old-password', $signedIn->fresh()->password));
    }

    public function test_only_the_master_role_makes_app_passwords(): void
    {
        $member = Subscribers::factory()->create(['ssn' => 29501011234567]);

        $this->actingAsStaff('المشتركين');
        $this->postJson('/admin/subscribers/generate-passwords')->assertForbidden();

        $this->assertNull($member->fresh()->password);
    }

    private function actingAsMaster(): void
    {
        Role::findOrCreate(Permissions::SUPER_ROLE, 'web');
        $this->actingAsStaff()->assignRole(Permissions::SUPER_ROLE);
    }

    public function test_guessable_passwords_are_found_and_replaced(): void
    {
        Bus::fake();
        $weak = Subscribers::factory()->create();
        $weak->forceFill(['password' => Hash::make(IssueAppPasswords::legacyPassword($weak))])->save();
        Subscribers::factory()->create()->forceFill(['password' => Hash::make('strong-random')])->save();

        $this->artisan('members:replace-guessable-passwords')->expectsOutputToContain('1 members')->assertSuccessful();
        Bus::assertNothingDispatched();

        $this->artisan('members:replace-guessable-passwords --force')->assertSuccessful();
        $this->assertFalse(Hash::check(IssueAppPasswords::legacyPassword($weak), $weak->fresh()->password));
        Bus::assertDispatchedTimes(SendSms::class, 1);
    }
}
