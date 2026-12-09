<?php

use Novius\LaravelFilamentNews\Models\NewsPost;
use Novius\LaravelPublishable\Enums\PublicationStatus;

it('has no linkable config without front route', function () {
    expect((new NewsPost)->linkableConfig())->toBeNull();
});

it('resolves only the published posts out of a preview', function () {
    config([
        'laravel-filament-news.front_routes_name.post' => 'news.post',
        'laravel-filament-news.front_routes_parameters.post' => 'post',
    ]);

    $published = NewsPost::factory()->create(['publication_status' => PublicationStatus::published, 'published_at' => now()->subDay()]);
    NewsPost::factory()->create(['publication_status' => PublicationStatus::draft]);

    $query = NewsPost::query();
    $config = (new NewsPost)->linkableConfig();
    expect($config?->resolveNotPreviewQuery)->not->toBeNull();
    ($config->resolveNotPreviewQuery)($query);

    expect($query->pluck('id')->all())->toBe([$published->getKey()]);
});
