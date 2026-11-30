<?php

namespace App\Modules\Members\Infrastructure\Imports;

use App\Models\Subscribers;
use App\Modules\Shared\Infrastructure\Excel\ExcelValues as Value;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithColumnLimit;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Creates or updates members from a spreadsheet, matched on member_id.
 *
 * Members may come without a national ID, mobile or birth date (an empty cell
 * or 0). A number another member already has is left out, not refused. Cells
 * that are empty never erase what an existing member's file holds. Rows without
 * a member id, or a new member without a name, are skipped.
 */
class MembersImport implements SkipsEmptyRows, ToCollection, WithColumnLimit, WithHeadingRow
{
    public int $imported = 0;

    public int $skipped = 0;

    /** @var array<string, int> field => how many of the sheet's members have no value for it */
    public array $missing = ['ssn' => 0, 'mobile_no' => 0, 'birthdate' => 0];

    /** @var array<string, list<int>> field => member ids whose number belongs to someone else */
    public array $repeated = ['ssn' => [], 'mobile_no' => []];

    private const TEXT_COLUMNS = [
        'nickname', 'address', 'educational_qualification', 'qualification_date', 'job',
        'job_destination', 'job_tel', 'job_address', 'home_tel', 'martial_status', 'membership_type',
    ];

    /**
     * The form has 16 columns. A stray or formatted cell far to the right (Excel's
     * last column is XFD) must not make every row 16,384 cells wide.
     */
    public function endColumn(): string
    {
        return 'Z';
    }

    public function collection(Collection $rows): void
    {
        $members = Subscribers::all()->keyBy('member_id');
        $owners = [];
        foreach (['ssn', 'mobile_no'] as $field) {
            $owners[$field] = $members->filter(fn (Subscribers $m) => (int) $m->{$field} > 0)
                ->mapWithKeys(fn (Subscribers $m) => [(int) $m->{$field} => (int) $m->member_id])->all();
        }

        foreach ($rows as $row) {
            $memberId = Value::integer($row['member_id'] ?? null);
            if ($memberId === null) {
                continue;
            }

            $member = $members->get($memberId) ?? new Subscribers(['member_id' => $memberId]);
            $name = Value::text($row['name'] ?? null);
            if ($name === null && ! $member->exists) {
                $this->skipped++;

                continue;
            }

            $attributes = [
                'name' => $name,
                'slug' => $name ? Str::slug($name).'-'.$memberId : null,
                'birthdate' => Value::date($row['birthdate'] ?? null),
            ];
            foreach (self::TEXT_COLUMNS as $column) {
                $attributes[$column] = Value::text($row[$column] ?? null);
            }
            foreach (['ssn', 'mobile_no'] as $field) {
                $attributes[$field] = $this->ownNumber($field, Value::integer($row[$field] ?? null), $memberId, $owners);
            }

            $member->fill(array_filter($attributes, fn ($value) => $value !== null))->save();
            $members->put($memberId, $member);
            $this->imported++;

            foreach (array_keys($this->missing) as $field) {
                if (in_array((string) $member->{$field}, ['', '0'], true)) {
                    $this->missing[$field]++;
                }
            }
        }
    }

    /** What staff still have to complete, for the message after the upload. */
    public function notes(): string
    {
        $labels = ['ssn' => 'الرقم القومي', 'mobile_no' => 'رقم المحمول', 'birthdate' => 'تاريخ الميلاد'];
        $notes = [];
        foreach (array_filter($this->missing) as $field => $count) {
            $notes[] = "{$count} ناقصهم {$labels[$field]}";
        }
        foreach (array_filter($this->repeated) as $field => $ids) {
            $notes[] = "{$labels[$field]} مكرر فاترفع من غيره لأعضاء: ".implode('، ', array_slice($ids, 0, 10)).(count($ids) > 10 ? ' وغيرهم' : '');
        }
        if ($this->skipped) {
            $notes[] = "{$this->skipped} صف من غير اسم اتساب";
        }

        return implode('. ', $notes);
    }

    /**
     * The number, or null when it is missing (empty or 0) or another member's.
     *
     * @param  array<string, array<int, int>>  $owners  field => number => member id
     */
    private function ownNumber(string $field, ?int $number, int $memberId, array &$owners): ?int
    {
        if ($number === null || $number <= 0) {
            return null;
        }

        $owner = $owners[$field][$number] ??= $memberId;
        if ($owner !== $memberId) {
            $this->repeated[$field][] = $memberId;

            return null;
        }

        return $number;
    }
}
