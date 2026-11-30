<?php

namespace Tests\Feature\Members;

use App\Models\Subscribers;
use App\Models\UserUpdateStaging;
use App\Modules\Members\Application\Queries\MemberReports;
use App\Modules\Members\Domain\MemberStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\ActsAsStaff;
use Tests\TestCase;

class ProfileChangesTest extends TestCase
{
    use ActsAsStaff, RefreshDatabase;

    public function test_app_request_is_applied_only_when_one_is_waiting(): void
    {
        $this->actingAsStaff('المستخدمين');
        $member = Subscribers::factory()->create();
        $form = ['member_id' => $member->member_id, 'name' => 'الاسم المعدل', 'job_title' => 'مهندس'];

        $this->postJson('/admin/users/update_request', $form)->assertNotFound();

        UserUpdateStaging::create(['member_id' => $member->member_id, 'name' => 'الاسم المعدل']);
        $this->postJson('/admin/users/update_request', $form)->assertOk();

        $this->assertSame('الاسم المعدل', $member->fresh()->name);
        $this->assertSame('مهندس', $member->fresh()->job);
        $this->assertSame(0, UserUpdateStaging::count());
    }

    public function test_member_sends_update_from_the_app_and_sees_only_their_own_status(): void
    {
        $member = Subscribers::factory()->create();
        $other = Subscribers::factory()->create();
        UserUpdateStaging::create(['member_id' => $other->member_id, 'name' => 'x']);
        Sanctum::actingAs($member);

        // Asking about another member's id still answers for the logged-in member.
        $this->getJson("/api/user/update_is_pending/{$other->member_id}")->assertJson(['success' => false]);

        $this->putJson('/api/user/update', ['ssn' => '29001011234500', 'job_title' => 'طبيب'])->assertOk();
        $this->putJson('/api/user/update', ['job_title' => 'آخر'])->assertStatus(409);
        $this->getJson('/api/user/update_is_pending/0')->assertJson(['success' => true]);
    }

    public function test_only_the_fields_the_member_changed_are_sent_for_review(): void
    {
        $member = Subscribers::factory()->create([
            'mobile_no' => 1012345678, 'address' => 'أسوان', 'ssn' => '29001011234500', 'birthdate' => '1990-05-01', 'job' => 'مهندس',
        ]);
        Sanctum::actingAs($member);

        // The app sends every field; only the phone and the address differ.
        $this->putJson('/api/user/update', [
            'name' => $member->name, 'mobile_no' => '01198765432', 'address' => 'القاهرة',
            'ssn' => '29001011234500', 'birth_date' => '1990-05-01', 'job_title' => 'مهندس',
        ])->assertOk();

        $staged = UserUpdateStaging::sole();
        $this->assertSame('01198765432', (string) $staged->mobile_no);
        $this->assertSame('القاهرة', $staged->address);
        $this->assertNull($staged->name);
        $this->assertNull($staged->ssn);
        $this->assertNull($staged->birth_date);
        $this->assertNull($staged->job_title);
    }

    public function test_the_same_phone_without_its_leading_zero_is_not_a_change(): void
    {
        $member = Subscribers::factory()->create(['mobile_no' => 1012345678]);
        Sanctum::actingAs($member);

        $this->putJson('/api/user/update', ['mobile_no' => '01012345678'])
            ->assertStatus(422)->assertJsonPath('message', 'لم تقم بتعديل أي بيانات.');
        $this->assertSame(0, UserUpdateStaging::count());
    }

    public function test_a_wrong_phone_is_reported_on_its_field(): void
    {
        Sanctum::actingAs(Subscribers::factory()->create());

        $this->putJson('/api/user/update', ['mobile_no' => '0101234'])
            ->assertStatus(422)
            ->assertJsonPath('errors.mobile_no.0', 'رقم الهاتف غير صحيح، اكتب 11 رقم يبدأ بـ 010 أو 011 أو 012 أو 015');
        $this->assertSame(0, UserUpdateStaging::count());
    }

    public function test_older_apps_sending_job_and_birthdate_still_work(): void
    {
        $member = Subscribers::factory()->create(['job' => 'مهندس', 'birthdate' => '1990-05-01']);
        Sanctum::actingAs($member);

        $this->putJson('/api/user/update', ['job' => 'طبيب', 'birthdate' => '1991-02-03'])->assertOk();

        $staged = UserUpdateStaging::sole();
        $this->assertSame('طبيب', $staged->job_title);
        $this->assertStringStartsWith('1991-02-03', (string) $staged->birth_date);
    }

    public function test_staff_approve_a_request_without_a_name(): void
    {
        $this->actingAsStaff('المستخدمين');
        $member = Subscribers::factory()->create(['name' => 'الاسم القديم']);
        UserUpdateStaging::create(['member_id' => $member->member_id, 'address' => 'القاهرة']);

        $this->postJson('/admin/users/update_request', ['member_id' => $member->member_id, 'name' => '', 'address' => 'القاهرة'])->assertOk();

        $this->assertSame('الاسم القديم', $member->fresh()->name);
        $this->assertSame('القاهرة', $member->fresh()->address);
    }

    public function test_approving_an_old_style_request_with_the_phone_missing_its_zero_works(): void
    {
        $this->actingAsStaff('المستخدمين');
        $member = Subscribers::factory()->create(['mobile_no' => 1012345678, 'address' => 'أسوان']);
        // Requests saved before only-changes were stored copy every field,
        // including the phone as the database keeps it (no leading 0).
        UserUpdateStaging::create(['member_id' => $member->member_id, 'name' => $member->name, 'mobile_no' => '1012345678', 'address' => 'القاهرة']);

        $this->postJson('/admin/users/update_request', [
            'member_id' => $member->member_id, 'name' => $member->name, 'mobile_no' => '1012345678', 'address' => 'القاهرة',
            'ssn' => '', 'job_title' => '', 'birthdate' => '',
        ])->assertOk();

        $this->assertSame('القاهرة', $member->fresh()->address);
        $this->assertSame(0, UserUpdateStaging::count());
    }

    public function test_membership_type_can_be_requested_and_approved(): void
    {
        $member = Subscribers::factory()->create(['membership_type' => 'عامل']);
        Sanctum::actingAs($member);

        $this->putJson('/api/user/update', ['membership_type' => 'غير ذلك'])
            ->assertStatus(422)->assertJsonPath('errors.membership_type.0', 'نوع العضوية لازم يكون عامل أو إنتساب');
        $this->putJson('/api/user/update', ['membership_type' => 'إنتساب'])->assertOk();
        $this->assertSame('إنتساب', UserUpdateStaging::sole()->membership_type);

        $this->actingAsStaff('المستخدمين');
        $this->get('/admin/users/update_requests')->assertOk()->assertSee('نوع العضوية');
        $this->postJson('/admin/users/update_request', ['member_id' => $member->member_id, 'membership_type' => 'إنتساب'])->assertOk();
        $this->assertSame('إنتساب', $member->fresh()->membership_type);
    }

    public function test_where_members_live_their_ages_and_jobs_are_tabs_of_one_page(): void
    {
        $this->actingAsStaff('التقارير', 'المستخدمين');
        Subscribers::factory()->create(['name' => 'سيد مهندس', 'job' => 'مهندس', 'address' => 'أسوان', 'membership_type' => 'إنتساب']);

        $this->get('/admin/reports/members?tab=jobs&search=مهندس')
            ->assertOk()
            ->assertSee('السكن والسن والوظائف')
            ->assertSee('وظيفة «مهندس»')
            ->assertSee('سيد مهندس');

        // The old report links open the matching tab with their search.
        $this->get('/admin/reports/jobs?search=مهندس')->assertRedirect(route('reports.members', ['tab' => 'jobs', 'search' => 'مهندس']));
        $this->get('/admin/reports/location?address=أسوان')->assertRedirect(route('reports.members', ['tab' => 'location', 'address' => 'أسوان']));
        $this->get('/admin/reports/age')->assertRedirect(route('reports.members', ['tab' => 'age']));
        $this->get('/admin/reports/associates')->assertRedirect(route('reports.members', ['tab' => 'associates']));
        $this->get('/admin/reports/members?tab=associates')->assertOk()->assertSee('كل المنتسبين')->assertSee('سيد مهندس');
    }

    public function test_searching_a_birth_year_finds_that_year(): void
    {
        $this->actingAsStaff('التقارير');
        Subscribers::factory()->create(['name' => 'مواليد خمسين', 'birthdate' => '1950-05-01']);

        // 1950 and 2000 also read as times of day (19:50, 20:00).
        $this->get('/admin/reports/members?tab=age&birthdate=1950')->assertOk()->assertSee('مواليد خمسين');
        $this->get('/admin/reports/members?tab=age&birthdate=2000')->assertOk()->assertDontSee('مواليد خمسين');
    }

    public function test_the_review_screen_is_gone(): void
    {
        $this->actingAsStaff('التقارير', 'المستخدمين');

        $this->get('/admin/reports/subscribers_data')->assertNotFound();
        $this->get('/admin/reports/incomplete')->assertOk()->assertDontSee('بيانات للمراجعة');
    }

    public function test_incomplete_data_lists_wrong_national_ids_and_missing_birth_dates(): void
    {
        $this->actingAsStaff('التقارير');
        Subscribers::factory()->create(['name' => 'رقمه ناقص', 'ssn' => 12345, 'birthdate' => null]);
        Subscribers::factory()->create(['ssn' => null, 'birthdate' => null, 'status' => MemberStatus::Deceased->value]);

        $report = app(MemberReports::class)->incomplete();

        $this->assertSame(['رقمه ناقص'], $report['wrongSSN']->pluck('name')->all());
        $this->assertCount(1, $report['incompleteBirthdate']);
        $this->assertCount(0, $report['incompleteSSN']);
        $this->get('/admin/reports/incomplete')->assertOk()->assertSee('رقمه ناقص');
    }

    public function test_member_report_pages_render(): void
    {
        $this->actingAsStaff('التقارير', 'المستخدمين');
        Subscribers::factory()->create(['job' => 'مهندس', 'birthdate' => '1990-05-01', 'address' => 'أسوان']);

        foreach (['reports/members?tab=jobs&search=مهندس', 'reports/members', 'reports/members?tab=age&birthdate=1990-01-01', 'reports/members?tab=location&address=أسوان', 'reports/incomplete', 'reports/members?tab=associates', 'users/update_requests'] as $page) {
            $this->get('/admin/'.$page)->assertOk();
        }
    }
}
