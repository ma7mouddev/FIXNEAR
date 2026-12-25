<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Reports\DeleteReport;
use App\Actions\Reports\StoreReport;
use App\Actions\Reports\UpdateReport;
use App\Http\Requests\Report\IndexReportRequest;
use App\Http\Requests\Report\StoreReportRequest;
use App\Http\Requests\Report\UpdateReportRequest;
use App\Http\Resources\ReportResource;
use App\Http\Resources\ReportUpdateResource;
use App\Models\Report;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class ReportController extends Controller
{
    public function index(IndexReportRequest $request)
    {
        $validated = $request->validated();

        $reports = Report::with('category', 'user:id,name')
            ->filter($validated)
            ->latestFirst()
            ->paginate($validated['per_page'] ?? config('fixnear.per_page_default'))
            ->appends($request->query());

        $data = ReportResource::collection($reports)->resolve();

        return response()->json([
            'data' => $data['data'] ?? $data,
            'links' => [
                'first' => $reports->url(1),
                'last' => $reports->url($reports->lastPage()),
                'prev' => $reports->previousPageUrl(),
                'next' => $reports->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $reports->currentPage(),
                'last_page' => $reports->lastPage(),
                'per_page' => $reports->perPage(),
                'total' => $reports->total(),
            ],
        ]);
    }

    public function show(Report $report)
    {
        $report->load('category', 'user:id,name', 'updates.admin:id,name');

        Gate::authorize('view', $report);

        return response()->json([
            'data' => new ReportResource($report),
        ]);
    }

    public function store(StoreReportRequest $request, StoreReport $storeReport)
    {
        $report = $storeReport->handle(
            $request->user(),
            $request->validated(),
            $request->file('image')
        );

        $report->load('category', 'user:id,name');

        return response()->json([
            'message' => 'Report created successfully.',
            'data' => new ReportResource($report),
        ], 201);
    }

    public function update(UpdateReportRequest $request, Report $report, UpdateReport $updateReport)
    {
        Gate::authorize('update', $report);

        $updateReport->handle(
            $report,
            request()->user(),
            $request->validated(),
            $request->file('image')
        );

        $report->load('category', 'user:id,name');

        return response()->json([
            'message' => 'Report updated successfully.',
            'data' => new ReportResource($report),
        ]);
    }

    public function destroy(Report $report, DeleteReport $deleteReport)
    {
        Gate::authorize('delete', $report);

        $deleteReport->handle($report, request()->user());

        return response()->json([
            'message' => 'Report deleted successfully.',
        ]);
    }

    public function updates(Report $report)
    {
        Gate::authorize('view', $report);

        return response()->json([
            'data' => ReportUpdateResource::collection(
                $report->updates()->with('admin:id,name')->get()
            ),
        ]);
    }
}
