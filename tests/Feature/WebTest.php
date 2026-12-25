<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Livewire\ReportStatusManager;
use App\Models\Category;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class WebTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_in_english(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('Make your neighborhood better, one report at a time.');
    }

    public function test_public_reports_page_loads(): void
    {
        $this->get('/reports')->assertOk();
    }

    public function test_login_page_loads_with_password_visibility_control(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('Show password');
    }

    public function test_register_page_loads_with_password_visibility_controls(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('Confirm password');
    }

    public function test_citizen_register_and_login_web(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mona Ali',
            'email' => 'MONA@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect('/my-reports');
        $this->assertAuthenticatedAs($user = User::where('email', 'mona@example.com')->first());
        $this->assertTrue($user->isCitizen());
    }

    public function test_register_ignores_role_field(): void
    {
        $this->post('/register', [
            'name' => 'Mona Ali',
            'email' => 'mona@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'mona@example.com',
            'role' => UserRole::Citizen->value,
        ]);
    }

    public function test_web_login_invalid_credentials_shows_english_message(): void
    {
        User::factory()->create(['email' => 'mona@example.com', 'password' => bcrypt('Password123!')]);

        $this->from('/login')->post('/login', [
            'email' => 'mona@example.com',
            'password' => 'WrongPassword!',
        ])->assertRedirect('/login')->assertSessionHas('login_error', 'The email address or password is incorrect.');

        $this->get('/login')->assertSee('The email address or password is incorrect.');
        $this->get('/login')->assertDontSee('The email address or password is incorrect.');
    }

    public function test_admin_seeder_creates_exact_account_and_is_idempotent(): void
    {
        config()->set('fixnear.admin_email', 'fixnearAdmin@fixnear.com');
        config()->set('fixnear.admin_password', '123456789');

        $this->seed(AdminSeeder::class);
        $admin = User::query()->where('email', 'fixnearadmin@fixnear.com')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('123456789', $admin->password));

        $this->seed(AdminSeeder::class);

        $this->assertSame(1, User::query()->where('role', UserRole::Admin->value)->count());
        $this->assertSame(1, User::query()->where('email', 'fixnearadmin@fixnear.com')->count());
    }

    public function test_admin_login_redirects_to_administrator_reports(): void
    {
        config()->set('fixnear.admin_email', 'fixnearAdmin@fixnear.com');
        config()->set('fixnear.admin_password', '123456789');
        $this->seed(AdminSeeder::class);

        $this->post('/login', [
            'email' => 'FIXNEARADMIN@FIXNEAR.COM',
            'password' => '123456789',
        ])->assertRedirect(route('admin.reports'));

        $this->assertAuthenticated();
        $this->assertAuthenticatedAs(User::query()->where('email', 'fixnearadmin@fixnear.com')->firstOrFail());
    }

    public function test_citizen_login_normalizes_email_and_redirects_to_my_reports(): void
    {
        $citizen = User::factory()->create([
            'email' => 'citizen@example.com',
            'password' => bcrypt('Password123!'),
            'role' => UserRole::Citizen->value,
        ]);

        $this->post('/login', [
            'email' => 'CITIZEN@EXAMPLE.COM',
            'password' => 'Password123!',
        ])->assertRedirect(route('my-reports'));

        $this->assertAuthenticatedAs($citizen);
    }

    public function test_report_creation_route_is_registered_with_the_expected_url(): void
    {
        $route = app('router')->getRoutes()->getByName('reports.create');

        $this->assertNotNull($route);
        $this->assertSame('reports/create', $route->uri());
        $this->assertSame('/reports/create', parse_url(route('reports.create'), PHP_URL_PATH));
    }

    public function test_guest_is_redirected_to_login_from_report_creation(): void
    {
        $this->get('/reports/create')->assertRedirect(route('login'));
    }

    public function test_citizen_can_open_report_creation_page(): void
    {
        $citizen = User::factory()->create(['role' => UserRole::Citizen->value]);

        $this->actingAs($citizen)
            ->get('/reports/create')
            ->assertOk()
            ->assertSee('Submit a community report');
    }

    public function test_admin_cannot_open_citizen_report_creation_page(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);

        $this->actingAs($admin)->get('/reports/create')->assertForbidden();
    }

    public function test_public_and_admin_report_detail_pages_load(): void
    {
        $category = Category::factory()->create();
        $report = Report::factory()->create(['category_id' => $category->id]);

        $this->get('/reports/'.$report->id)
            ->assertOk()
            ->assertSee($report->title)
            ->assertSee('Report details');

        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $this->actingAs($admin)
            ->get('/admin/reports/'.$report->id)
            ->assertOk()
            ->assertSee($report->title)
            ->assertSee('Update report status');
    }

    public function test_report_status_history_renders_backed_enum_values(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $report = Report::factory()->resolved()->create();

        $update = new ReportUpdate;
        $update->forceFill([
            'report_id' => $report->id,
            'admin_id' => $admin->id,
            'old_status' => ReportStatus::InProgress->value,
            'new_status' => ReportStatus::Resolved->value,
            'note' => 'Work completed successfully.',
        ])->save();

        $this->get('/reports/'.$report->id)
            ->assertOk()
            ->assertSee('In progress')
            ->assertSee('Resolved')
            ->assertSee('Work completed successfully.');
    }

    public function test_livewire_status_change_redirects_to_admin_report_details(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);
        $report = Report::factory()->pending()->create();

        Livewire::actingAs($admin)
            ->test(ReportStatusManager::class, ['reportId' => $report->id])
            ->set('newStatus', ReportStatus::InProgress->value)
            ->set('note', 'Work has started.')
            ->call('save')
            ->assertRedirect(route('admin.reports.show', $report));
    }

    public function test_citizen_cannot_access_admin_reports(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);

        $this->actingAs($user)->get('/admin/reports')->assertForbidden();
    }

    public function test_admin_can_access_admin_reports(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin->value]);

        $this->actingAs($admin)->get('/admin/reports')->assertOk();
    }

    public function test_citizen_can_create_report_web(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::factory()->create();

        $response = $this->actingAs($user)->post('/reports', [
            'title' => 'Accumulated waste',
            'description' => 'A detailed report describing the issue and surrounding conditions.',
            'category_id' => $category->id,
            'location' => 'Victory Street, next to the school',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reports', [
            'title' => 'Accumulated waste',
            'user_id' => $user->id,
            'status' => ReportStatus::Pending->value,
        ]);
    }

    public function test_owner_can_edit_pending_report_web(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::factory()->create();
        $report = Report::factory()->forUser($user)->create(['category_id' => $category->id, 'status' => 'pending']);

        $this->actingAs($user)->put('/reports/'.$report->id, [
            'title' => 'Updated report title',
            'description' => 'Updated report description with enough detail to validate the submitted information.',
            'category_id' => $category->id,
            'location' => 'Updated location',
        ])->assertRedirect();

        $this->assertDatabaseHas('reports', ['id' => $report->id, 'title' => 'Updated report title']);
    }

    public function test_owner_cannot_edit_non_pending_report_web(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::factory()->create();
        $report = Report::factory()->forUser($user)->create(['category_id' => $category->id, 'status' => 'in_progress']);

        $this->actingAs($user)->put('/reports/'.$report->id, [
            'title' => 'Updated report title',
            'description' => 'Updated report description with enough detail to validate the submitted information.',
            'category_id' => $category->id,
            'location' => 'Updated location',
        ])->assertForbidden();
    }

    public function test_owner_can_delete_pending_report_web(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::factory()->create();
        $report = Report::factory()->forUser($user)->create(['category_id' => $category->id, 'status' => 'pending']);

        $this->actingAs($user)->delete('/reports/'.$report->id)->assertRedirect();

        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
    }

    public function test_my_reports_shows_only_owned_reports(): void
    {
        $user = User::factory()->create(['role' => UserRole::Citizen->value]);
        $other = User::factory()->create(['role' => UserRole::Citizen->value]);
        $category = Category::factory()->create();

        Report::factory()->forUser($user)->create(['category_id' => $category->id, 'title' => 'Owner report']);
        Report::factory()->forUser($other)->create(['category_id' => $category->id, 'title' => 'Another report']);

        $this->actingAs($user)->get('/my-reports')
            ->assertOk()
            ->assertSee('Owner report')
            ->assertDontSee('Another report');
    }
}
