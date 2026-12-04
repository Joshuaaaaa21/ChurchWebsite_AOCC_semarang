<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('site_contents')) {
            DB::table('site_contents')
                ->where('content_key', 'hero_subtitle')
                ->where('label', 'Subjudul Hero')
                ->update(['label' => 'Sub Text Hero']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('site_contents')) {
            DB::table('site_contents')
                ->where('content_key', 'hero_subtitle')
                ->where('label', 'Sub Text Hero')
                ->update(['label' => 'Subjudul Hero']);
        }
    }
};
