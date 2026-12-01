<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_persons', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('role_label', 120);
            $table->string('whatsapp_number', 30);
            $table->string('whatsapp_url', 255)->nullable();
            $table->string('category', 30)->default('general')->index();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_persons');
    }
};
