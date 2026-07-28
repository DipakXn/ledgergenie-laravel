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
        Schema::table('sign_in_requests', function (Blueprint $table) {
            $table->string('preferred_time', 20)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sign_in_requests', function (Blueprint $table) {
            $table->string('preferred_time', 20)->nullable(false)->change();
        });
    }
};
