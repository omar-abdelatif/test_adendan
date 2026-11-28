<?php

namespace App\Modules\Shared\Domain;

/**
 * Tells members about something done on their account: a due issued, a
 * payment recorded at the office, a data request decided. Each notice is kept
 * in the member's in-app inbox and pushed to their phone.
 *
 * Other modules depend on this contract only; Messaging implements it.
 */
interface NotifiesMembers
{
    /** @param array<string, string> $data */
    public function notify(int $memberId, string $type, string $title, string $body, array $data = []): void;

    /**
     * The same notice to many members (a due issued to everyone).
     *
     * @param  iterable<int>  $memberIds
     * @param  array<string, string>  $data
     */
    public function notifyMany(iterable $memberIds, string $type, string $title, string $body, array $data = []): void;
}
