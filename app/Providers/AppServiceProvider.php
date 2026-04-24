<?php

namespace App\Providers;

use App\Enums\UserRole;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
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
        // MySQL utf8mb4 unique indexes: 255×4 bytes can exceed the 1000-byte prefix limit on some servers.
        Schema::defaultStringLength(191);

        // AdminLTE 3 is built on Bootstrap 4.
        Paginator::useBootstrapFour();

        Gate::define('is-super-admin', fn ($user) => $user?->isSuperAdmin() ?? false);
        Gate::define('is-company-admin', fn ($user) => $user?->isCompanyAdmin() ?? false);
        Gate::define('is-kpi-member', fn ($user) => $user?->canEnterKpi() ?? false);

        /** Company / staff with role `admin`: show “My performance” (dashboard + week entry). */
        Gate::define('is-kpi-sidebar-admin', fn ($user) => $user?->canEnterKpi()
            && $user->role === UserRole::Admin);

        /** Team members with role `user`: show only Week entry in the sidebar (Home = dashboard). */
        Gate::define('is-kpi-sidebar-team', fn ($user) => $user?->canEnterKpi()
            && $user->role === UserRole::User);
    }
}
