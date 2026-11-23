<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_whatsapp',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function profilFotografer(): HasOne
    {
        return $this->hasOne(ProfilFotografer::class, 'user_id');
    }

    public function pemesananPelanggan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'pelanggan_id');
    }

    public function pemesananFotografer(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'fotografer_id');
    }
}