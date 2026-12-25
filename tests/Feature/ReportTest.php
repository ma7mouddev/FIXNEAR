<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Category::factory()->create(['name' => 'Garbage', 'label' => 'Garbage and Waste']);
    }

    protected function actAsApi(User $user): self
    {
        $token = $user->createToken('api')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token);

        return $this;
    }

    public function test_citizen_can_create_report(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::first();

        $response = $this->actAsApi($user)->post('/api/v1/reports', [
            'title' => 'Accumulated waste',
            'description' => 'A detailed description explaining the issue, its location, and the surrounding conditions.',
            'category_id' => $category->id,
            'location' => 'Victory Street, next to the school',
            'image' => UploadedFile::fake()->image('report.jpg', 400, 300)->size(100),
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('reports', [
            'title' => 'Accumulated waste',
            'user_id' => $user->id,
            'category_id' => $category->id,
            'status' => ReportStatus::Pending->value,
        ]);
    }

    public function test_public_can_list_reports(): void
    {
        $category = Category::first();
        Report::factory()->count(3)->create(['category_id' => $category->id]);

        $response = $this->get('/api/v1/reports');

        $response->assertStatus(200)
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_public_can_view_report_details(): void
    {
        $category = Category::first();
        $report = Report::factory()->create(['category_id' => $category->id]);

        $response = $this->get('/api/v1/reports/'.$report->id);

        $response->assertStatus(200)
            ->assertJson(['data' => ['id' => $report->id, 'title' => $report->title]]);
    }

    public function test_owner_can_update_pending_report(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::first();
        $report = Report::factory()->forUser($user)->create(['category_id' => $category->id, 'status' => 'pending']);

        $response = $this->actAsApi($user)->put('/api/v1/reports/'.$report->id, [
            'title' => 'Updated report title',
            'description' => 'An updated report description with the new issue details.',
            'category_id' => $category->id,
            'location' => 'A new location near the park',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('reports', ['id' => $report->id, 'title' => 'Updated report title']);
    }

    public function test_owner_cannot_update_non_pending_report(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::first();
        $report = Report::factory()->forUser($user)->create(['category_id' => $category->id, 'status' => 'in_progress']);

        $response = $this->actAsApi($user)->put('/api/v1/reports/'.$report->id, [
            'title' => 'Updated report title',
            'description' => 'An updated report description with the new issue details.',
            'category_id' => $category->id,
            'location' => 'A new location',
        ]);

        $response->assertStatus(403);
    }

    public function test_user_cannot_update_another_users_report(): void
    {
        $owner = User::factory()->create(['role' => UserRole::Citizen->value]);
        $attacker = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::first();
        $report = Report::factory()->forUser($owner)->create(['category_id' => $category->id, 'status' => 'pending']);

        $response = $this->actAsApi($attacker)->put('/api/v1/reports/'.$report->id, [
            'title' => 'Unauthorized update',
            'description' => 'An updated report description with the relevant details.',
            'category_id' => $category->id,
            'location' => 'Location',
        ]);

        $response->assertStatus(403);
    }

    public function test_owner_can_delete_pending_report(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::first();
        $report = Report::factory()->forUser($user)->create(['category_id' => $category->id, 'status' => 'pending']);

        $response = $this->actAsApi($user)->delete('/api/v1/reports/'.$report->id);

        $response->assertStatus(200);
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_status_transition_pending_to_in_progress(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $category = Category::first();
        $report = Report::factory()->create(['category_id' => $category->id, 'status' => 'pending']);

        $response = $this->actAsApi($admin)->patch('/api/v1/admin/reports/'.$report->id.'/status', [
            'status' => 'in_progress',
            'note' => 'Work has started.',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('report_updates', [
            'report_id' => $report->id,
            'old_status' => 'pending',
            'new_status' => 'in_progress',
            'admin_id' => $admin->id,
        ]);
    }

    public function test_admin_can_resolve_pending_report(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $category = Category::first();
        $report = Report::factory()->create(['category_id' => $category->id, 'status' => 'pending']);

        $response = $this->actAsApi($admin)->patch('/api/v1/admin/reports/'.$report->id.'/status', [
            'status' => 'resolved',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('report_updates', ['report_id' => $report->id]);
    }

    public function test_admin_can_update_and_delete_any_report(): void
    {
        $admin = User::factory()->admin()->create();
        $report = Report::factory()->resolved()->create(['image_path' => 'reports/keep.jpg']);

        $this->actAsApi($admin)->put('/api/v1/reports/'.$report->id, [
            'title' => 'Edited by admin',
            'description' => 'A description that is long enough to pass.',
            'category_id' => $report->category_id,
            'location' => 'Main street',
        ])->assertOk();
        $this->assertSame('reports/keep.jpg', $report->fresh()->image_path);

        $this->actAsApi($admin)->delete('/api/v1/reports/'.$report->id)->assertOk();
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_citizen_cannot_update_another_users_report_on_web(): void
    {
        $report = Report::factory()->create();

        $this->actingAs(User::factory()->create())->put('/reports/'.$report->id, [
            'title' => 'Hijacked',
            'description' => 'A description that is long enough to pass.',
            'category_id' => $report->category_id,
            'location' => 'Main street',
        ])->assertForbidden();
    }

    public function test_citizen_cannot_change_status(): void
    {
        $citizen = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::first();
        $report = Report::factory()->create(['category_id' => $category->id, 'status' => 'pending']);

        $response = $this->actAsApi($citizen)->patch('/api/v1/admin/reports/'.$report->id.'/status', [
            'status' => 'in_progress',
        ]);

        $response->assertStatus(403);
    }

    public function test_image_too_large_is_rejected(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::first();

        $response = $this->actAsApi($user)->post('/api/v1/reports', [
            'title' => 'Large report',
            'description' => 'A detailed report description explaining the issue.',
            'category_id' => $category->id,
            'location' => 'Location',
            'image' => UploadedFile::fake()->image('big.jpg', 2000, 2000)->size(3000),
        ]);

        $response->assertStatus(422);
    }

    public function test_invalid_file_type_is_rejected(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::first();

        $response = $this->actAsApi($user)->post('/api/v1/reports', [
            'title' => 'Invalid file',
            'description' => 'Description.',
            'category_id' => $category->id,
            'location' => 'Location',
            'image' => UploadedFile::fake()->create('doc.pdf', 100),
        ]);

        $response->assertStatus(422);
    }

    public function test_report_updates_endpoint_returns_history(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $category = Category::first();
        $report = Report::factory()->create(['category_id' => $category->id, 'status' => 'pending']);

        $this->actAsApi($admin)->patch('/api/v1/admin/reports/'.$report->id.'/status', [
            'status' => 'in_progress',
            'note' => 'Note',
        ]);

        $response = $this->get('/api/v1/reports/'.$report->id.'/updates');

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => [['old_status', 'new_status', 'note', 'admin']]]);
    }
}
