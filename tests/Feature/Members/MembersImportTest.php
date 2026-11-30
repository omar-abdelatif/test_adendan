<?php

namespace Tests\Feature\Members;

use App\Models\Subscribers;
use App\Modules\Members\Application\Queries\MemberReports;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Testing\TestResponse;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\Concerns\ActsAsStaff;
use Tests\TestCase;

class MembersImportTest extends TestCase
{
    use ActsAsStaff, RefreshDatabase;

    public function test_a_stray_cell_in_the_last_column_does_not_hang_the_import(): void
    {
        $sheet = ($book = new Spreadsheet)->getActiveSheet();
        $sheet->fromArray([
            ['member_id', 'name', 'ssn', 'birthdate', 'mobile_no'],
            [7, 'عضو سبعة', '29001011234567', '1990-01-01', '1012345678'],
            [8, 'عضو تمانية', '29001011234568', '1990-01-01', '1012345679'],
        ]);
        $sheet->setCellValue('XFD1500', ' ');

        $memory = memory_get_usage();
        memory_reset_peak_usage();
        $this->upload($book)->assertRedirect();

        $this->assertSame(2, Subscribers::count());
        // Reading all 1,500 x 16,384 cells took more than a gigabyte.
        $this->assertLessThan(150 * 1024 * 1024, memory_get_peak_usage() - $memory);
    }

    public function test_members_with_missing_or_repeated_numbers_are_imported(): void
    {
        ($book = new Spreadsheet)->getActiveSheet()->fromArray([
            ['member_id', 'name', 'ssn', 'birthdate', 'mobile_no'],
            [1, 'كامل', '29001011234567', '1990-01-01', '1012345678'],
            [2, 'ناقص', 0, null, 0],
            [3, 'ناقص برضه', '0', null, '0'],
            [4, 'مكرر', '29001011234567', null, '1012345678'],
            [5, null, 0, null, 0],
        ], null, 'A1', true);

        $message = $this->upload($book)->assertSessionHasNoErrors()->getSession()->get('message');

        $this->assertSame(4, Subscribers::count());
        $this->assertSame(29001011234567, (int) Subscribers::where('member_id', 1)->value('ssn'));
        foreach ([2, 3, 4] as $id) {
            $member = Subscribers::where('member_id', $id)->first();
            $this->assertNull($member->ssn);
            $this->assertNull($member->mobile_no);
            $this->assertNull($member->birthdate);
        }
        $this->assertStringContainsString('تم استيراد 4 عضو', $message);
        $this->assertStringContainsString('3 ناقصهم الرقم القومي', $message);
        $this->assertStringContainsString('لأعضاء: 4', $message);
        $this->assertStringContainsString('1 صف من غير اسم', $message);
    }

    public function test_empty_cells_do_not_erase_what_is_on_file(): void
    {
        $member = Subscribers::factory()->create(['address' => 'عنوان مسجل']);
        ($book = new Spreadsheet)->getActiveSheet()->fromArray([
            ['member_id', 'name', 'ssn', 'birthdate', 'mobile_no', 'address'],
            [$member->member_id, 'اسم جديد', 0, null, 0, null],
        ], null, 'A1', true);

        $this->upload($book);

        $fresh = $member->fresh();
        $this->assertSame('اسم جديد', $fresh->name);
        $this->assertSame('عنوان مسجل', $fresh->address);
        $this->assertSame((int) $member->ssn, (int) $fresh->ssn);
        $this->assertSame((int) $member->mobile_no, (int) $fresh->mobile_no);
        $this->assertEquals($member->fresh()->birthdate, $fresh->birthdate);
    }

    public function test_incomplete_members_show_in_the_report_and_can_be_edited(): void
    {
        $member = Subscribers::factory()->create(['ssn' => null, 'mobile_no' => null, 'birthdate' => null]);
        $this->actingAsStaff('المشتركين', 'التقارير');

        foreach (['/admin/subscribers/subscribers/all', "/admin/subscribers/update/{$member->id}", "/admin/subscribers/preview/{$member->id}"] as $page) {
            $this->get($page)->assertOk();
        }
        $this->assertSame(1, app(MemberReports::class)->incomplete()['incompleteSSNCount']);
        $this->assertSame(1, app(MemberReports::class)->incomplete()['incompleteMobileCount']);

        $edit = ['id' => $member->id, 'member_id' => $member->member_id, 'name' => $member->name];
        $this->post('/admin/subscribers/update', [...$edit, 'birthdate' => '1980-05-01'])->assertSessionHasNoErrors();
        $this->assertStringStartsWith('1980-05-01', (string) $member->fresh()->birthdate);

        // Once known, the number stays required.
        $this->post('/admin/subscribers/update', [...$edit, 'ssn' => '28005011234567', 'mobile_no' => '01012345678'])->assertSessionHasNoErrors();
        $this->post('/admin/subscribers/update', $edit)->assertSessionHasErrors(['ssn', 'mobile_no']);
    }

    private function upload(Spreadsheet $book): TestResponse
    {
        $path = tempnam(sys_get_temp_dir(), 'members').'.xlsx';
        (new Xlsx($book))->save($path);
        $this->actingAsStaff('المشتركين');

        try {
            return $this->post('/admin/subscribers/bulk_upload', ['import' => new UploadedFile($path, 'members.xlsx', null, null, true)]);
        } finally {
            unlink($path);
        }
    }
}
