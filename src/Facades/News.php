<?php

namespace Novius\LaravelFilamentNews\Facades;

use Filament\Resources\Resource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Facade;
use LaravelLang\Locales\Data\LocaleData;
use Novius\LaravelFilamentNews\Models\NewsCategory;
use Novius\LaravelFilamentNews\Models\NewsPost;
use Novius\LaravelFilamentNews\Models\NewsTag;
use Novius\LaravelFilamentNews\Services\NewsService;
use UnitEnum;

/**
 * @method static Collection<string, LocaleData> locales()
 * @method static string|UnitEnum|null getNavigationGroup()
 * @method static class-string<NewsPost> getPostModel()
 * @method static class-string<Resource> getPostResource()
 * @method static class-string<NewsCategory> getCategoryModel()
 * @method static class-string<Resource> getCategoryResource()
 * @method static class-string<NewsTag> getTagModel()
 * @method static class-string<Resource> getTagResource()
 *
 * @see NewsService
 */
class News extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return NewsService::class;
    }
}
