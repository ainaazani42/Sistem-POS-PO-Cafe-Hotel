<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    /**
     * Akun Admin Guru (Guru Pembimbing / Monitoring TEFA & Laporan Shift).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'guru@gmail.com'],
            [
                'name' => 'MR.MIRZA',
                'password' => 'guru123',
                'role' => 'guru',
                'email_verified_at' => now(),
            ]
        );
    }
}
