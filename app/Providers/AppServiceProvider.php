<?php

namespace app\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        Paginator::useBootstrapFive();

        Gate::define('isTecnicoCA', function (User $user) {
            return $user->hasRuolo(2);
        });

        Gate::define('isStaff', function (User $user) {
            return $user->hasRuolo(3);
        });

        Gate::define('isAdmin', function (User $user) {
            return $user->hasRuolo(4);
        });

        Gate::define('accessCentriAssistenza', function (?User $user) {
            return !$user || $user->hasRuolo(2) || $user->hasRuolo(4);
        });

        Gate::define('accessMalfunzionamentoSearch', function (User $user) {
            return $user->hasRuolo(2) || $user->hasRuolo(3);
        });

        Gate::define('accessHome', function (?User $user) {
            return !$user || $user->hasRuolo(2);
        });
    }
}
