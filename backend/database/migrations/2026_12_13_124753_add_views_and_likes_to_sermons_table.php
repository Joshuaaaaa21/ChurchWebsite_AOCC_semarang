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
        if (Schema::hasTable('sermons')) {
            Schema::table('sermons', function (Blueprint $table): void {
                if (! Schema::hasColumn('sermons', 'views_count')) {
                    $table->unsignedInteger('views_count')->default(0)->after('summary');
                }

                if (! Schema::hasColumn('sermons', 'likes_count')) {
                    $table->unsignedInteger('likes_count')->default(0)->after('views_count');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('sermons')) {
            Schema::table('sermons', function (Blueprint $table): void {
                if (Schema::hasColumn('sermons', 'likes_count')) {
                    $table->dropColumn('likes_count');
                }

                if (Schema::hasColumn('sermons', 'views_count')) {
                    $table->dropColumn('views_count');
                }
            });
        }
    }
};
