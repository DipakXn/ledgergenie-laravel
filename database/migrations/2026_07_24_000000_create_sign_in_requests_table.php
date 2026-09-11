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
        Schema::create('sign_in_requests', function (Blueprint $table) {
            $table->id();
            $table->string('region', 100);
            $table->string('user_type', 50); // CPA / Business
            $table->string('plan', 150);
            $table->date('preferred_date')->nullable();
            $table->string('preferred_time', 20)->nullable();
            $table->string('name', 100);
            $table->text('email'); // Supports Eloquent encrypted casting
            $table->string('company', 150)->nullable();
            $table->text('phone')->nullable(); // Supports Eloquent encrypted casting
            $table->text('message')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->index('user_type');
            $table->index('is_read');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sign_in_requests');
    }
};
