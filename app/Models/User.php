<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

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

    public function stokMasuk()
    {
        return $this->hasMany(StokMasuk::class);
    }

    public function stokKeluar()
    {
        return $this->hasMany(StokKeluar::class);
    }

    public function isManajer(): bool
    {
        return $this->role === 'manajer';
    }

    public function isKapten(): bool
    {
        return $this->role === 'kapten';
    }
}