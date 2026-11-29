<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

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
        'pengalaman',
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

    public const MAKS_PORTOFOLIO = 3;

    public function getFotoProfilUrlAttribute(): ?string
    {
        return $this->path_foto_profil
            ? asset('storage/' . $this->path_foto_profil)
            : null;
    }

    public function getPortofolioTersediaAttribute(): array
    {
        return collect($this->path_portofolio ?? [])
            ->filter(fn ($path) => is_string($path) && Storage::disk('public')->exists($path))
            ->values()
            ->all();
    }

    public function siapkanPaketBawaan(): void
{
    if ($this->paketLayanan()->exists()) {
        return;
    }

    $this->paketLayanan()->createMany([
        [
            'nama_paket'       => 'Standard',
            'harga'            => 900000,
            'persentase_dp'    => 50,
            'durasi_jam'       => 2,
            'jumlah_foto_edit' => 30,
            'deskripsi'        => 'Solusi praktis untuk dokumentasi momen esensial Anda dengan kualitas profesional dan harga terjangkau.',
            'status_paket'     => 'nonaktif',
        ],
        [
            'nama_paket'       => 'Premium',
            'harga'            => 1700000,
            'persentase_dp'    => 50,
            'durasi_jam'       => 6,
            'jumlah_foto_edit' => 120,
            'deskripsi'        => 'Pengalaman dokumentasi eksklusif dan menyeluruh dengan sentuhan estetika untuk mengabadikan setiap detail momen istimewa Anda.',
            'status_paket'     => 'nonaktif',
        ],
    ]);
}
}