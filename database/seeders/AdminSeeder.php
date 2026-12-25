<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Create or update the single local presentation administrator.
     */
    public function run(): void
    {
        $email = strtolower(trim((string) config('fixnear.admin_email')));
        $password = (string) config('fixnear.admin_password');

        if ($email === '' || $password === '') {
            throw new RuntimeException(
                'Set ADMIN_EMAIL and ADMIN_PASSWORD in the local environment before seeding the administrator.'
            );
        }

        DB::transaction(function () use ($email, $password): void {
            $admin = User::query()
                ->whereRaw('LOWER(email) = ?', [$email])
                ->first();

            if (! $admin) {
                $admin = User::query()
                    ->where('role', UserRole::Admin->value)
                    ->orderBy('id')
                    ->first() ?? new User;
            }

            $attributes = [
                'name' => 'FixNear Admin',
                'email' => $email,
                'role' => UserRole::Admin,
            ];

            if (! $admin->exists || ! Hash::check($password, (string) $admin->password)) {
                $attributes['password'] = Hash::make($password);
            }

            $admin->forceFill($attributes)->save();

            User::query()
                ->where('role', UserRole::Admin->value)
                ->where('id', '!=', $admin->getKey())
                ->update(['role' => UserRole::Citizen->value]);
        });
    }
}
