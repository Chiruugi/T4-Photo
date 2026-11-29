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

    public function getWhatsappPelangganUrlAttribute(): ?string
    {
        $nomor = preg_replace('/[^0-9]/', '', $this->pelanggan?->no_whatsapp ?? '');
        if ($nomor === '') {
            return null;
        }
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }

        $pesan = urlencode("Halo {$this->pelanggan->nama}, saya fotografer T4 Photo terkait pemesanan dengan kode invoice *{$this->nomor_invoice}*.");

        return "https://wa.me/{$nomor}?text={$pesan}";
    }

    public const STATUS_INVOICE_BOLEH_KIRIM_HASIL = ['dp', 'menunggu_pelunasan'];

    public function getSesiSudahDimulaiAttribute(): bool
    {
            return $this->tanggal_pelaksanaan !== null
                && $this->tanggal_pelaksanaan->copy()    
                ->timezone('Asia/Jakarta')
                    ->startOfDay    ()
                ->lte(now('Asia/Jakarta'    ));
    }

    public function getBisaKirimHasilAttribute(): bool
    {
        return $this->status_booking === 'aktif'
            && in_array($this->status_invoice, self::STATUS_INVOICE_BOLEH_KIRIM_HASIL, true)
            && $this->sesi_sudah_dimulai;
    }

    public function pembayaranTahap(string $jenis): ?TransaksiPembayaran
    {
        return $this->transaksiPembayaran
            ->where('jenis_pembayaran', $jenis)
            ->sortByDesc('id')
            ->first();    
    }

    public function getTahapPesananAttribute(): string
    {
        if (filled($this->catatan_revisi_hasil)) {
            return 'Revisi hasil diminta';
        }

        if (filled($this->link_hasil)) {
            return 'Menunggu pemeriksaan hasil';
        }

        return match ($this->status_invoice) {
            'diajukan'           => 'Disetujui · Invoice diajukan',
            'menunggu_dp'        => 'Menunggu DP',
            'dp'                 => 'DP terverifikasi',
            'menunggu_pelunasan' => 'Menunggu pelunasan',
            'lunas'              => 'Lunas',
            default              => ucfirst(str_replace('_', ' ', (string) $this->status_invoice)),
        };
    }
}