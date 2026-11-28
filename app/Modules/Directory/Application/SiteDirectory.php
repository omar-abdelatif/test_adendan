<?php

namespace App\Modules\Directory\Application;

use App\Models\Tombs;
use App\Models\Wedding;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/** The directory pages of the public website. */
class SiteDirectory
{
    /** Tombs grouped by region name. */
    public function tombsByRegion(): Collection
    {
        return Tombs::with('regionRecord')->orderBy('name')->get()->sortBy('region')->groupBy('region');
    }

    /** Upcoming weddings grouped by "<Arabic month> <year>", in date order. */
    public function weddingsByMonth(): Collection
    {
        $months = include base_path('lang/ar/months.php');

        return Wedding::whereDate('date', '>=', today())->orderBy('date')->get()
            ->groupBy(function (Wedding $wedding) use ($months) {
                $date = Carbon::parse($wedding->date);

                return ($months[$date->format('F')]['name'] ?? $date->format('F')).' '.$date->year;
            });
    }
}
