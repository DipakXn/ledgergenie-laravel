<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_health_checks', function (Blueprint $table) {
            $table->id();
            $table->timestamp('checked_at')->index();
            $table->string('trigger', 32);
            $table->string('overall_status', 32);
            $table->json('checks');
            $table->string('summary', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_health_checks');
    }
};