<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Rizqy Akbar Dinul Putra',
            'username' => 'rizqyadp',
            // Password admin diambil dari env ADMIN_PASSWORD (di-set di Render).
            // Jangan tulis password asli di file ini — repo ini publik.
            'password' => bcrypt(env('ADMIN_PASSWORD', 'changeme123')),
            'role' => UserRole::Admin
        ]);

        User::factory(10)->create();
    }
}
