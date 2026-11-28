<?php

namespace App\Modules\Messaging\Application\Jobs;

use App\Models\Subscribers;
use App\Modules\Messaging\Domain\PushNotifier;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Throwable;

/**
 * Pushes one notice to some members' phones. The notice is already in their
 * inbox, so a push that fails is reported and dropped: it must never break
 * the dashboard action that caused it (the queue may run synchronously).
 */
class PushToMembers implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    /**
     * @param  list<int>  $memberIds
     * @param  array<string, string>  $data
     */
    public function __construct(
        public readonly array $memberIds,
        public readonly string $title,
        public readonly string $body,
        public readonly array $data = [],
    ) {}

    public function handle(PushNotifier $push): void
    {
        Subscribers::query()
            ->whereIn('member_id', $this->memberIds)
            ->whereNotNull('fcm_token')
            ->select(['id', 'member_id', 'fcm_token'])
            ->each(function (Subscribers $member) use ($push) {
                try {
                    if (! $push->send($member->fcm_token, $this->title, $this->body, $this->data)) {
                        $member->forceFill(['fcm_token' => null])->save();
                    }
                } catch (Throwable $e) {
                    report($e);
                }
            });
    }
}
