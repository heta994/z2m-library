<?php

namespace App\Providers;

use App\Models\Part;
use App\Models\PartVendor;
use App\Policies\PartPolicy;
use App\Policies\PartVendorPolicy;
use App\Services\StructuredDataService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Part::class => PartPolicy::class,
        PartVendor::class => PartVendorPolicy::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Services\StructuredDataService::class, function ($app) {
            return new \App\Services\StructuredDataService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer([
            'components.app-layout',
            'layouts.app',
            'layouts.guest',
            'parts.index',
            'parts.show',
            'components.faq-schema',
        ], function ($view) {
            $view->with('structuredData', app(StructuredDataService::class));
        });
    }
}
