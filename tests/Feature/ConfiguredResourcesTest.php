<?php

use Novius\LaravelFilamentNews\Facades\News;
use Novius\LaravelFilamentNews\Filament\Resources\Categories\CategoryResource;
use Novius\LaravelFilamentNews\Models\NewsPost;
use Novius\LaravelFilamentNews\Services\NewsService;

it('returns the configured resources', function () {
    expect(News::getCategoryResource())->toBe(CategoryResource::class);
});

it('rejects a configured resource that is not a Filament resource, naming it', function (string $key, string $method) {
    $service = new NewsService(['resources' => [$key => NewsPost::class]]);

    expect(fn () => $service->{$method}())->toThrow(InvalidArgumentException::class, 'The '.$key.' resource must be');
})->with([
    ['post', 'getPostResource'],
    ['category', 'getCategoryResource'],
    ['tag', 'getTagResource'],
]);
