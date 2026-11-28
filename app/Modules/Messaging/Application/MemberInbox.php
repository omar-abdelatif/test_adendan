<?php

namespace App\Modules\Messaging\Application;

use App\Models\MemberNotification;
use App\Modules\Messaging\Application\Jobs\PushToMembers;
use App\Modules\Shared\Domain\NotifiesMembers;

/**
 * Keeps each notice in the member's inbox (member_notifications), then pushes
 * it to their phone once the surrounding transaction has committed, so a
 * rolled-back action notifies no one.
 */
class MemberInbox implements NotifiesMembers
{
    public function notify(int $memberId, string $type, string $title, string $body, array $data = []): void
    {
        $this->notifyMany([$memberId], $type, $title, $body, $data);
    }

    public function notifyMany(iterable $memberIds, string $type, string $title, string $body, array $data = []): void
    {
        $now = now();
        $payload = $data === [] ? null : json_encode($data, JSON_UNESCAPED_UNICODE);

        foreach (collect($memberIds)->map(fn ($id) => (int) $id)->filter()->unique()->chunk(500) as $chunk) {
            MemberNotification::insert($chunk->map(fn (int $id) => [
                'member_id' => $id,
                'type' => $type,
                'title' => $title,
                'body' => $body,
                'data' => $payload,
                'created_at' => $now,
                'updated_at' => $now,
            ])->values()->all());

            PushToMembers::dispatch($chunk->values()->all(), $title, $body, ['type' => $type, ...$data])->afterCommit();
        }
    }
}
