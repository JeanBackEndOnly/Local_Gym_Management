<?php

namespace App\Providers;

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Re-check these on every Livewire action, not only on page load.
        Livewire::addPersistentMiddleware([
            EnsureUserIsActive::class,
            EnsureUserHasRole::class,
        ]);
    }
}