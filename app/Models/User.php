<?php

namespace App\Models;

use Filament\Models\Contracts\HasName;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements HasName, FilamentUser
{
    use HasFactory, Notifiable;

    // INI KUNCINYA BIAR NGGA ERROR 1364:
    protected $guarded = ['id']; 

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function siswa() { 
        return $this->hasOne(Siswa::class, 'user_id'); 
    }

    public function getFilamentName(): string { 
        return $this->nama_lengkap; 
    }
    
    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') return $this->role === 'admin';
        if ($panel->getId() === 'siswa') return $this->role === 'siswa';
        return false;
    }
}