<?php

namespace App\Modules\Members\Application\Actions;

use App\Models\Subscribers;
use App\Modules\Messaging\Application\Jobs\SendSms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

/**
 * Gives members a password for the mobile app. Staff get the new passwords in
 * a file to hand out; replacing a guessable one texts it to the member.
 *
 * Passwords are random. The old scheme (last 4 digits of the national ID +
 * last 4 of the mobile) could be guessed by anyone who knew both.
 */
class IssueAppPasswords
{
    public const LENGTH = 8;

    /** Hashing is slow on purpose, so one request only does this many. */
    public const BATCH = 25;

    /**
     * The next batch of members who need a password, in id order. A password is
     * readable only here: the database keeps its hash.
     *
     * @param  int  $after  the last member id (primary key) already done
     * @param  bool  $unused  also members who have a password and no open app session
     * @return array{members: list<array{member_id: int, name: string, ssn: string, mobile: string, password: string}>, next: int|null, total: int}
     */
    public function batch(int $after = 0, bool $unused = false): array
    {
        $pending = $this->needingPassword($unused)->where('id', '>', $after);
        $total = (clone $pending)->count();
        /** @var Collection<int, Subscribers> $members */
        $members = $pending->orderBy('id')->limit(self::BATCH)->get();

        return [
            'members' => array_values($members->map(fn (Subscribers $member) => [
                'member_id' => (int) $member->member_id,
                'name' => (string) $member->name,
                'ssn' => (string) $member->ssn,
                'mobile' => (int) $member->mobile_no ? '0'.ltrim((string) $member->mobile_no, '0') : '',
                'password' => $this->give($member),
            ])->all()),
            'next' => $total > $members->count() ? (int) $members->last()->id : null,
            'total' => $total,
        ];
    }

    /** Living members who can sign in (the app asks for a 14-digit national ID). @return Builder<Subscribers> */
    private function needingPassword(bool $unused): Builder
    {
        return Subscribers::query()->billable()
            ->whereBetween('ssn', [10 ** 13, 10 ** 14 - 1])
            ->where(fn ($q) => $q->whereNull('password')->when($unused, fn ($q) => $q->orDoesntHave('tokens')));
    }

    /**
     * Members whose current password is still the guessable one.
     *
     * @return int how many were changed (or would be, on a dry run)
     */
    public function replaceGuessablePasswords(bool $dryRun = false): int
    {
        $count = 0;

        Subscribers::query()->whereNotNull('password')->whereNotNull('ssn')->whereNotNull('mobile_no')
            ->chunkById(200, function ($members) use ($dryRun, &$count) {
                foreach ($members as $member) {
                    if (! Hash::check(self::legacyPassword($member), $member->password)) {
                        continue;
                    }
                    $count++;
                    if (! $dryRun) {
                        SendSms::dispatch(
                            (string) $member->mobile_no,
                            "كلمة المرور الخاصة بك في تطبيق جمعية أدندان: {$this->give($member)}\nاسم المستخدم هو الرقم القومي.",
                        );
                    }
                }
            });

        return $count;
    }

    public static function legacyPassword(Subscribers $member): string
    {
        return substr((string) $member->ssn, -4).substr((string) $member->mobile_no, -4);
    }

    private function give(Subscribers $member): string
    {
        $password = $this->randomPassword();
        $member->forceFill(['password' => Hash::make($password)])->save();
        // Revoke app sessions opened with the old password.
        $member->tokens()->delete();

        return $password;
    }

    private function randomPassword(): string
    {
        // Never starts with 0: Excel would drop it from the file staff hand out.
        $digits = (string) random_int(1, 9);
        for ($i = 1; $i < self::LENGTH; $i++) {
            $digits .= random_int(0, 9);
        }

        return $digits;
    }
}
