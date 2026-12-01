<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Store the shared Blade template selected for each post.
     * Skipped when the create-blog migration already added the column.
     */
    public function up(): void
    {
        if (! Schema::hasTable('articles') || Schema::hasColumn('articles', 'template')) {
            return;
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->string('template')->default('post')->after('slug');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('articles') || ! Schema::hasColumn('articles', 'template')) {
            return;
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('template');
        });
    }
};
