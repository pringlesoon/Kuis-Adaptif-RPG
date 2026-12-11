<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Bank soal. Tiap soal punya tingkat kesulitan
     * (1 mudah, 2 sedang, 3 susah), penjelasan untuk
     * umpan balik segera, dan petunjuk untuk skill Petunjuk.
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('tingkat');
            $table->text('pertanyaan');
            $table->text('penjelasan');
            $table->text('petunjuk');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
