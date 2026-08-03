# LedgerGenie Modular Architecture

This document describes how the codebase is designed to scale dynamically. Future modules (Blog, Categories, Tags, Authors, Media Library, Case Studies, Newsletter, Knowledge Base) can plug directly into the current setup using standard patterns.

---

## 1. Modular Directory Structure
All future modules will be organized under the `App\Modules` namespace. This keeps domain logic separated from core application code:

- `app/Modules/Blog/`: Articles, Blog Filament resources, controllers.
- `app/Modules/CaseStudies/`: Case study items, client success listings.
- `app/Modules/KnowledgeBase/`: Help documents, FAQ categories, search logic.
- `app/Modules/Newsletter/`: Subscriber listings, mailing integrations.
- `app/Modules/Media/`: Advanced asset uploads, media libraries.
- `app/Modules/Common/`: Modular contracts, traits, base entities.

---

## 2. Common Contracts & Interfaces
Core behaviors are extracted into interfaces inside [app/Modules/Common/Contracts/](file:///c:/Users/dipak.kavathe/Documents/GitHub/ledgergenie-laravel/app/Modules/Common/Contracts/):

1. **[PublishableInterface](file:///c:/Users/dipak.kavathe/Documents/GitHub/ledgergenie-laravel/app/Modules/Common/Contracts/PublishableInterface.php)**:
   - Implemented by: `Page`, and future `Article` (Blog), `CaseStudy`, `KnowledgeBaseDoc`.
   - Forces uniform status validation and schedule date queries.

2. **[CategorizableInterface](file:///c:/Users/dipak.kavathe/Documents/GitHub/ledgergenie-laravel/app/Modules/Common/Contracts/CategorizableInterface.php)**:
   - Implemented by: `Page` (optional), and future `Article`, `KnowledgeBaseDoc`.
   - Defines a `MorphToMany` relationship to Category models.

3. **[TaggableInterface](file:///c:/Users/dipak.kavathe/Documents/GitHub/ledgergenie-laravel/app/Modules/Common/Contracts/TaggableInterface.php)**:
   - Implemented by: `Page` (optional), and future `Article`.
   - Defines a `MorphToMany` relationship to Tag models.

---

## 3. Database Schema Blueprint for Modularity
Future tables will associate categories, tags, and media to pages/articles using polymorphic database columns to avoid table duplication:

### Category Table Mapping
```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->text('description')->nullable();
    $table->timestamps();
});

Schema::create('categorizables', function (Blueprint $table) {
    $table->foreignId('category_id')->constrained()->cascadeOnDelete();
    $table->morphs('categorizable'); // Generates categorizable_id and categorizable_type columns
});
```

### Tag Table Mapping
```php
Schema::create('tags', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->timestamps();
});

Schema::create('taggables', function (Blueprint $table) {
    $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
    $table->morphs('taggable'); // Generates taggable_id and taggable_type
});
```
