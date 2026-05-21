<?php

namespace App\Providers;

use App\Services\ContentService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {
            if (!app()->bound(ContentService::class)) return;

            $content = app(ContentService::class);
            $view->with('profile', $content->profile());
        });
    }
}
