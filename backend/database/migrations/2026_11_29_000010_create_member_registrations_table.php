<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_registrations', function (Blueprint $table): void {
            $table->id();
            $table->string('first_name', 80);
            $table->string('last_name', 80);
            $table->string('church_origin', 150);
            $table->string('member_status', 80);
            $table->string('birth_info', 120);
            $table->string('email', 150);
            $table->string('phone', 40);
            $table->string('status', 20)->default('unread')->index();
            $table->timestamp('read_at')->nullable();
            $table->foreignId('read_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('email_delivery_status', 20)->default('pending')->index();
            $table->timestamp('email_sent_at')->nullable();
            $table->unsignedTinyInteger('email_retry_count')->default(0);
            $table->text('email_error')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_registrations');
    }
};
