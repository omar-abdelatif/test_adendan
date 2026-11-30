<?php

namespace App\Modules\Members\Application\Actions;

use App\Models\Subscribers;
use App\Models\UserUpdateStaging;
use App\Modules\Members\Domain\MemberException;
use App\Modules\Shared\Domain\NotifiesMembers;
use Illuminate\Support\Facades\DB;

/**
 * Profile changes members ask for in the mobile app (user_update_stagings) wait
 * for staff. Approving one copies the data onto the member and removes it.
 */
class ApplyProfileChanges
{
    public function __construct(private readonly NotifiesMembers $notices) {}

    /** Staff turn down an app request: it is removed and the member is told. */
    public function declineApp(UserUpdateStaging $request): void
    {
        $memberId = (int) $request->member_id;
        $request->delete();

        $this->notices->notify(
            $memberId,
            'profile_declined',
            'طلب تعديل البيانات اترفض',
            'راجع بياناتك وابعت طلب جديد، أو تواصل مع الجمعية لو محتاج مساعدة.',
        );
    }

    /**
     * Staff review the app request in a form and may correct it before approving.
     *
     * @param  array{name?: ?string, address?: ?string, mobile_no?: ?string, ssn?: ?string, job_title?: ?string, birthdate?: ?string, membership_type?: ?string}  $reviewed
     */
    public function fromApp(int $memberId, array $reviewed): Subscribers
    {
        if (! UserUpdateStaging::where('member_id', $memberId)->exists()) {
            throw MemberException::notFound();
        }
        $member = Subscribers::where('member_id', $memberId)->first() ?? throw MemberException::notFound();

        return DB::transaction(function () use ($member, $reviewed) {
            $member->update(array_filter([
                'name' => $reviewed['name'] ?? null,
                'address' => $reviewed['address'] ?? null,
                'mobile_no' => $reviewed['mobile_no'] ?? null,
                'ssn' => $reviewed['ssn'] ?? null,
                'job' => $reviewed['job_title'] ?? null,
                'birthdate' => $reviewed['birthdate'] ?? null,
                'membership_type' => $reviewed['membership_type'] ?? null,
            ], fn ($value) => $value !== null && $value !== ''));
            UserUpdateStaging::where('member_id', $member->member_id)->delete();

            $this->notices->notify(
                (int) $member->member_id,
                'profile_approved',
                'تم تحديث بياناتك',
                'وافقنا على طلب تعديل بياناتك، والبيانات الجديدة ظاهرة دلوقتي في حسابك.',
            );

            return $member;
        });
    }
}
