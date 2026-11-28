<?php

namespace App\Modules\Finance\Application\Actions;

use App\Models\Due;
use App\Models\Subscribers;
use App\Modules\Finance\Domain\Enums\DueType;
use App\Modules\Finance\Domain\Exceptions\FinanceException;
use App\Modules\Shared\Domain\Money;
use App\Modules\Shared\Domain\NotifiesMembers;
use Illuminate\Support\Facades\DB;

/**
 * Charges every active member a due: the yearly subscription, or a donation
 * campaign decided by the board. Deceased members are skipped. Each charged
 * member is notified.
 */
class IssueDues
{
    public function __construct(private readonly NotifiesMembers $notices) {}

    /** @return int how many members were charged */
    public function handle(DueType $type, string $item, Money $amount): int
    {
        $item = trim($item);

        if (Due::where('item', $item)->where('transaction_type', $type->value)->exists()) {
            throw FinanceException::duesAlreadyIssued($item);
        }

        return DB::transaction(function () use ($type, $item, $amount) {
            $charged = [];
            $now = now();

            Subscribers::query()
                ->billable()
                ->select(['id', 'member_id']) // chunkById pages on id
                ->chunkById(500, function ($members) use ($type, $item, $amount, $now, &$charged) {
                    Due::insert($members->map(fn ($member) => [
                        'member_id' => $member->member_id,
                        'item' => $item,
                        'total_amount' => $amount->toPounds(),
                        'amount_paid' => 0,
                        'amount_remaining' => $amount->toPounds(),
                        'transaction_type' => $type->value,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])->all());
                    array_push($charged, ...$members->pluck('member_id')->map(fn ($id) => (int) $id)->all());
                });

            $what = $type === DueType::Subscription ? "اشتراك {$item}" : $item;
            $this->notices->notifyMany(
                $charged,
                'due_issued',
                $type === DueType::Subscription ? 'اشتراك جديد مستحق' : 'مستحقات تبرع جديدة',
                "اتنزّل عليك {$what} بقيمة {$amount->toPounds()} ج.م. تقدر تسدده من التطبيق.",
                ['item' => $item, 'due_type' => $type === DueType::Subscription ? 'subscription' : 'donation'],
            );

            return count($charged);
        });
    }
}
