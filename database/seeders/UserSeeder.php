<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Hanya membuat SATU akun admin (rizqyadp). Akun demo / factory
     * sengaja TIDAK dibuat lagi: 10 akun factory dengan password
     * 'password' sebelumnya memberi siapa pun akses penuh ke panel
     * (tidak ada otorisasi per-resource saat itu).
     */
    public function run(): void
    {
        // Password admin WAJIB dari env ADMIN_PASSWORD (di-set di Render).
        // Tidak ada fallback: kalau env tidak diset, seed GAGAL dengan
        // jelas daripada membuat akun dengan password default yang
        // bisa ditebak. Jangan tulis password asli di file ini — repo
        // ini publik.
        $adminPassword = env('ADMIN_PASSWORD');

        if (empty($adminPassword)) {
            throw new \RuntimeException(
                'ADMIN_PASSWORD env var is not set — refusing to seed the admin user.'
            );
        }

        User::create([
            'name' => 'Rizqy Akbar Dinul Putra',
            'username' => 'rizqyadp',
            'password' => bcrypt($adminPassword),
            'role' => UserRole::Admin,
        ]);
    }
}
