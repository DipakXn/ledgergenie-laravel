<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Page-level CSS and JavaScript for a single blog post.
     * Additive only: existing article rows and columns are left unchanged.
     */
    public function up(): void
    {
        if (! Schema::hasTable('articles')) {
            return;
        }

        Schema::table('articles', function (Blueprint $table) {
            if (! Schema::hasColumn('articles', 'additional_css')) {
                $table->longText('additional_css')->nullable();
            }

            if (! Schema::hasColumn('articles', 'additional_js')) {
                $table->longText('additional_js')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('articles')) {
            return;
        }

        Schema::table('articles', function (Blueprint $table) {
            if (Schema::hasColumn('articles', 'additional_css')) {
                $table->dropColumn('additional_css');
            }

            if (Schema::hasColumn('articles', 'additional_js')) {
                $table->dropColumn('additional_js');
            }
        });
    }
};
