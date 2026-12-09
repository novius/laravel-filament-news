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
    $draft = NewsPost::factory()->create(['publication_status' => PublicationStatus::draft]);

    // Through laravel-linkable, which binds the closures of the config to the model with Closure::call(), on a model
    // which extends the one of the package, as the projects do
    $model = new class extends NewsPost {};

    expect($model->resolveRouteBinding($published->getRouteKey())?->getKey())->toBe($published->getKey())
        ->and($model->resolveRouteBinding($draft->getRouteKey()))->toBeNull();
});
