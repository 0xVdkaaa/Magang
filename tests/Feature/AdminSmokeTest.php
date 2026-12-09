<?php

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeAdmin(): User
{
    return User::create([
        'name' => 'Test Admin',
        'username' => 'testadmin',
        'password' => bcrypt('password'),
        'role' => UserRole::Admin,
    ]);
}

it('loads the admin dashboard for an admin user', function () {
    $this->actingAs(makeAdmin())
        ->get('/admin')
        ->assertOk();
});

it('loads the users and assets pages for an admin user', function () {
    $admin = makeAdmin();

    // /admin/users merender ExportBulkAction (pxlrbt/filament-excel).
    $this->actingAs($admin)->get('/admin/users')->assertOk();
    $this->actingAs($admin)->get('/admin/assets')->assertOk();
});

it('redirects guests to the login page', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('denies panel access to non-admin users', function () {
    $user = User::create([
        'name' => 'Test User',
        'username' => 'testuser',
        'password' => bcrypt('password'),
        'role' => UserRole::User,
    ]);

    $this->actingAs($user)->get('/admin')->assertForbidden();
});
