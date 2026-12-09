<?php

namespace Novius\LaravelFilamentNews\Filament\Resources\Posts;

use BackedEnum;
use Exception;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;
use Novius\LaravelFilamentActionPreview\Filament\Actions\PreviewAction;
use Novius\LaravelFilamentNews\Facades\News;
use Novius\LaravelFilamentNews\Filament\Resources\Posts\Pages\CreatePost;
use Novius\LaravelFilamentNews\Filament\Resources\Posts\Pages\EditPost;
use Novius\LaravelFilamentNews\Filament\Resources\Posts\Pages\ListPost;
use Novius\LaravelFilamentNews\Filament\Resources\Posts\Pages\ViewPost;
use Novius\LaravelFilamentNews\Models\NewsCategory;
use Novius\LaravelFilamentNews\Models\NewsPost;
use Novius\LaravelFilamentPublishable\Filament\Actions\PublicationBulkAction;
use Novius\LaravelFilamentPublishable\Filament\Forms\Components\ExpiredAt;
use Novius\LaravelFilamentPublishable\Filament\Forms\Components\PublicationStatus;
use Novius\LaravelFilamentPublishable\Filament\Forms\Components\PublishedAt;
use Novius\LaravelFilamentPublishable\Filament\Forms\Components\PublishedFirstAt;
use Novius\LaravelFilamentPublishable\Filament\Tables\Columns\PublicationColumn;
use Novius\LaravelFilamentPublishable\Filament\Tables\Filters\PublicationStatusFilter;
use Novius\LaravelFilamentSlug\Filament\Forms\Components\Slug;
use Novius\LaravelFilamentTranslatable\Filament\Forms\Components\Locale;
use Novius\LaravelFilamentTranslatable\Filament\Tables\Columns\LocaleColumn;
use Novius\LaravelFilamentTranslatable\Filament\Tables\Columns\TranslationsColumn;
use Novius\LaravelFilamentTranslatable\Filament\Tables\Filters\LocaleFilter;
use Novius\LaravelMeta\Traits\FilamentResourceHasMeta;
use UnitEnum;

class PostResource extends Resource
{
    use FilamentResourceHasMeta;

    protected static ?string $model = NewsPost::class;

    protected static ?string $slug = 'posts';

    protected static ?string $recordTitleAttribute = 'title';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $recordRouteKeyName = 'id';

    public static function getModelLabel(): string
    {
        return trans('laravel-filament-news::crud-post.resource_label_singular');
    }

    public static function getPluralModelLabel(): string
    {
        return trans('laravel-filament-news::crud-post.resource_label');
    }

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return News::getNavigationGroup();
    }

    public static function getNavigationLabel(): string
    {
        return trans('laravel-filament-news::news.navigation_label');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make(trans('laravel-filament-news::crud-post.panel_post_informations'))
                            ->schema(static::tabMain()),
                        Tab::make(trans('laravel-filament-news::crud-post.panel_post_content'))
                            ->schema(static::tabContent()),
                        Tab::make(trans('laravel-filament-news::crud-post.panel_seo_fields'))
                            ->schema(static::getFormSEOFields()),
                    ])
                    ->columns()
                    ->persistTabInQueryString(),
            ]);
    }

    /**
     * @return array<int, Component>
     */
    protected static function tabMain(): array
    {
        return [
            $title = TextInput::make('title')
                ->label(trans('laravel-filament-news::crud-post.title'))
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, Set $set) {
                    $set('slug', Str::slug($state));
                }),

            Slug::make('slug')
                ->label(trans('laravel-filament-news::crud-post.slug'))
                ->fromField($title)
                ->required()
                ->string()
                ->regex('/^[a-zA-Z0-9-_]+$/')
                ->unique(
                    News::getPostModel(),
                    'slug',
                    ignoreRecord: true,
                    modifyRuleUsing: function (Unique $rule, Get $get) {
                        return $rule->where('locale', $get('locale'));
                    },
                ),

            Locale::make('locale')
                ->required(),

            Select::make('categories')
                ->label(trans('laravel-filament-news::crud-post.categories'))
                ->multiple()
                ->relationship(
                    'categories',
                    'name',
                    function (Builder|NewsCategory $query, Get $get) {
                        $locale = $get('locale');

                        if ($locale) {
                            $query->where('locale', $locale);
                        }
                    },
                ),

            Select::make('tags')
                ->label(trans('laravel-filament-news::crud-post.tags'))
                ->multiple()
                ->relationship(
                    'tags',
                    'name',
                    function (Builder|NewsCategory $query, Get $get) {
                        $locale = $get('locale');

                        if ($locale) {
                            $query->where('locale', $locale);
                        }
                    },
                ),

            Section::make(trans('laravel-filament-news::crud-post.panel_publication'))
                ->columns()
                ->schema([
                    PublicationStatus::make('publication_status'),
                    PublishedAt::make('published_at'),
                    ExpiredAt::make('expired_at'),
                    PublishedFirstAt::make('published_first_at'),
                ]),

            Hidden::make('locale_parent_id'),
        ];
    }

    /**
     * @return array<int, Component>
     */
    protected static function tabContent(): array
    {
        return [
            Toggle::make('featured')
                ->label(trans('laravel-filament-news::crud-post.featured'))
                ->inline(false),

            Textarea::make('intro')
                ->label(trans('laravel-filament-news::crud-post.intro'))
                ->helperText(trans('laravel-filament-news::crud-post.intro_help')),

            RichEditor::make('content')
                ->columnSpanFull()
                ->label(trans('laravel-filament-news::crud-post.content')),

            FileUpload::make('featured_image')
                ->label(trans('laravel-filament-news::crud-post.featured_image'))
                ->image(),

            FileUpload::make('card_image')
                ->label(trans('laravel-filament-news::crud-post.card_image'))
                ->helperText(trans('laravel-filament-news::crud-post.card_image_help'))
                ->image(),
        ];
    }

    /**
     * @throws Exception
     */
    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('updated_at', 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label(trans('laravel-filament-news::crud-post.id'))
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('title')
                    ->label(trans('laravel-filament-news::crud-post.title'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label(trans('laravel-filament-news::crud-post.slug'))
                    ->searchable()
                    ->sortable(),

                LocaleColumn::make('locale')
                    ->sortable(),
                TranslationsColumn::make('translations'),

                PublicationColumn::make('publication_status')
                    ->sortable(),

                ToggleColumn::make('featured')
                    ->sortable(),

                static::getTableSEOBadgeColumn(),

                TextColumn::make('created_at')
                    ->label(trans('laravel-filament-news::crud-post.created_at'))
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label(trans('laravel-filament-news::crud-post.updated_at'))
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
            ])
            ->filters([
                LocaleFilter::make('locale'),
                PublicationStatusFilter::make('publication_status'),
                TernaryFilter::make('featured')
                    ->label(trans('laravel-filament-news::crud-post.featured')),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                ActionGroup::make([
                    PreviewAction::make(),
                    ViewAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    PublicationBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPost::route('/'),
            'create' => CreatePost::route('/create'),
            'view' => ViewPost::route('/{record:id}'),
            'edit' => EditPost::route('/{record:id}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'slug'];
    }
}
