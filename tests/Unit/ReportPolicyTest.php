<?php

namespace Tests\Unit;

use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Report;
use App\Models\User;
use App\Policies\ReportPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_view_any_and_view_are_public(): void
    {
        $policy = new ReportPolicy;

        $this->assertTrue($policy->viewAny(null));
        $this->assertTrue($policy->view(null, new Report));
    }

    public function test_create_only_for_citizen(): void
    {
        $policy = new ReportPolicy;

        $this->assertTrue($policy->create(User::factory()->make(['role' => UserRole::Citizen->value])));
        $this->assertFalse($policy->create(User::factory()->make(['role' => UserRole::Admin->value])));
    }

    public function test_update_delete_only_owner_pending(): void
    {
        $policy = new ReportPolicy;

        $owner = User::factory()->make(['id' => 1, 'role' => UserRole::Citizen->value]);
        $other = User::factory()->make(['id' => 2, 'role' => UserRole::Citizen->value]);
        $admin = User::factory()->make(['id' => 3, 'role' => UserRole::Admin->value]);

        $pending = Report::factory()->make(['id' => 1, 'user_id' => 1, 'status' => ReportStatus::Pending]);
        $inProgress = Report::factory()->make(['id' => 2, 'user_id' => 1, 'status' => ReportStatus::InProgress]);

        $this->assertTrue($policy->update($owner, $pending));
        $this->assertTrue($policy->delete($owner, $pending));
        $this->assertFalse($policy->update($other, $pending));
        $this->assertFalse($policy->delete($other, $pending));
        $this->assertFalse($policy->update($owner, $inProgress));
        $this->assertFalse($policy->delete($owner, $inProgress));
        $this->assertTrue($policy->update($admin, $pending));
        $this->assertTrue($policy->delete($admin, $pending));
    }

    public function test_update_status_only_admin(): void
    {
        $policy = new ReportPolicy;

        $this->assertTrue($policy->updateStatus(User::factory()->make(['role' => UserRole::Admin->value])));
        $this->assertFalse($policy->updateStatus(User::factory()->make(['role' => UserRole::Citizen->value])));
        $this->assertFalse($policy->updateStatus(null));
    }
}
