<?php

namespace App\Modules\Members\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Members\Application\Queries\MemberReports;
use Illuminate\Http\Request;

class MemberReportsController extends Controller
{
    public function __construct(private readonly MemberReports $reports)
    {
        $this->middleware('permission:التقارير');
    }

    /** Where members live, their ages and their jobs: one page, a tab each. */
    public function members(Request $request)
    {
        $tab = in_array($request->query('tab'), ['location', 'age', 'jobs'], true) ? $request->query('tab') : 'location';

        return view('pages.reports.members', [
            'tab' => $tab,
            'location' => $this->reports->byAddress($request->input('address')),
            'age' => $this->reports->byBirthYear($request->input('birthdate')),
            'jobs' => $this->reports->byJob($request->input('search')),
        ]);
    }

    /** Old links open the matching tab, with their search. */
    public function jobs(Request $request)
    {
        return redirect()->route('reports.members', ['tab' => 'jobs', ...$request->only('search')]);
    }

    public function ages(Request $request)
    {
        return redirect()->route('reports.members', ['tab' => 'age', ...$request->only('birthdate')]);
    }

    public function locations(Request $request)
    {
        return redirect()->route('reports.members', ['tab' => 'location', ...$request->only('address')]);
    }

    public function associates()
    {
        return view('pages.reports.associates', $this->reports->associates());
    }

    public function incomplete()
    {
        return view('pages.reports.incomplete', $this->reports->incomplete());
    }

    public function pendingChanges()
    {
        return view('pages.reports.subscribers_data_update', $this->reports->pendingProfileChanges());
    }
}
