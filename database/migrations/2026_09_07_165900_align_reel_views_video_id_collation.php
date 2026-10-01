<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reel_views')) {
            return;
        }

        // Match videos.id (utf8mb4_general_ci). Laravel created this table with unicode_ci.
        DB::statement('ALTER TABLE reel_views MODIFY video_id VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL');
    }

    public function down(): void
    {
        if (! Schema::hasTable('reel_views')) {
            return;
        }

        DB::statement('ALTER TABLE reel_views MODIFY video_id VARCHAR(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL');
    }
};
