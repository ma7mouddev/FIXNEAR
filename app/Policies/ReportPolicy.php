<?php

namespace App\Policies;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Report $report): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isCitizen();
    }

    public function update(User $user, Report $report): bool
    {
        return $user->isAdmin()
            || ($report->user_id === $user->id && $report->status === ReportStatus::Pending);
    }

    public function delete(User $user, Report $report): bool
    {
        return $user->isAdmin()
            || ($report->user_id === $user->id && $report->status === ReportStatus::Pending);
    }

    public function updateStatus(?User $user): bool
    {
        return $user?->isAdmin() ?? false;
    }
}
