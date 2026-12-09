<?php

namespace Novius\LaravelFilamentNews\Filament;

use Filament\Contracts\Plugin;
use Filament\Panel;
use InvalidArgumentException;
use Novius\LaravelFilamentNews\Facades\News;

class NewsPlugin implements Plugin
{
    /**
     * @throws InvalidArgumentException When a configured resource is not a Filament resource
     */
    public function __construct()
    {
        // The service checks the configured resources.
        News::getPostResource();
        News::getCategoryResource();
        News::getTagResource();
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function getId(): string
    {
        return 'laravel-filament-news';
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            News::getPostResource(),
            News::getCategoryResource(),
            News::getTagResource(),
        ]);
    }

    public function boot(Panel $panel): void {}
}
