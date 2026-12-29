<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the URL redirect manager. Existing tables and rows are left unchanged.
     */
    public function up(): void
    {
        Schema::create('url_redirects', function (Blueprint $table) {
            $table->id();
            $table->string('destination_url', 2048)->nullable();
            $table->unsignedSmallInteger('status_code');
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedBigInteger('hit_count')->default(0);
            $table->timestamp('last_accessed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('url_redirect_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('url_redirect_id')->constrained('url_redirects')->cascadeOnDelete();
            $table->string('source_url', 2048);
            $table->string('match_type', 32);
            $table->boolean('ignore_case')->default(false);
            $table->string('comparison_key', 255);
            $table->timestamps();

            $table->index(['match_type', 'comparison_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('url_redirect_sources');
        Schema::dropIfExists('url_redirects');
    }
};
