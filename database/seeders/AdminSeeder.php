<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $isLocalSeedEnvironment = app()->environment(['local', 'testing']);
        $name = config('auth.initial_admin.name') ?: 'Admin Kataloka';
        $email = Str::lower(trim((string) config('auth.initial_admin.email')));
        $password = (string) config('auth.initial_admin.password');

        if ($isLocalSeedEnvironment) {
            $email = $email ?: 'admin@kataloka.test';
            $password = $password ?: 'AdminKataloka123!';
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
            throw new RuntimeException(
                'Set a valid ADMIN_EMAIL and an ADMIN_PASSWORD of at least 12 characters before seeding an administrator.'
            );
        }

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

        if ($admin->role !== 'admin') {
            throw new RuntimeException('The configured ADMIN_EMAIL is already assigned to a non-admin account.');
        }
    }
}
