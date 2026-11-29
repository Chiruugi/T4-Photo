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
        'persentase_dp',
        'durasi_jam',
        'jumlah_foto_edit',
        'deskripsi',
        'status_paket',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'persentase_dp' => 'integer',
            'durasi_jam' => 'integer',
            'jumlah_foto_edit' => 'integer',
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

    public function getNominalDpAttribute(): float
    {
        return round($this->harga * ($this->persentase_dp / 100));
    }

    public const DP_MIN = 10;
    public const DP_MAX = 50;
    public const DP_LANGKAH = 5;
}