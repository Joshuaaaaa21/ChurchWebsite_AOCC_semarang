<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sermons', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 200);
            $table->string('speaker_name', 120);
            $table->date('sermon_date');
            $table->string('sermon_time', 40)->nullable();
            $table->string('youtube_url', 255);
            $table->string('youtube_video_id', 20)->nullable();
            $table->string('thumbnail_path', 255)->nullable();
            $table->text('summary')->nullable();
            $table->unsignedInteger('display_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'sermon_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sermons');
    }
};
