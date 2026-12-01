<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->string('thumbnail_path', 255)->nullable();
            $table->string('thumbnail_alt', 200)->nullable();
            $table->string('short_description', 300);
            $table->text('description');
            $table->string('venue_name', 160);
            $table->string('address', 255);
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->string('external_url', 255)->nullable();
            $table->string('external_link_label', 100)->nullable();
            $table->foreignId('contact_person_id')
                ->nullable()
                ->constrained('contact_persons')
                ->nullOnDelete();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
