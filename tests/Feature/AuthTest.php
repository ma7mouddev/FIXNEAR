<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_citizen_and_ignores_role(): void
    {
        $response = $this->post('/api/v1/auth/register', [
            'name' => 'Mona Ali',
            'email' => 'mona@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('users', [
            'email' => 'mona@example.com',
            'role' => UserRole::Citizen->value,
        ]);
    }

    public function test_register_returns_token_and_no_password(): void
    {
        $response = $this->post('/api/v1/auth/register', [
            'name' => 'Mona Ali',
            'email' => 'mona@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'data' => ['user', 'token']])
            ->assertJsonMissing(['data' => ['password']]);
    }

    public function test_login_invalid_credentials_generic_message(): void
    {
        User::factory()->create(['email' => 'mona@example.com', 'password' => bcrypt('Password123!')]);

        $response = $this->post('/api/v1/auth/login', [
            'email' => 'mona@example.com',
            'password' => 'WrongPassword!',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_login_success_returns_token(): void
    {
        User::factory()->create(['email' => 'mona@example.com', 'password' => bcrypt('Password123!')]);

        $response = $this->post('/api/v1/auth/login', [
            'email' => 'mona@example.com',
            'password' => 'Password123!',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'data' => ['user', 'token']]);
    }

    public function test_api_me_requires_authentication(): void
    {
        $this->get('/api/v1/auth/me')->assertStatus(401);
    }

    public function test_api_me_returns_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->get('/api/v1/auth/me');

        $response->assertStatus(200)->assertJson(['data' => ['id' => $user->id, 'name' => $user->name]]);
    }

    public function test_logout_invalidates_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->post('/api/v1/auth/logout');

        $response->assertStatus(200);

        // The token must be revoked from the database.
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
        ]);
    }
}
