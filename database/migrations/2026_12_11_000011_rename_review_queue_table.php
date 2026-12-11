<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Perbaikan nama tabel antrean pengulangan:
     * migrasi awal membuat `review_queue` (tunggal), padahal
     * model ReviewQueue mencari `review_queues` (jamak).
     */
    public function up(): void
    {
        if (Schema::hasTable('review_queue') && ! Schema::hasTable('review_queues')) {
            Schema::rename('review_queue', 'review_queues');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('review_queues') && ! Schema::hasTable('review_queue')) {
            Schema::rename('review_queues', 'review_queue');
        }
    }
};
