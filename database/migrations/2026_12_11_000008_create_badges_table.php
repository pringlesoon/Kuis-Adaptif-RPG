<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Daftar 8 lencana (F7): Langkah Pertama, Penjelajah,
     * Sempurna, Topik Tuntas, Lulus Ujian, Pengulangan Bersih,
     * Naik Level 3, Streak 7.
     */
    public function up(): void
    {
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('nama', 100);
            $table->text('deskripsi')->nullable();
            $table->string('ikon', 10)->nullable();
            $table->string('kriteria', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('badges');
    }
};
