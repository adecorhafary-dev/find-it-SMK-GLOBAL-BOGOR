<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = config('findit.admin');

        if (blank($admin['email']) || blank($admin['password'])) {
            $this->command?->warn('Admin seeder dilewati: atur FINDIT_ADMIN_EMAIL dan FINDIT_ADMIN_PASSWORD di .env lokal.');

            return;
        }

        User::updateOrCreate(
            ['email' => $admin['email']],
            [
                'nis' => $admin['nis'] ?: null,
                'nama' => $admin['nama'],
                'kelas' => null,
                'no_telp' => null,
                'password' => Hash::make($admin['password']),
                'role' => 'admin',
                'remember_token' => Str::random(60),
            ],
        );
    }
}
