<?php

use Novius\LaravelFilamentNews\Facades\News;
use Workbench\App\Models\User;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('serves the pages of the resources', function (string $resource, string $page) {
    $this->get($resource::getUrl($page))->assertOk();
})->with([
    'posts' => fn () => News::getPostResource(),
    'categories' => fn () => News::getCategoryResource(),
    'tags' => fn () => News::getTagResource(),
])->with(['index', 'create']);

it('redirects a guest to the login of the panel', function () {
    auth()->logout();

    $this->get(News::getPostResource()::getUrl('index'))->assertRedirect('/admin/login');
});
