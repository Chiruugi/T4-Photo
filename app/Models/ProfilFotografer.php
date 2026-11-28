<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProfilFotografer extends Model
{
    protected $table = 'profil_fotografer';

    protected $fillable = [
        'user_id',
        'deskripsi_bio',
        'lokasi_domisili',
        'gaya_foto',
        'jenis_layanan',
        'path_foto_profil',
        'path_portofolio',
    ];

    protected function casts(): array
    {
        return [
            'path_portofolio' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function paketLayanan(): HasMany
    {
        return $this->hasMany(PaketLayanan::class, 'fotografer_id');
    }
}