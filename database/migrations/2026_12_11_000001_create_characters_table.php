<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Karakter RPG pengguna (F2): avatar, 1 dari 3 kelas
     * (Ksatria, Penyihir, Penjaga), nama, warna pakaian.
     * Satu pengguna punya satu karakter, dibuat sekali di awal.
     */
    public function up(): void
    {
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('avatar', 10);
            $table->string('kelas', 20);
            $table->string('nama', 12);
            $table->string('warna_pakaian', 10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('characters');
    }
};
