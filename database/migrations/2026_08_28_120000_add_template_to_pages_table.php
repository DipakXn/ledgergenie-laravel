<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->string('template', 64)->nullable()->after('slug')->index();
        });

        $slugToTemplate = [
            '/' => 'home',
            'home' => 'home',
            'pricing' => 'pricing',
            'why-us' => 'why-us',
            'contact-us' => 'contact',
            'privacy-policy' => 'privacy',
            'terms-and-conditions' => 'terms',
        ];

        foreach ($slugToTemplate as $slug => $template) {
            DB::table('pages')
                ->where('slug', $slug)
                ->whereNull('template')
                ->update(['template' => $template]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndex(['template']);
            $table->dropColumn('template');
        });
    }
};
