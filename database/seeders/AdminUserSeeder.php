<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('portfolio.admin_email');
        $password = config('portfolio.admin_password');

        if (blank($email) || blank($password)) {
            $this->command->error('ADMIN_EMAIL dan ADMIN_PASSWORD belum diisi di file .env. Akun admin tidak dibuat.');
            return;
        }

        if (strlen($password) < 12) {
            $this->command->error('ADMIN_PASSWORD minimal 12 karakter. Akun admin tidak dibuat.');
            return;
        }

        User::firstOrCreate(
            ['email' => $email],
            [
                'name' => config('portfolio.admin_name'),
                'password' => Hash::make($password),
            ]
        );
    }
}