<?php

namespace App\Modules\Finance\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Finance\Application\Queries\FinanceReports;
use Illuminate\Http\Request;

class FinanceReportsController extends Controller
{
    public function __construct(private readonly FinanceReports $reports)
    {
        $this->middleware('permission:التقارير');
    }

    public function subscriptions()
    {
        return view('pages.reports.subscriptions', $this->reports->subscriptions());
    }

    /** The safe, the bank and the online wallet on one page, a tab each. */
    public function accounts(Request $request)
    {
        $tab = in_array($request->query('tab'), ['safe', 'bank', 'online'], true) ? $request->query('tab') : 'safe';

        return view('pages.reports.accounts', ['tab' => $tab, ...$this->reports->accounts()]);
    }

    /** Old links open the matching tab. */
    public function safe()
    {
        return redirect()->route('reports.accounts', ['tab' => 'safe']);
    }

    public function bank()
    {
        return redirect()->route('reports.accounts', ['tab' => 'bank']);
    }

    /** Members' donations and outside donors' donations on one page, a tab each. */
    public function donations(Request $request)
    {
        $tab = in_array($request->query('tab'), ['inner', 'outer'], true) ? $request->query('tab') : 'inner';

        return view('pages.reports.donations', ['tab' => $tab, ...$this->reports->donations()]);
    }

    /** The old link opens the matching tab. */
    public function innerDonations()
    {
        return redirect()->route('reports.donations', ['tab' => 'inner']);
    }

    public function oldDues(Request $request)
    {
        return view('pages.reports.sub_old_delays', $this->reports->oldDues($request->input('amount'), $request->input('optype')));
    }
}
