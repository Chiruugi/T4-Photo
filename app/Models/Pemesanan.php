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
        'tanggal_pelaksanaan',
        'lokasi_rencana',
        'status_booking',
        'nomor_invoice',
        'total_harga',
        'persentase_dp',
        'total_dp',
        'pelunasan',
        'tanggal_pemesanan',
        'status_invoice',
        'link_hasil',
        'catatan_revisi_hasil',
        'catatan',
        'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pelaksanaan' => 'datetime',
            'tanggal_pemesanan' => 'datetime',
            'total_harga' => 'decimal:2',
            'persentase_dp' => 'integer',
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

    public static function hitungRincianTagihan(float $totalHarga, int $persentaseDp): array
    {
        $totalDp = round($totalHarga * ($persentaseDp / 100));
        $pelunasan = max(0, $totalHarga - $totalDp);

        return [
            'total_dp' => $totalDp,
            'pelunasan' => $pelunasan,
        ];
    }

    public function getWhatsappUrlAttribute(): string
    {
        $nomor = preg_replace('/[^0-9]/', '', $this->fotografer->no_whatsapp ?? '');
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        $pesan = urlencode("Halo {$this->fotografer->nama}, saya ingin koordinasi pemesanan T4 Photo dengan kode invoice *{$this->nomor_invoice}*.");

        return "https://wa.me/{$nomor}?text={$pesan}";
    }
}