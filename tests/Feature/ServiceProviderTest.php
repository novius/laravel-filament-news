<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\ServiceProvider;
use Novius\LaravelFilamentNews\Facades\News;
use Novius\LaravelFilamentNews\Filament\Resources\Posts\PostResource;
use Novius\LaravelFilamentNews\LaravelFilamentNewsServiceProvider;
use Novius\LaravelFilamentNews\Models\NewsPost;
use Novius\LaravelFilamentNews\Services\NewsService;

it('merges the config of the package', function () {
    expect(config('laravel-filament-news.models.post'))->toBe(NewsPost::class);
});

it('resolves the service behind the facade', function () {
    expect(News::getFacadeRoot())->toBeInstanceOf(NewsService::class)
        ->and(News::getPostResource())->toBe(PostResource::class);
});

it('loads the translations of the package', function () {
    expect(trans('laravel-filament-news::news.navigation_label'))->not->toBe('laravel-filament-news::news.navigation_label');
});

it('publishes the files of the package under its tags', function (string $tag) {
    expect(ServiceProvider::pathsToPublish(LaravelFilamentNewsServiceProvider::class, $tag))->not->toBeEmpty();
})->with([
    'laravel-filament-news',
    'laravel-filament-news-config',
    'laravel-filament-news-lang',
    'laravel-filament-news-migrations',
    'config',
    'lang',
    'migrations',
]);

it('registers its command', function () {
    expect(Artisan::all())->toHaveKey('news-manager:publish-front');
});
