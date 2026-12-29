<?php

namespace App\Filament\Forms;

use App\Models\Concerns\HasAutoSlug;
use App\Modules\Common\TaxonomyType;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

final class SlugFields
{
    /**
     * @param  callable(?string, Set, Get): void|null  $afterAutoSlug
     * @return list<\Filament\Forms\Components\Component>
     */
    public static function schema(
        string $sourceField = 'title',
        ?string $statusField = 'status',
        bool $allowHomeSlug = false,
        bool $trackPublishState = true,
        ?callable $publicUrlLabel = null,
        ?callable $slugInputExtra = null,
        ?callable $afterAutoSlug = null,
        ?callable $onSlugBlur = null,
    ): array {
        $components = [
            Hidden::make('slug_is_locked')
                ->default(false)
                ->dehydrated()
                ->columnSpanFull(),
        ];

        if ($trackPublishState) {
            $components[] = Placeholder::make('slug_immutable_notice')
                ->label('')
                ->visible(fn (Get $get, ?Model $record): bool => self::isFormImmutable($record, $statusField !== null ? $get($statusField) : null))
                ->content('Public URL is fixed while this record is published or scheduled. Set status to Draft to change the slug.')
                ->columnSpanFull();
        }

        $slugInput = TextInput::make('slug')
            ->required()
            ->maxLength(255)
            ->unique(ignoreRecord: true)
            ->disabled(fn (Get $get, ?Model $record): bool => $trackPublishState && self::isFormImmutable($record, $statusField !== null ? $get($statusField) : null))
            ->live(onBlur: true)
            ->afterStateUpdated(function (?string $state, Set $set, Get $get) use ($sourceField, $allowHomeSlug, $statusField, $trackPublishState, $onSlugBlur): void {
                if ($trackPublishState && self::isFormImmutable(null, $statusField !== null ? $get($statusField) : null)) {
                    return;
                }

                self::markLockedWhenCustom(
                    (string) $state,
                    (string) $get($sourceField),
                    $set,
                    $allowHomeSlug,
                );

                if ($onSlugBlur !== null) {
                    $onSlugBlur($state, $set, $get);
                }
            })
            ->hintAction(
                Action::make('resetSlugFromSource')
                    ->label('Reset from '.($sourceField === 'name' ? 'name' : 'title'))
                    ->visible(function (Get $get, ?Model $record) use ($sourceField, $statusField, $trackPublishState): bool {
                        if ($trackPublishState && self::isFormImmutable($record, $statusField !== null ? $get($statusField) : null)) {
                            return false;
                        }

                        return (bool) $get('slug_is_locked');
                    })
                    ->action(function (Set $set, Get $get) use ($sourceField, $allowHomeSlug, $afterAutoSlug): void {
                        $source = (string) $get($sourceField);
                        $set('slug_is_locked', false);
                        $set('slug', self::slugFromSource($source, $allowHomeSlug));

                        if ($afterAutoSlug !== null) {
                            $afterAutoSlug($source, $set, $get);
                        }
                    })
            );

        if ($publicUrlLabel !== null) {
            $slugInput->helperText(fn (Get $get): string => (string) $publicUrlLabel($get));
        }

        if ($slugInputExtra !== null) {
            $slugInputExtra($slugInput);
        }

        $components[] = $slugInput;

        return $components;
    }

    public static function configureSourceField(
        TextInput $field,
        string $statusField = 'status',
        bool $allowHomeSlug = false,
        bool $trackPublishState = true,
        ?callable $afterAutoSlug = null,
    ): TextInput {
        return $field
            ->live(debounce: 500)
            ->afterStateUpdated(function (?string $state, Set $set, Get $get, ?Model $record) use (
                $statusField,
                $allowHomeSlug,
                $trackPublishState,
                $afterAutoSlug,
            ): void {
                self::syncSourceToSlug(
                    $state,
                    $set,
                    $get,
                    statusField: $statusField,
                    allowHomeSlug: $allowHomeSlug,
                    record: $record,
                    afterAutoSlug: $afterAutoSlug,
                    trackPublishState: $trackPublishState,
                );
            });
    }

    public static function syncSourceToSlug(
        ?string $source,
        Set $set,
        Get $get,
        string $statusField = 'status',
        bool $allowHomeSlug = false,
        ?Model $record = null,
        ?callable $afterAutoSlug = null,
        bool $trackPublishState = true,
    ): void {
        $status = $statusField !== null ? $get($statusField) : null;

        if ($trackPublishState && self::isFormImmutable($record, $status)) {
            return;
        }

        if ($record?->exists && (bool) $get('slug_is_locked')) {
            return;
        }

        $set('slug', self::slugFromSource((string) $source, $allowHomeSlug));

        if ($afterAutoSlug !== null) {
            $afterAutoSlug($source, $set, $get);
        }
    }

  /**
     * @return list<\Filament\Forms\Components\Component>
     */
    public static function taxonomyCreateOptionSchema(string $taxonomyType = TaxonomyType::BLOG): array
    {
        return [
            TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->live(debounce: 500)
                ->afterStateUpdated(function (?string $state, Set $set): void {
                    $set('slug_is_locked', false);
                    $set('slug', Str::slug((string) $state));
                }),

            Hidden::make('slug_is_locked')
                ->default(false)
                ->dehydrated(),

            TextInput::make('slug')
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (?string $state, Set $set, Get $get): void {
                    self::markLockedWhenCustom((string) $state, (string) $get('name'), $set, false);
                })
                ->unique(
                    modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('type', $taxonomyType),
                ),

            Hidden::make('type')
                ->default($taxonomyType)
                ->dehydrated(),
        ];
    }

    public static function isFormImmutable(?Model $record, mixed $status): bool
    {
        return HasAutoSlug::isSlugFormImmutable($record, $status);
    }

    protected static function slugFromSource(string $source, bool $allowHomeSlug): string
    {
        if ($allowHomeSlug && (trim($source) === '' || Str::slug($source) === 'home')) {
            return '/';
        }

        return Str::slug($source);
    }

    protected static function markLockedWhenCustom(
        string $slug,
        string $source,
        Set $set,
        bool $allowHomeSlug,
    ): void {
        $manual = trim($slug);

        if ($allowHomeSlug && ($manual === '/' || $manual === 'home')) {
            $set('slug_is_locked', true);

            return;
        }

        $auto = self::slugFromSource($source, $allowHomeSlug);
        $normalized = Str::slug($manual);

        if ($normalized !== '' && $normalized !== $auto) {
            $set('slug_is_locked', true);
        }
    }

    public static function pagePublicUrlLabel(Get $get): string
    {
        $slug = trim((string) $get('slug'));

        if ($slug === '/' || $slug === 'home') {
            return 'Public URL: '.url('/').' (homepage)';
        }

        return 'Public URL: '.url('/'.ltrim($slug, '/').'/');
    }

    public static function articlePublicUrlLabel(Get $get): string
    {
        $slug = trim((string) $get('slug'));

        return 'Public URL: '.url('/blog/'.ltrim($slug, '/').'/');
    }

    public static function caseStudyPublicUrlLabel(Get $get): string
    {
        $slug = trim((string) $get('slug'));

        return 'Public URL: '.url('/case-study/'.ltrim($slug, '/').'/');
    }

}