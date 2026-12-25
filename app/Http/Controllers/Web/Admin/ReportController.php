<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Report;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function index()
    {
        Gate::authorize('updateStatus', Report::class);

        return view('pages.admin.reports.index');
    }

    public function show(Report $report)
    {
        Gate::authorize('updateStatus', Report::class);

        $report->load('category', 'user:id,name', 'updates.admin:id,name');

        return view('pages.admin.reports.show', compact('report'));
    }
}
