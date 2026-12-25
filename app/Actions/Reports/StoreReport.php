<?php

namespace App\Actions\Reports;

use App\Models\Report;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StoreReport
{
    /**
     * Create a new report for the given user.
     *
     * @param  array{title: string, description: string, category_id: int, location: string, image?: UploadedFile|null}  $validated
     */
    public function handle(User $user, array $validated, ?UploadedFile $image): Report
    {
        $imagePath = null;

        if ($image) {
            $imagePath = $image->store('reports', 'public');
        }

        try {
            return DB::transaction(function () use ($user, $validated, $imagePath) {
                return $user->reports()->create([
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'category_id' => $validated['category_id'],
                    'location' => $validated['location'],
                    'image_path' => $imagePath,
                    'status' => 'pending',
                ]);
            });
        } catch (\Throwable $e) {
            // Do not keep an image if the database commit failed.
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $e;
        }
    }
}
