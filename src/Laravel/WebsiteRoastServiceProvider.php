<?php

declare(strict_types=1);

namespace URLCV\WebsiteRoast\Laravel;

use Illuminate\Support\ServiceProvider;

class WebsiteRoastServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'website-roast');
    }
}
