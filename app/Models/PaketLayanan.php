<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketLayanan extends Model
{
    protected $table = 'paket_layanan';

    protected $fillable = [
        'fotografer_id',
        'nama_paket',
        'harga',
        'durasi_jam',
        'jumlah_foto_edit',
        'deskripsi',
        'status_paket',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    public function profilFotografer(): BelongsTo
    {
        return $this->belongsTo(ProfilFotografer::class, 'fotografer_id');
    }

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'paket_id');
    }
}