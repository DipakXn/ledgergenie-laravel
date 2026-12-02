<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Give each category and tag a content type so blog taxonomies stay
     * separate from later types such as case studies and ebooks.
     * Existing rows become blog records. No rows are deleted.
     */
    public function up(): void
    {
        $this->scopeTaxonomy('categories');
        $this->scopeTaxonomy('tags');
    }

    public function down(): void
    {
        $this->restoreTaxonomy('categories');
        $this->restoreTaxonomy('tags');
    }

    private function scopeTaxonomy(string $table): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        if (! Schema::hasColumn($table, 'type')) {
            Schema::table($table, function (Blueprint $blueprint): void {
                $blueprint->string('type')->default('blog');
            });
        }

        $indexes = collect(Schema::getIndexes($table));

        $slugUnique = $indexes->first(fn (array $index): bool => ($index['unique'] ?? false)
            && ! ($index['primary'] ?? false)
            && ($index['columns'] ?? []) === ['slug']);

        $hasComposite = $indexes->contains(fn (array $index): bool => ($index['unique'] ?? false)
            && ($index['columns'] ?? []) === ['type', 'slug']);

        if ($slugUnique === null && $hasComposite) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($slugUnique, $hasComposite): void {
            if (is_array($slugUnique) && filled($slugUnique['name'] ?? null)) {
                $blueprint->dropUnique($slugUnique['name']);
            }

            if (! $hasComposite) {
                $blueprint->unique(['type', 'slug']);
            }
        });
    }

    private function restoreTaxonomy(string $table): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'type')) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint): void {
            $blueprint->dropUnique(['type', 'slug']);
            $blueprint->unique('slug');
            $blueprint->dropColumn('type');
        });
    }
};
