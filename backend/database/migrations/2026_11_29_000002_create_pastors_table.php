<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pastors', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('role_title', 150);
            $table->text('bio')->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->string('photo_alt', 200)->nullable();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pastors');
    }
};
