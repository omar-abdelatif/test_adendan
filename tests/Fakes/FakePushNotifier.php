<?php

namespace Tests\Fakes;

use App\Modules\Messaging\Domain\PushNotifier;
use RuntimeException;

/** Records pushes instead of calling Firebase. */
class FakePushNotifier implements PushNotifier
{
    /** @var list<array{token: string, title: string, body: string, data: array<string, string>}> */
    public array $sent = [];

    public bool $fails = false;

    public function send(string $deviceToken, string $title, string $body, array $data = []): bool
    {
        if ($this->fails) {
            throw new RuntimeException('Firebase is down');
        }
        $this->sent[] = ['token' => $deviceToken, 'title' => $title, 'body' => $body, 'data' => $data];

        return true;
    }
}
