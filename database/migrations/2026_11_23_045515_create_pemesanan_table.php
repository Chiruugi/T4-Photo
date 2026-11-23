<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelanggan_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('fotografer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('paket_id')->constrained('paket_layanan')->cascadeOnDelete();
            $table->dateTime('waktu_pelaksanaan');
            $table->text('lokasi_rencana');
            $table->enum('status_booking', ['menunggu', 'aktif', 'selesai', 'ditolak'])->default('menunggu');
            $table->string('nomor_invoice', 50)->unique();
            $table->decimal('total_harga', 12, 2);
            $table->decimal('total_dp', 12, 2);
            $table->decimal('pelunasan', 12, 2);
            $table->timestamp('tanggal_pemesanan')->useCurrent();
            $table->enum('status_invoice', ['belum_bayar', 'dp', 'lunas', 'ditolak'])->default('belum_bayar');
            $table->text('link_hasil')->nullable();
            $table->text('catatan')->nullable();
            $table->text('alasan_tolak')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};