<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->string('subject')->nullable();
            $table->text('recipient')->nullable();
            $table->string('sender')->nullable();
            $table->string('status', 20)->default('pending');
            $table->string('mailer', 50)->nullable();
            $table->string('smtp_host')->nullable();
            $table->unsignedInteger('smtp_port')->nullable();
            $table->string('encryption', 20)->nullable();
            $table->string('connection_summary')->nullable();
            $table->text('error_message')->nullable();
            $table->string('mailable')->nullable();
            $table->json('resend_context')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('created_at');
            $table->index('recipient');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_logs');
    }
};
