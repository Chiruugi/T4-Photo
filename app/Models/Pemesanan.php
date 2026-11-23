<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = [
        'pelanggan_id',
        'fotografer_id',
        'paket_id',
        'waktu_pelaksanaan',
        'lokasi_rencana',
        'status_booking',
        'nomor_invoice',
        'total_harga',
        'total_dp',
        'pelunasan',
        'tanggal_pemesanan',
        'status_invoice',
        'link_hasil',
        'catatan',
        'alasan_tolak',
    ];

    protected function casts(): array
    {
        return [
            'waktu_pelaksanaan' => 'datetime',
            'tanggal_pemesanan' => 'datetime',
            'total_harga' => 'decimal:2',
            'total_dp' => 'decimal:2',
            'pelunasan' => 'decimal:2',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelanggan_id');
    }

    public function fotografer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'fotografer_id');
    }

    public function paketLayanan(): BelongsTo
    {
        return $this->belongsTo(PaketLayanan::class, 'paket_id');
    }

    public function transaksiPembayaran(): HasMany
    {
        return $this->hasMany(TransaksiPembayaran::class, 'pemesanan_id');
    }
}