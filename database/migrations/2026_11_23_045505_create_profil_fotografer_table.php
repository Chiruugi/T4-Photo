<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_fotografer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->text('deskripsi_bio')->nullable();
            $table->string('lokasi_domisili');
            $table->string('gaya_foto')->nullable();
            $table->string('path_foto_profil')->nullable();
            $table->json('portofolio')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_fotografer');
    }
};