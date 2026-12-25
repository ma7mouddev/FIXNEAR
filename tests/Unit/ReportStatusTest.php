<?php

namespace Tests\Unit;

use App\Enums\ReportStatus;
use App\Enums\UserRole;
use PHPUnit\Framework\TestCase;

class ReportStatusTest extends TestCase
{
    public function test_allowed_transitions_matrix(): void
    {
        $this->assertTrue(ReportStatus::Pending->canTransitionTo(ReportStatus::InProgress));
        $this->assertTrue(ReportStatus::Pending->canTransitionTo(ReportStatus::Rejected));
        $this->assertTrue(ReportStatus::Pending->canTransitionTo(ReportStatus::Resolved));
        $this->assertFalse(ReportStatus::Pending->canTransitionTo(ReportStatus::Pending));

        $this->assertTrue(ReportStatus::InProgress->canTransitionTo(ReportStatus::Resolved));
        $this->assertTrue(ReportStatus::InProgress->canTransitionTo(ReportStatus::Rejected));
        $this->assertFalse(ReportStatus::InProgress->canTransitionTo(ReportStatus::Pending));
        $this->assertFalse(ReportStatus::InProgress->canTransitionTo(ReportStatus::InProgress));

        $this->assertTrue(ReportStatus::Resolved->isFinal());
        $this->assertTrue(ReportStatus::Rejected->isFinal());
        $this->assertFalse(ReportStatus::Pending->isFinal());
        $this->assertFalse(ReportStatus::InProgress->isFinal());
    }

    public function test_values(): void
    {
        $this->assertSame(['pending', 'in_progress', 'resolved', 'rejected'], ReportStatus::values());
        $this->assertSame(['citizen', 'admin'], UserRole::values());
    }

    public function test_labels(): void
    {
        $this->assertSame('Pending', ReportStatus::Pending->label());
        $this->assertSame('Resolved', ReportStatus::Resolved->label());
    }
}
