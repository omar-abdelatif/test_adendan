<?php

namespace App\Modules\Members\Application\Queries;

use App\Models\Subscribers;

/** Read-only lists for the member report pages; each returns its view's variables. */
class MemberReports
{
    public function byJob(?string $keyword): array
    {
        return $this->search('keyword', 'jobs', $keyword, 'برجاء إدخال إسم وظيفة.',
            fn (string $k) => Subscribers::where('job', 'like', '%'.$this->escapeLike($k).'%')->get());
    }

    public function byBirthYear(?string $date): array
    {
        // A bare year must not go through strtotime(): it reads 1950 as the time 19:50.
        $year = preg_match('/^\s*(\d{4})(?!\d)/', (string) $date, $match) ? (int) $match[1] : 0;

        return $this->search('ageKey', 'ages', $year > 0 ? $date : null, 'برجاء إدخال سنة ميلاد صحيح',
            fn () => Subscribers::whereYear('birthdate', $year)->get());
    }

    public function byAddress(?string $address): array
    {
        return $this->search('locationKey', 'locations', $address, 'برجاء إدخال إسم المنطقة.',
            fn (string $k) => Subscribers::where('address', 'like', '%'.$this->escapeLike($k).'%')->get());
    }

    public function associates(): array
    {
        return ['associates' => Subscribers::where('membership_type', 'إنتساب')->get()];
    }

    public function incomplete(): array
    {
        // Unknown is null; older rows hold 0.
        $members = fn () => Subscribers::query()->billable();
        $missingSsn = $members()->where(fn ($q) => $q->whereNull('ssn')->orWhere('ssn', 0))->get();
        $wrongSsn = $members()->where('ssn', '>', 0)->whereRaw('CHAR_LENGTH(ssn) <> 14')->get();
        $missingMobile = $members()->where(fn ($q) => $q->whereNull('mobile_no')->orWhere('mobile_no', 0))->get();
        $missingAddress = $members()->where(fn ($q) => $q->whereNull('address')->orWhere('address', ''))->get();
        $missingBirthdate = $members()->whereNull('birthdate')->get();

        return [
            'incompleteSSN' => $missingSsn,
            'incompleteSSNCount' => $missingSsn->count(),
            'wrongSSN' => $wrongSsn,
            'incompleteBirthdate' => $missingBirthdate,
            'incompleteMobile' => $missingMobile,
            'incompleteMobileCount' => $missingMobile->count(),
            'incompleteAddress' => $missingAddress,
            'incompleteAddressCount' => $missingAddress->count(),
        ];
    }

    private function search(string $keyName, string $resultName, ?string $keyword, string $emptyMessage, callable $query): array
    {
        $keyword = $keyword !== null ? trim($keyword) : null;
        if ($keyword === null || $keyword === '') {
            return [$keyName => $keyword, $resultName => collect(), 'message' => $emptyMessage];
        }

        $results = $query($keyword);

        return [
            $keyName => $keyword,
            $resultName => $results,
            'message' => $results->isEmpty() ? 'لا توجد نتائج بحث عن "'.$keyword.'".' : null,
        ];
    }

    private function escapeLike(string $value): string
    {
        return addcslashes($value, '%_\\');
    }
}
