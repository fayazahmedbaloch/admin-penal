<?php

namespace App\Providers;

use App\Models\Design;
use App\Models\DesignCategory;
use App\Models\Order;
use App\Models\User;
use App\Policies\DesignCategoryPolicy;
use App\Policies\DesignPolicy;
use App\Policies\OrderPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Order::class => OrderPolicy::class,
        Design::class => DesignPolicy::class,
        DesignCategory::class => DesignCategoryPolicy::class,
        User::class => UserPolicy::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
