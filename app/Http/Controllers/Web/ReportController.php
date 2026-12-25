<?php

namespace App\Http\Controllers\Web;

use App\Actions\Reports\DeleteReport;
use App\Actions\Reports\StoreReport;
use App\Actions\Reports\UpdateReport;
use App\Http\Requests\Report\IndexReportRequest;
use App\Http\Requests\Report\StoreReportRequest;
use App\Http\Requests\Report\UpdateReportRequest;
use App\Models\Report;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function index(IndexReportRequest $request)
    {
        return view('pages.reports.index');
    }

    public function show(Report $report)
    {
        $report->load('category', 'user:id,name', 'updates.admin:id,name');

        Gate::authorize('view', $report);

        return view('pages.reports.show', compact('report'));
    }

    public function create()
    {
        Gate::authorize('create', Report::class);

        return view('pages.reports.create');
    }

    public function store(StoreReportRequest $request, StoreReport $storeReport)
    {
        $report = $storeReport->handle(
            $request->user(),
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('reports.show', $report)
            ->with('success', __('fixnear.reports.created'));
    }

    public function edit(Report $report)
    {
        Gate::authorize('update', $report);

        return view('pages.reports.edit', compact('report'));
    }

    public function update(UpdateReportRequest $request, Report $report, UpdateReport $updateReport)
    {
        $updateReport->handle(
            $report,
            request()->user(),
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('reports.show', $report)
            ->with('success', __('fixnear.reports.updated'));
    }

    public function destroy(Report $report, DeleteReport $deleteReport)
    {
        Gate::authorize('delete', $report);

        $deleteReport->handle($report, request()->user());

        return redirect()->route('reports.index')
            ->with('success', __('fixnear.reports.deleted'));
    }
}
