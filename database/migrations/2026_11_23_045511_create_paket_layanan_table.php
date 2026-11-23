<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fotografer_id')->constrained('profil_fotografer')->cascadeOnDelete();
            $table->string('nama_paket');
            $table->decimal('harga', 12, 2);
            $table->integer('durasi_jam');
            $table->integer('jumlah_foto_edit');
            $table->text('deskripsi');
            $table->enum('status_paket', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_layanan');
    }
};