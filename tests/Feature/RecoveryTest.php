<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Livewire\ReportStatusManager;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RecoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_and_every_primary_page_loads(): void
    {
        config()->set('fixnear.admin_email', 'fixnearAdmin@fixnear.com');
        config()->set('fixnear.admin_password', '123456789');
        $this->seed(AdminSeeder::class);

        $category = Category::factory()->create([
            'name' => 'Garbage',
            'label' => 'Garbage and Waste',
        ]);
        $citizen = User::factory()->create(['role' => UserRole::Citizen->value]);
        $report = Report::factory()->forUser($citizen)->create([
            'category_id' => $category->id,
            'status' => ReportStatus::Pending->value,
        ]);

        $this->get('/')->assertOk();
        $this->get('/reports')->assertOk();
        $this->get('/reports/'.$report->id)->assertOk();

        $this->post('/login', [
            'email' => 'fixnearAdmin@fixnear.com',
            'password' => '123456789',
        ])->assertRedirect(route('admin.reports'));

        $this->get('/admin/reports')->assertOk();
        $this->get('/admin/reports/'.$report->id)->assertOk();

    }

    public function test_login_and_registration_use_the_same_password_toggle_contract(): void
    {
        auth()->logout();

        $this->get('/login')
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('Show password');

        $this->get('/register')
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('Confirm password');
    }

    public function test_admin_status_change_redirects_to_the_admin_report_page(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $report = Report::factory()->create([
            'category_id' => $category->id,
            'status' => ReportStatus::Pending->value,
        ]);

        Livewire::actingAs($admin)
            ->test(ReportStatusManager::class, ['reportId' => $report->id])
            ->set('newStatus', ReportStatus::InProgress->value)
            ->call('save')
            ->assertRedirect(route('admin.reports.show', ['report' => $report->id]));
    }
}
