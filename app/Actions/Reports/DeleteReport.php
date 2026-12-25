<?php

namespace App\Actions\Reports;

use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DeleteReport
{
    /**
     * Delete a report and its stored image.
     */
    public function handle(Report $report, User $actor): void
    {
        DB::transaction(function () use ($report, $actor) {
            // Re-fetch inside the transaction with a row lock to prevent concurrent status changes.
            $report = Report::where('id', $report->id)->lockForUpdate()->firstOrFail();

            Gate::forUser($actor)->authorize('delete', $report);

            $imagePath = $report->image_path;

            $report->delete();

            DB::afterCommit(function () use ($imagePath) {
                if ($imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }
            });
        });
    }
}
