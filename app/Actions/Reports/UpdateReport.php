<?php

namespace App\Actions\Reports;

use App\Models\Report;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class UpdateReport
{
    /**
     * Update an existing report.
     *
     * @param  array{title?: string, description?: string, category_id?: int, location?: string, image?: UploadedFile|null}  $validated
     */
    public function handle(Report $report, User $actor, array $validated, ?UploadedFile $newImage): void
    {
        $newImagePath = null;

        try {
            DB::transaction(function () use ($report, $actor, $validated, $newImage, &$newImagePath) {
                // Re-fetch inside the transaction with a row lock to prevent concurrent status changes.
                $report = Report::where('id', $report->id)->lockForUpdate()->firstOrFail();

                Gate::forUser($actor)->authorize('update', $report);

                $oldImage = $report->image_path;

                $report->fill([
                    'title' => $validated['title'] ?? $report->title,
                    'description' => $validated['description'] ?? $report->description,
                    'category_id' => $validated['category_id'] ?? $report->category_id,
                    'location' => $validated['location'] ?? $report->location,
                ])->save();

                if ($newImage) {
                    $newImagePath = $newImage->store('reports', 'public');
                    $report->image_path = $newImagePath;
                    $report->save();
                }

                DB::afterCommit(function () use ($oldImage, $newImage) {
                    if ($newImage && $oldImage) {
                        Storage::disk('public')->delete($oldImage);
                    }
                });
            });
        } catch (\Throwable $e) {
            // Do not keep a newly stored image if the update failed.
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }
    }
}
