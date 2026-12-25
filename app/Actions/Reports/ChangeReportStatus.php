<?php

namespace App\Actions\Reports;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ChangeReportStatus
{
    /**
     * Change a report status and record the history atomically.
     */
    public function handle(Report $report, User $admin, ReportStatus $to, ?string $note = null): Report
    {
        return DB::transaction(function () use ($report, $admin, $to, $note) {
            // Lock the row so concurrent changes read the latest status.
            $report = Report::whereKey($report->id)->lockForUpdate()->firstOrFail();

            $from = $report->status;

            if (! $from->canTransitionTo($to)) {
                throw ValidationException::withMessages([
                    'status' => [__('fixnear.errors.invalid_transition')],
                ]);
            }

            $report->forceFill(['status' => $to->value])->save();

            $update = new ReportUpdate;
            $update->report_id = $report->id;
            $update->admin_id = $admin->id;
            $update->old_status = $from->value;
            $update->new_status = $to->value;
            $update->note = $note;
            $update->save();

            return $report->fresh(['updates']);
        });
    }
}
