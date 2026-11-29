<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('profil_fotografer', function (Blueprint $table) {
            $table->string('pengalaman', 100)->nullable()->after('gaya_foto');
        });
    }

    public function down(): void
    {
        Schema::table('profil_fotografer', function (Blueprint $table) {
            $table->dropColumn('pengalaman');
        });
    }
};
