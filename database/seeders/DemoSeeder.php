<?php

namespace Database\Seeders;

use App\Actions\Reports\ChangeReportStatus;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Fill a local database with fake citizens, reports and status history.
     */
    public function run(ChangeReportStatus $changeStatus): void
    {
        $admin = User::where('role', UserRole::Admin->value)->firstOrFail();
        $citizens = User::factory()->count(10)->create();

        $titles = [
            'Garbage' => 'Overflowing bins',
            'Roads' => 'Deep pothole',
            'Lighting' => 'Street light not working',
            'Water' => 'Leaking water pipe',
            'Drainage' => 'Blocked drain',
            'Other' => 'Broken public bench',
        ];
        $statuses = ReportStatus::cases();

        foreach (range(0, 39) as $i) {
            $category = Category::where('name', array_keys($titles)[$i % count($titles)])->firstOrFail();

            $report = Report::factory()->forUser($citizens->random())->create([
                'category_id' => $category->id,
                'title' => $titles[$category->name].' on '.fake()->streetName(),
                'description' => fake()->realText(200),
                'location' => fake()->streetAddress(),
            ]);

            $status = $statuses[$i % count($statuses)];

            if ($status !== ReportStatus::Pending) {
                $changeStatus->handle($report, $admin, $status, fake()->realText(80));
            }
        }
    }
}
