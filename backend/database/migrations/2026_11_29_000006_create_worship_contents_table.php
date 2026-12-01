<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worship_contents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('worship_category_id')
                ->constrained('worship_categories')
                ->cascadeOnDelete();
            $table->string('section_type', 30);
            $table->string('title', 160);
            $table->string('subtitle', 160)->nullable();
            $table->text('body')->nullable();
            $table->string('media_url', 255)->nullable();
            $table->string('image_path', 255)->nullable();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['worship_category_id', 'section_type', 'is_active'], 'worship_contents_cat_type_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worship_contents');
    }
};
