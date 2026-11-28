<?php

namespace App\Modules\Messaging\Listeners;

use App\Modules\Finance\Domain\Events\OnlinePaymentReceived;
use App\Modules\Shared\Domain\NotifiesMembers;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Throwable;

/**
 * Tells the member their online payment is recorded: kept in their inbox and
 * pushed to their phone. Queued, so Paymob's webhook gets its answer without
 * waiting for Firebase.
 */
class NotifyMemberOfPayment implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(private readonly NotifiesMembers $notices) {}

    public function handle(OnlinePaymentReceived $event): void
    {
        $amount = rtrim(rtrim(number_format($event->amount, 2, '.', ''), '0'), '.');

        try {
            $this->notices->notify(
                (int) $event->memberId,
                'payment_received',
                'تم استلام دفعتك بنجاح',
                "{$amount} جنيه - {$event->item}",
                ['item' => (string) $event->item],
            );
        } catch (Throwable $e) {
            // The payment is already recorded; a failed notification must never undo or block that.
            report($e);
        }
    }
}
