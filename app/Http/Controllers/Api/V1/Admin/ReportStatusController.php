<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Actions\Reports\ChangeReportStatus;
use App\Enums\ReportStatus;
use App\Http\Requests\Admin\UpdateReportStatusRequest;
use App\Http\Resources\ReportResource;
use App\Models\Report;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class ReportStatusController extends Controller
{
    public function update(UpdateReportStatusRequest $request, Report $report, ChangeReportStatus $changeStatus)
    {
        Gate::authorize('updateStatus', $report);

        $to = ReportStatus::from($request->validated('status'));

        $changeStatus->handle(
            $report,
            $request->user(),
            $to,
            $request->validated('note')
        );

        $report->load('category', 'user:id,name', 'updates.admin:id,name');

        return response()->json([
            'message' => 'Report status updated successfully.',
            'data' => new ReportResource($report),
        ]);
    }
}
