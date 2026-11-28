<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE pemesanan MODIFY COLUMN status_invoice ENUM('belum_bayar', 'dp', 'menunggu_pelunasan', 'lunas', 'ditolak') NOT NULL DEFAULT 'belum_bayar'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE pemesanan MODIFY COLUMN status_invoice ENUM('belum_bayar', 'dp', 'lunas', 'ditolak') NOT NULL DEFAULT 'belum_bayar'");
    }
};
