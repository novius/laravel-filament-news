<?php

namespace Novius\LaravelFilamentNews;

use Illuminate\Support\ServiceProvider;
use Novius\LaravelFilamentNews\Console\FrontControllerCommand;
use Novius\LaravelFilamentNews\Services\NewsService;
use Novius\LaravelLinkable\Facades\Linkable;

class LaravelFilamentNewsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(NewsService::class, static function () {
            return new NewsService(config('laravel-filament-news'));
        });

        $this->mergeConfigFrom(__DIR__.'/../config/laravel-filament-news.php', 'laravel-filament-news');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->app->booted(function () {
            Linkable::addModels(array_filter(config('laravel-filament-news.models')));
            Linkable::addRoutes(array_flip(array_filter([
                trans('laravel-filament-news::crud-post.resource_label') => config('laravel-filament-news.front_routes_name.posts'),
                trans('laravel-filament-news::crud-category.resource_label') => config('laravel-filament-news.front_routes_name.categories'),
            ])));
        });

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'laravel-filament-news');

        if (! $this->app->runningInConsole()) {
            return;
        }

        // The generic tags (`config`, `lang`, `migrations`) are kept for the applications that already use them.
        $this->publishes([
            __DIR__.'/../config/laravel-filament-news.php' => config_path('laravel-filament-news.php'),
        ], ['laravel-filament-news', 'laravel-filament-news-config', 'config']);

        $this->publishes([
            __DIR__.'/../lang' => $this->app->langPath('vendor/laravel-filament-news'),
        ], ['laravel-filament-news', 'laravel-filament-news-lang', 'lang']);

        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], ['laravel-filament-news', 'laravel-filament-news-migrations', 'migrations']);

        $this->commands([
            FrontControllerCommand::class,
        ]);
    }
}
