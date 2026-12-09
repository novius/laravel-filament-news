<?php

namespace Novius\LaravelFilamentNews\Services;

use Filament\Resources\Resource;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use LaravelLang\Locales\Data\LocaleData;
use LaravelLang\Locales\Facades\Locales;
use Novius\LaravelFilamentNews\Filament\Resources\Categories\CategoryResource;
use Novius\LaravelFilamentNews\Filament\Resources\Posts\PostResource;
use Novius\LaravelFilamentNews\Filament\Resources\Tags\TagResource;
use Novius\LaravelFilamentNews\Models\NewsCategory;
use Novius\LaravelFilamentNews\Models\NewsPost;
use Novius\LaravelFilamentNews\Models\NewsTag;
use UnitEnum;

class NewsService
{
    /**
     * @param  array<string, mixed>  $config
     */
    public function __construct(protected array $config = []) {}

    /**
     * @return Collection<string, LocaleData>
     */
    public function locales(): Collection
    {
        $locales = Arr::get($this->config, 'locales', []);

        return Locales::installed()
            ->when(! empty($locales), fn (Collection $collection) => $collection->filter(fn (LocaleData $localeData) => in_array($localeData->code, $locales, true)));
    }

    public function getNavigationGroup(): string|UnitEnum|null
    {
        $group = Arr::get($this->config, 'navigation_group');

        return is_string($group) ? trans($group) : $group;
    }

    /** @return class-string<NewsPost> */
    public function getPostModel(): string
    {
        return Arr::get($this->config, 'models.post', NewsPost::class);
    }

    /**
     * @return class-string<resource>
     *
     * @throws InvalidArgumentException When the configured resource is not a Filament resource
     */
    public function getPostResource(): string
    {
        return $this->resource('post', PostResource::class);
    }

    /** @return class-string<NewsCategory> */
    public function getCategoryModel(): string
    {
        return Arr::get($this->config, 'models.category', NewsCategory::class);
    }

    /**
     * @return class-string<resource>
     *
     * @throws InvalidArgumentException When the configured resource is not a Filament resource
     */
    public function getCategoryResource(): string
    {
        return $this->resource('category', CategoryResource::class);
    }

    /** @return class-string<NewsTag> */
    public function getTagModel(): string
    {
        return Arr::get($this->config, 'models.tag', NewsTag::class);
    }

    /**
     * @return class-string<resource>
     *
     * @throws InvalidArgumentException When the configured resource is not a Filament resource
     */
    public function getTagResource(): string
    {
        return $this->resource('tag', TagResource::class);
    }

    /**
     * @param  class-string<resource>  $default
     * @return class-string<resource>
     *
     * @throws InvalidArgumentException When the configured resource is not a Filament resource
     */
    protected function resource(string $key, string $default): string
    {
        $resource = Arr::get($this->config, 'resources.'.$key, $default);

        if (! is_string($resource) || ! is_subclass_of($resource, Resource::class)) {
            throw new InvalidArgumentException('The '.$key.' resource must be a subclass of '.Resource::class);
        }

        return $resource;
    }
}
