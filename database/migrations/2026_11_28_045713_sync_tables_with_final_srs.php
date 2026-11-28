<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah jenis_layanan & selaraskan nama kolom portofolio
        Schema::table('profil_fotografer', function (Blueprint $table) {
            $table->string('jenis_layanan', 100)->after('gaya_foto');
            $table->renameColumn('portofolio', 'path_portofolio');
        });

        // 2. Tambah persentase_dp pada paket_layanan
        Schema::table('paket_layanan', function (Blueprint $table) {
            $table->unsignedTinyInteger('persentase_dp')->default(50)->after('harga');
        });

        // 3. Tambah persentase_dp & selaraskan nama kolom pada pemesanan
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->renameColumn('waktu_pelaksanaan', 'tanggal_pelaksanaan');
            $table->renameColumn('alasan_tolak', 'alasan_penolakan');
            $table->unsignedTinyInteger('persentase_dp')->default(50)->after('total_harga');
        });
    }

    public function down(): void
    {
        Schema::table('profil_fotografer', function (Blueprint $table) {
            $table->dropColumn('jenis_layanan');
            $table->renameColumn('path_portofolio', 'portofolio');
        });

        Schema::table('paket_layanan', function (Blueprint $table) {
            $table->dropColumn('persentase_dp');
        });

        Schema::table('pemesanan', function (Blueprint $table) {
            $table->renameColumn('tanggal_pelaksanaan', 'waktu_pelaksanaan');
            $table->renameColumn('alasan_penolakan', 'alasan_tolak');
            $table->dropColumn('persentase_dp');
        });
    }
};