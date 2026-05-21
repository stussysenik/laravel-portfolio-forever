<?php

namespace App\Providers;

use App\Services\ContentService;
use App\Services\MarkdownService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(MarkdownService::class);
        $this->app->singleton(ContentService::class, fn($app) =>
            new ContentService($app->make(MarkdownService::class))
        );
    }

    public function boot(): void
    {
        //
    }
}
