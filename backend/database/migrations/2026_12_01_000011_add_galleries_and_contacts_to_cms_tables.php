<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pastors', function (Blueprint $table): void {
            $table->json('gallery_photos')->nullable()->after('photo_alt');
            $table->boolean('use_photo')->default(true)->after('gallery_photos');
        });

        Schema::table('worship_categories', function (Blueprint $table): void {
            $table->json('gallery_images')->nullable()->after('hero_image_path');
            $table->foreignId('contact_person_id')
                ->nullable()
                ->after('gallery_images')
                ->constrained('contact_persons')
                ->nullOnDelete();
            $table->string('whatsapp_number', 30)->nullable()->after('contact_person_id');
        });

        Schema::table('growth_groups', function (Blueprint $table): void {
            $table->foreignId('contact_person_id')
                ->nullable()
                ->after('gallery_images')
                ->constrained('contact_persons')
                ->nullOnDelete();
            $table->string('whatsapp_number', 30)->nullable()->after('contact_person_id');
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->json('gallery_images')->nullable()->after('thumbnail_alt');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table): void {
            $table->dropColumn('gallery_images');
        });

        Schema::table('growth_groups', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('contact_person_id');
            $table->dropColumn('whatsapp_number');
        });

        Schema::table('worship_categories', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('contact_person_id');
            $table->dropColumn(['gallery_images', 'whatsapp_number']);
        });

        Schema::table('pastors', function (Blueprint $table): void {
            $table->dropColumn(['gallery_photos', 'use_photo']);
        });
    }
};
