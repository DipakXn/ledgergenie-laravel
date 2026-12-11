<?php

namespace App\Filament\Forms;

use App\Filament\Forms\MediaLibraryPicker;
use App\Models\User;
use App\Modules\Blog\Models\Article;
use App\Modules\CaseStudies\Models\CaseStudy;
use App\Support\Content\ContentBlocks;
use App\Support\Content\HtmlToContentBlocks;
use App\Support\HtmlSanitizer;
use Filament\Actions\Action;
use Filament\Forms\Components\Builder as FormBuilder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class ArticleContentBuilder
{
    public static function section(): Section
    {
        return Section::make('Content Builder')
            ->description('Add reusable blocks, then drag them into order. Use HTML Code to paste markup and convert it into the same heading, paragraph, and other native blocks. Use image and gallery blocks for inline media, and CTA blocks for in-content calls to action.')
            ->columnSpanFull()
            ->schema([
                self::builder(),
                Section::make('Additional CSS & JavaScript')
                    ->description('Optional page-level CSS and JavaScript for this record only. These are not stored in content blocks and are never output on listing or archive pages.')
                    ->collapsed()
                    ->visible(fn (Article|CaseStudy|null $record): bool => self::canEditPageAssets($record))
                    ->schema([
                        Textarea::make('additional_css')
                            ->label('CSS')
                            ->rows(8)
                            ->columnSpanFull(),
                        Textarea::make('additional_js')
                            ->label('JavaScript')
                            ->rows(8)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function builder(): FormBuilder
    {
        return FormBuilder::make('content')
            ->label('Content Builder')
            ->required()
            ->blockNumbers(false)
            ->blockIcons(true)
            ->collapsible()
            ->collapsed()
            ->persistCollapsed()
            ->reorderable()
            ->reorderableWithDragAndDrop()
            ->reorderableWithButtons(false)
            ->addActionLabel('Add to content Builder')
            ->addAction(fn (Action $action): Action => $action->action(
                function (array $arguments, FormBuilder $component, array $data = []): void {
                    self::insertBlock($component, null, (string) ($arguments['block'] ?? ''), $data);
                }
            ))
            ->addBetweenAction(fn (Action $action): Action => $action->action(
                function (array $arguments, FormBuilder $component, array $data = []): void {
                    self::insertBlock(
                        $component,
                        isset($arguments['afterItem']) ? (string) $arguments['afterItem'] : null,
                        (string) ($arguments['block'] ?? ''),
                        $data,
                    );
                    $component->partiallyRender();
                }
            ))
            ->blocks([
                self::paragraphBlock(),
                self::headingBlock(),
                self::imageBlock(),
                self::galleryBlock(),
                self::quoteBlock(),
                self::buttonsBlock(),
                self::ctaBlock(),
                self::embedBlock(),
                self::htmlBlock(),
                self::codeBlock(),
                self::tableBlock(),
                self::faqBlock(),
                self::calloutBlock(),
            ])
            ->columnSpanFull()
            ->rule(function (Get $get): \Closure {
                return function (string $attribute, mixed $value, \Closure $fail) use ($get): void {
                    if (ContentBlocks::containsHtmlCode($value)) {
                        $fail('Convert the HTML Code block before saving. It is not stored.');

                        return;
                    }

                    if (! in_array($get('status'), ['published', 'scheduled'], true)) {
                        return;
                    }

                    if (ContentBlocks::isBlank($value)) {
                        $fail('Content is required when the post is published or scheduled.');
                    }
                };
            });
    }

    private static function paragraphBlock(): Block
    {
        return Block::make('paragraph')
            ->label('Paragraph')
            ->icon(Heroicon::Bars3BottomLeft)
            ->schema([
                self::richText('content'),
            ]);
    }

    private static function headingBlock(): Block
    {
        return Block::make('heading')
            ->label('Heading')
            ->icon(Heroicon::Bars3)
            ->schema([
                TextInput::make('text')
                    ->label('Heading')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Select::make('level')
                    ->options([
                        'h2' => 'H2',
                        'h3' => 'H3',
                        'h4' => 'H4',
                    ])
                    ->default('h2')
                    ->required()
                    ->native(false),
                Select::make('align')
                    ->label('Alignment')
                    ->options([
                        'left' => 'Left',
                        'center' => 'Center',
                    ])
                    ->default('left')
                    ->required()
                    ->native(false),
            ]);
    }

    private static function imageBlock(): Block
    {
        return Block::make('image')
            ->label('Image')
            ->icon(Heroicon::Photo)
            ->schema([
                self::imageUpload('image'),
                TextInput::make('alt')
                    ->label('Alt text')
                    ->required()
                    ->maxLength(255),
                TextInput::make('caption')
                    ->maxLength(255),
            ]);
    }

    private static function galleryBlock(): Block
    {
        return Block::make('gallery')
            ->label('Gallery')
            ->icon(Heroicon::Squares2x2)
            ->schema([
                TextInput::make('title')
                    ->maxLength(255),
                TextInput::make('caption')
                    ->maxLength(255)
                    ->columnSpanFull(),
                Repeater::make('images')
                    ->reorderable()
                    ->collapsible()
                    ->collapsed()
                    ->minItems(1)
                    ->defaultItems(1)
                    ->addActionLabel('Add image')
                    ->schema([
                        self::imageUpload('image'),
                        TextInput::make('alt')
                            ->label('Alt text')
                            ->maxLength(255),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    private static function quoteBlock(): Block
    {
        return Block::make('quote')
            ->label('Quote')
            ->icon(Heroicon::ChatBubbleBottomCenterText)
            ->schema([
                Textarea::make('quote')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),
                TextInput::make('author')
                    ->maxLength(255),
                TextInput::make('role')
                    ->maxLength(255),
            ]);
    }

    private static function buttonsBlock(): Block
    {
        return Block::make('buttons')
            ->label('Buttons')
            ->icon(Heroicon::Sparkles)
            ->schema([
                TextInput::make('title')
                    ->maxLength(255)
                    ->columnSpanFull(),
                Repeater::make('buttons')
                    ->reorderable()
                    ->minItems(1)
                    ->maxItems(3)
                    ->defaultItems(1)
                    ->addActionLabel('Add button')
                    ->schema([
                        TextInput::make('label')
                            ->required()
                            ->maxLength(80),
                        TextInput::make('url')
                            ->label('URL')
                            ->required()
                            ->maxLength(2048),
                        Select::make('style')
                            ->options([
                                'primary' => 'Primary',
                                'secondary' => 'Secondary',
                                'dark' => 'Dark',
                            ])
                            ->default('primary')
                            ->required()
                            ->native(false),
                        Select::make('target')
                            ->label('Open in')
                            ->options([
                                'same' => 'Same tab',
                                'blank' => 'New tab',
                            ])
                            ->default('same')
                            ->required()
                            ->native(false),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    private static function ctaBlock(): Block
    {
        return Block::make('cta')
            ->label('CTA')
            ->icon(Heroicon::RocketLaunch)
            ->schema([
                TextInput::make('heading')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('description')
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('button_label')
                    ->label('Button label')
                    ->required()
                    ->maxLength(80),
                TextInput::make('button_url')
                    ->label('Button URL')
                    ->required()
                    ->maxLength(2048),
                Select::make('button_target')
                    ->label('Open in')
                    ->options([
                        'same' => 'Same tab',
                        'blank' => 'New tab',
                    ])
                    ->default('same')
                    ->required()
                    ->native(false),
                Select::make('icon')
                    ->options([
                        '' => 'None',
                        'arrow' => 'Arrow',
                        'check' => 'Check',
                        'sparkles' => 'Sparkles',
                        'megaphone' => 'Megaphone',
                    ])
                    ->default('')
                    ->native(false),
                Select::make('theme')
                    ->options([
                        'navy' => 'Navy',
                        'green' => 'Green',
                        'light' => 'Light',
                    ])
                    ->default('navy')
                    ->required()
                    ->native(false),
            ]);
    }

    private static function embedBlock(): Block
    {
        return Block::make('embed')
            ->label('Embed')
            ->icon(Heroicon::PlayCircle)
            ->schema([
                TextInput::make('url')
                    ->label('URL')
                    ->required()
                    ->maxLength(2048)
                    ->columnSpanFull(),
                TextInput::make('title')
                    ->maxLength(255),
                TextInput::make('caption')
                    ->maxLength(255),
            ]);
    }

    private static function htmlBlock(): Block
    {
        return Block::make(ContentBlocks::HTML_CODE)
            ->label('HTML Code')
            ->icon(Heroicon::CodeBracket)
            ->schema([
                Textarea::make('html')
                    ->label('HTML')
                    ->rows(10)
                    ->live(debounce: 500)
                    ->columnSpanFull(),
                Html::make(fn (Get $get): HtmlString => self::htmlPreview($get('html')))
                    ->key(fn (Get $get): string => 'html-preview-'.md5(HtmlSanitizer::clean((string) $get('html'))))
                    ->columnSpanFull(),
                Actions::make([
                    self::convertAction(),
                ])->key('convertHtml')->columnSpanFull(),
            ]);
    }

    private static function codeBlock(): Block
    {
        return Block::make('code')
            ->label('Code')
            ->icon(Heroicon::CommandLine)
            ->schema([
                TextInput::make('language')
                    ->default('plaintext')
                    ->maxLength(40)
                    ->required(),
                TextInput::make('filename')
                    ->maxLength(255),
                Textarea::make('source')
                    ->required()
                    ->rows(12)
                    ->columnSpanFull(),
            ]);
    }

    private static function tableBlock(): Block
    {
        return Block::make('table')
            ->label('Table')
            ->icon(Heroicon::TableCells)
            ->schema([
                TextInput::make('caption')
                    ->maxLength(255)
                    ->columnSpanFull(),
                Repeater::make('headers')
                    ->label('Header cells')
                    ->reorderable()
                    ->minItems(1)
                    ->defaultItems(1)
                    ->addActionLabel('Add header cell')
                    ->schema([
                        TextInput::make('text')
                            ->label('Header')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columnSpanFull(),
                Repeater::make('rows')
                    ->reorderable()
                    ->collapsible()
                    ->minItems(1)
                    ->defaultItems(1)
                    ->addActionLabel('Add row')
                    ->schema([
                        Repeater::make('cells')
                            ->reorderable()
                            ->minItems(1)
                            ->defaultItems(1)
                            ->addActionLabel('Add cell')
                            ->schema([
                                TextInput::make('text')
                                    ->label('Cell')
                                    ->maxLength(1000),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    private static function faqBlock(): Block
    {
        return Block::make('faq')
            ->label('FAQ')
            ->icon(Heroicon::QuestionMarkCircle)
            ->schema([
                TextInput::make('title')
                    ->maxLength(255)
                    ->columnSpanFull(),
                Repeater::make('items')
                    ->label('Questions')
                    ->reorderable()
                    ->collapsible()
                    ->collapsed()
                    ->minItems(1)
                    ->defaultItems(1)
                    ->addActionLabel('Add question')
                    ->schema([
                        TextInput::make('question')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        self::richText('answer')->label('Answer'),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    private static function calloutBlock(): Block
    {
        return Block::make('callout')
            ->label('Callout')
            ->icon(Heroicon::Megaphone)
            ->schema([
                Select::make('tone')
                    ->options([
                        'info' => 'Info',
                        'success' => 'Success',
                        'warning' => 'Warning',
                        'danger' => 'Danger',
                    ])
                    ->default('info')
                    ->required()
                    ->native(false),
                TextInput::make('title')
                    ->maxLength(255),
                self::richText('content'),
            ]);
    }

    private static function richText(string $name): RichEditor
    {
        return RichEditor::make($name)
            ->toolbarButtons([
                ['bold', 'italic', 'underline', 'link'],
                ['h2', 'h3'],
                ['blockquote', 'bulletList', 'orderedList'],
                ['code', 'codeBlock'],
                ['undo', 'redo'],
            ])
            ->columnSpanFull();
    }

    private static function imageUpload(string $name): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->disk(ContentBlocks::diskName())
            ->directory(ContentBlocks::DIRECTORY)
            ->visibility('public')
            ->required()
            ->hintAction(fn (FileUpload $component): Action => MediaLibraryPicker::forField($component))
            ->columnSpanFull();
    }

    private static function convertAction(): Action
    {
        return Action::make('convertToBlocks')
            ->label('Convert to Content Blocks')
            ->button()
            ->action(function (Component $component, Get $get): void {
                $blocks = HtmlToContentBlocks::convert((string) $get('html'));

                if ($blocks === []) {
                    Notification::make()
                        ->title('Nothing safe to convert.')
                        ->warning()
                        ->send();

                    return;
                }

                if (! self::replaceWithBlocks($component, $blocks)) {
                    Notification::make()
                        ->title('The HTML block could not be converted.')
                        ->danger()
                        ->send();

                    return;
                }

                Notification::make()
                    ->title('Converted to content blocks.')
                    ->success()
                    ->send();
            });
    }

    private static function htmlPreview(mixed $html): HtmlString
    {
        $clean = HtmlSanitizer::clean(is_string($html) ? $html : '');
        $body = $clean === ''
            ? '<p class="text-sm text-gray-500">The preview appears here after you paste HTML.</p>'
            : $clean;

        return new HtmlString(
            '<div>'
            .'<div class="mb-2 text-sm font-medium text-gray-950 dark:text-white">Preview</div>'
            .'<div wire:ignore class="fi-prose fi-html-preview max-w-none rounded-lg bg-white p-4 ring-1 ring-gray-950/10 dark:bg-white/5 dark:ring-white/10" style="display:block;overflow:visible;-webkit-line-clamp:unset;">'
            .$body
            .'</div></div>'
        );
    }

    /**
     * @param  list<array{type: string, data: array<string, mixed>}>  $blocks
     */
    private static function replaceWithBlocks(Component $component, array $blocks): bool
    {
        $builder = self::parentBuilder($component);

        if (! $builder instanceof FormBuilder) {
            return false;
        }

        $uuid = self::itemKey($component, $builder);
        $items = $builder->getRawState() ?? [];

        if ($uuid === null || ! array_key_exists($uuid, $items)) {
            return false;
        }

        $rebuilt = [];
        $inserted = [];

        foreach ($items as $key => $item) {
            if ((string) $key !== $uuid) {
                $rebuilt[$key] = $item;

                continue;
            }

            foreach ($blocks as $block) {
                $newKey = $builder->generateUuid() ?: (string) Str::uuid();
                $rebuilt[$newKey] = $block;
                $inserted[$newKey] = $block;
            }
        }

        $builder->rawState($rebuilt);

        foreach ($inserted as $key => $block) {
            $builder->getChildSchema($key)?->fill($block['data'] ?? []);
        }

        $builder->collapsed(false, shouldMakeComponentCollapsible: false);
        $builder->callAfterStateUpdated();
        $builder->partiallyRender();

        return true;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function insertBlock(FormBuilder $component, ?string $afterItem, string $type, array $data): void
    {
        if ($type === '') {
            return;
        }

        $newKey = $component->generateUuid();
        $items = $component->getRawState() ?? [];
        $block = [
            'type' => $type,
            'data' => $data,
        ];

        if ($afterItem === null) {
            if ($newKey) {
                $items[$newKey] = $block;
            } else {
                $items[] = $block;
                $newKey = array_key_last($items);
            }
        } else {
            $rebuilt = [];

            foreach ($items as $key => $item) {
                $rebuilt[$key] = $item;

                if ((string) $key === $afterItem) {
                    if ($newKey) {
                        $rebuilt[$newKey] = $block;
                    } else {
                        $rebuilt[] = $block;
                        $newKey = array_key_last($rebuilt);
                    }
                }
            }

            $items = $rebuilt;
        }

        $component->rawState($items);
        $component->getChildSchema($newKey)?->fill($data === [] ? null : $data);
        $component->collapsed(true, shouldMakeComponentCollapsible: false);
        $component->callAfterStateUpdated();
    }

    private static function parentBuilder(Component $component): ?FormBuilder
    {
        $current = $component;

        while ($current) {
            if ($current instanceof FormBuilder) {
                return $current;
            }

            $current = $current->getContainer()->getParentComponent();
        }

        return null;
    }

    private static function itemKey(Component $component, FormBuilder $builder): ?string
    {
        $path = (string) $component->getStatePath();
        $builderPath = (string) $builder->getStatePath();
        $relative = ltrim(Str::after($path, $builderPath), '.');
        $key = Str::before($relative, '.');

        return $key === '' ? null : $key;
    }

    private static function canEditPageAssets(Article|CaseStudy|null $record): bool
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return false;
        }

        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return true;
        }

        return $record !== null && (int) $record->author_id === (int) $user->getAuthIdentifier();
    }
}
