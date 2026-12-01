<?php

namespace App\Providers;

use App\Models\Pemesanan;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('view', fn (User $user, Pemesanan $pemesanan): bool => $user->isAdmin() || $pemesanan->user_id === $user->id);
    }
}
