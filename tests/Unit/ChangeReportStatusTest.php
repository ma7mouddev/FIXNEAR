<?php

namespace Tests\Unit;

use App\Actions\Reports\ChangeReportStatus;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ChangeReportStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_to_in_progress_creates_update(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $category = Category::factory()->create();
        $report = Report::factory()->create(['category_id' => $category->id, 'status' => 'pending']);

        $result = app(ChangeReportStatus::class)->handle($report, $admin, ReportStatus::InProgress, 'Work has started.');

        $this->assertEquals('in_progress', $report->fresh()->status->value);
        $this->assertDatabaseHas('report_updates', [
            'report_id' => $report->id,
            'old_status' => 'pending',
            'new_status' => 'in_progress',
            'admin_id' => $admin->id,
            'note' => 'Work has started.',
        ]);
    }

    public function test_same_status_is_rejected_without_changes(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $category = Category::factory()->create();
        $report = Report::factory()->create(['category_id' => $category->id, 'status' => 'pending']);

        $this->expectException(ValidationException::class);

        app(ChangeReportStatus::class)->handle($report, $admin, ReportStatus::Pending, null);

        $this->assertEquals('pending', $report->fresh()->status->value);
        $this->assertDatabaseMissing('report_updates', ['report_id' => $report->id]);
    }

    public function test_pending_to_pending_adds_no_history(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $category = Category::factory()->create();
        $report = Report::factory()->create(['category_id' => $category->id, 'status' => 'pending']);

        $this->expectException(ValidationException::class);

        app(ChangeReportStatus::class)->handle($report, $admin, ReportStatus::Pending, null);

        $this->assertDatabaseMissing('report_updates', ['report_id' => $report->id]);
    }

    public function test_resolved_cannot_be_rejected(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $category = Category::factory()->create();
        $report = Report::factory()->create(['category_id' => $category->id, 'status' => 'resolved']);

        $this->expectException(ValidationException::class);

        app(ChangeReportStatus::class)->handle($report, $admin, ReportStatus::Rejected, null);

        $this->assertEquals('resolved', $report->fresh()->status->value);
    }
}
