<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->boolean('slug_is_locked')->default(false)->after('slug');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->boolean('slug_is_locked')->default(false)->after('slug');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('slug_is_locked')->default(false)->after('slug');
        });

        Schema::table('tags', function (Blueprint $table) {
            $table->boolean('slug_is_locked')->default(false)->after('slug');
        });

        DB::table('pages')->update(['slug_is_locked' => true]);
        DB::table('articles')->update(['slug_is_locked' => true]);
        DB::table('categories')->update(['slug_is_locked' => true]);
        DB::table('tags')->update(['slug_is_locked' => true]);
    }

    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('slug_is_locked');
        });

        Schema::table('articles', function (Blueprint $table) {
            $table->dropColumn('slug_is_locked');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('slug_is_locked');
        });

        Schema::table('tags', function (Blueprint $table) {
            $table->dropColumn('slug_is_locked');
        });
    }
};