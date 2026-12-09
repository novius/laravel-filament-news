<?php

use Novius\LaravelFilamentNews\Facades\News;
use Novius\LaravelFilamentNews\Services\NewsService;

it('puts the resources in no navigation group by default', function () {
    expect(News::getNavigationGroup())->toBeNull();
});

it('passes the configured navigation group to Filament as is', function () {
    // A translation file named like the key: trans('news') would return its lines as an array.
    app('translator')->addLines(['news.title' => 'News'], app()->getLocale());

    expect((new NewsService(['navigation_group' => 'news']))->getNavigationGroup())->toBe('news');
});
