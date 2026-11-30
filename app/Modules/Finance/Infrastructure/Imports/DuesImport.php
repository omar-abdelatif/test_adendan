<?php

namespace App\Modules\Finance\Infrastructure\Imports;

use App\Models\Due;
use App\Models\Subscribers;
use App\Modules\Shared\Infrastructure\Excel\ExcelValues as Value;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithColumnLimit;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Members' existing dues from a spreadsheet.
 * Columns: member_id, item, total_amount, amount_paid, amount_remaining, transaction_type.
 *
 * Rows without a member id or item are skipped. So are, and staff are told:
 * rows of a member who is not on file, and a due the member already has (same
 * item and type), so a sheet can be uploaded again after adding the missing
 * members without charging anyone twice or undoing a payment.
 */
class DuesImport implements SkipsEmptyRows, ToCollection, WithCalculatedFormulas, WithColumnLimit, WithHeadingRow
{
    private const IDS_SHOWN = 40;

    public int $imported = 0;

    public int $existing = 0;

    /** @var array<int, int> member id that is not on file => its rows */
    public array $unknown = [];

    /** A stray cell far to the right must not make every row 16,384 cells wide. */
    public function endColumn(): string
    {
        return 'Z';
    }

    public function collection(Collection $rows): void
    {
        $members = Subscribers::pluck('member_id')->flip();
        $onFile = Due::toBase()->get(['member_id', 'item', 'transaction_type'])
            ->mapWithKeys(fn ($due) => [$this->key($due->member_id, $due->item, $due->transaction_type) => true])->all();
        $now = now();
        $dues = [];

        foreach ($rows as $row) {
            $memberId = Value::integer($row['member_id'] ?? null);
            $item = Value::text($row['item'] ?? null);
            if ($memberId === null || $item === null) {
                continue;
            }
            if (! $members->has($memberId)) {
                $this->unknown[$memberId] = ($this->unknown[$memberId] ?? 0) + 1;

                continue;
            }

            $type = Value::text($row['transaction_type'] ?? null) ?? 'إشتراك';
            $key = $this->key($memberId, $item, $type);
            if (isset($onFile[$key])) {
                $this->existing++;

                continue;
            }
            $onFile[$key] = true;

            $total = Value::integer($row['total_amount'] ?? null) ?? 0;
            $paid = Value::integer($row['amount_paid'] ?? null) ?? 0;

            $dues[] = [
                'member_id' => $memberId,
                'item' => $item,
                'total_amount' => $total,
                'amount_paid' => $paid,
                'amount_remaining' => Value::integer($row['amount_remaining'] ?? null) ?? max(0, $total - $paid),
                'transaction_type' => $type,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($dues, 500) as $chunk) {
            Due::insert($chunk);
        }
        $this->imported += count($dues);
    }

    /** What was left out, for the message after the upload. */
    public function notes(): string
    {
        $notes = [];
        if ($this->existing) {
            $notes[] = "{$this->existing} مستحق متسجل قبل كده اتساب زي ما هو";
        }
        if ($this->unknown) {
            $ids = array_keys($this->unknown);
            $notes[] = array_sum($this->unknown).' مستحق ماترفعش لأن أصحابه مش في المشتركين، أرقام العضوية: '
                .implode('، ', array_slice($ids, 0, self::IDS_SHOWN))
                .(count($ids) > self::IDS_SHOWN ? ' و'.(count($ids) - self::IDS_SHOWN).' غيرهم' : '');
        }

        return implode('. ', $notes);
    }

    private function key(int|string $memberId, string $item, string $type): string
    {
        return $memberId.'|'.trim($item).'|'.trim($type);
    }
}
