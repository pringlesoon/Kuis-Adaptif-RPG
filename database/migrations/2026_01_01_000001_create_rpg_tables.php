<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // F2 — Karakter pemain (satu karakter per pengguna).
        Schema::create('characters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('nama', 50);
            $table->string('kelas', 20); // ksatria | penyihir | penjaga
            $table->string('avatar', 10);
            $table->string('warna_pakaian', 10);
            $table->timestamps();
        });

        // Topik struktur data (8 topik dari katalog prototipe).
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('nama', 50);
            $table->text('deskripsi')->nullable();
            $table->string('warna', 10)->default('#2563EB');
            $table->string('latar', 10)->default('#DBEAFE');
            $table->string('ikon', 20)->default('topik');
            $table->timestamps();
        });

        // Soal (48 soal dari katalog prototipe).
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('tingkat'); // 1 mudah, 2 sedang, 3 susah
            $table->text('pertanyaan');
            $table->text('penjelasan');
            $table->text('tips')->nullable();
            $table->timestamps();
        });

        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->text('teks');
            $table->boolean('benar')->default(false);
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();
        });

        // Progres pengguna: XP, level, streak, penguasaan per topik (JSON).
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedInteger('total_xp')->default(0);
            $table->unsignedInteger('level')->default(1);
            $table->unsignedInteger('streak')->default(0);
            $table->date('last_activity_date')->nullable();
            $table->json('topics')->nullable(); // {slug: {mastered: [question_id, ...]}}
            $table->timestamps();
        });

        // Satu sesi latihan / ujian / pengulangan.
        Schema::create('attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('topic_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 20); // latihan | ujian | pengulangan
            $table->string('status', 20)->default('berjalan'); // berjalan | selesai
            $table->json('question_ids'); // urutan soal sesi ini
            $table->unsignedTinyInteger('current_index')->default(0);
            $table->unsignedTinyInteger('tingkat_saat_ini')->default(2); // kesulitan adaptif berjalan
            $table->unsignedInteger('total_soal')->default(0);
            $table->unsignedInteger('benar')->default(0);
            $table->unsignedInteger('xp_earned')->default(0);
            $table->unsignedTinyInteger('skor')->nullable(); // persen, untuk ujian
            $table->dateTime('deadline')->nullable(); // batas waktu ujian
            $table->dateTime('started_at')->nullable();
            $table->dateTime('finished_at')->nullable();
            $table->timestamps();
        });

        // Jawaban per soal dalam satu sesi.
        Schema::create('attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_option_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('benar')->default(false);
            $table->unsignedInteger('xp')->default(0);
            $table->timestamps();
        });

        // Daftar soal yang pernah dijawab salah (untuk diulang).
        Schema::create('review_queue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('jumlah_salah')->default(1);
            $table->dateTime('last_wrong_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'question_id']);
        });

        // Lencana pencapaian.
        Schema::create('badges', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('nama', 50);
            $table->text('deskripsi')->nullable();
            $table->string('ikon', 10)->default('🏅');
            $table->timestamps();
        });

        Schema::create('badge_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('badge_id')->constrained()->cascadeOnDelete();
            $table->dateTime('earned_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'badge_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('badge_user');
        Schema::dropIfExists('badges');
        Schema::dropIfExists('review_queue');
        Schema::dropIfExists('attempt_answers');
        Schema::dropIfExists('attempts');
        Schema::dropIfExists('user_progress');
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('topics');
        Schema::dropIfExists('characters');
    }
};
