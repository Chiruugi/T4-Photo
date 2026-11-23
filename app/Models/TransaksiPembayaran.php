<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiPembayaran extends Model
{
    protected $table = 'transaksi_pembayaran';

    protected $fillable = [
        'pemesanan_id',
        'jenis_pembayaran',
        'total_bayar',
        'path_bukti_transfer',
        'tanggal_transfer',
        'status_pembayaran',
        'catatan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'total_bayar' => 'decimal:2',
            'tanggal_transfer' => 'datetime',
        ];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }
}