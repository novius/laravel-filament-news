<?php

namespace Novius\LaravelFilamentNews\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Novius\LaravelFilamentNews\LaravelFilamentNewsServiceProvider;
use Novius\LaravelFilamentNews\Tests\Support\AdminPanelProvider;
use Orchestra\Testbench\Concerns\WithWorkbench;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;
    use WithWorkbench;

    /**
     * Discover the providers of the dependencies (Filament, Livewire, Linkable, Meta...), like a real application.
     */
    public function ignorePackageDiscoveriesFrom(): array
    {
        return [];
    }

    protected function getPackageProviders($app): array
    {
        return [
            LaravelFilamentNewsServiceProvider::class,
            AdminPanelProvider::class,
        ];
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadLaravelMigrations();
    }
}
