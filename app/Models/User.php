<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\UserRole;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function isAdmin()
    {
        return $this->role === UserRole::Admin;
    }

    /**
     * Filament 3.2+: user yang TIDAK implement FilamentUser akan
     * di-403 begitu APP_ENV bukan 'local' — makanya login berhasil
     * tapi /admin 403 di Render (production). Semua user yang sudah
     * login boleh masuk panel, seperti perilaku aslinya saat lokal.
     * Kalau nanti mau dibatasi Admin saja, ganti return di bawah
     * jadi: return $this->isAdmin();
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function isUser()
    {
        return $this->role === UserRole::User;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class
        ];
    }
}
