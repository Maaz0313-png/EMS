<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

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
        // Log admin actions
        \Illuminate\Support\Facades\Event::listen('Illuminate\Routing\Events\RouteMatched', function ($event) {
            $user = Auth::user();
            if ($user && $user->role === 'admin' && str_starts_with($event->route->getPrefix() ?? '', '/admin')) {
                ActivityLog::create([
                    'user_id' => $user->id,
                    'action' => request()->method() . ' ' . request()->path(),
                    'ip_address' => request()->ip(),
                ]);
            }
        });
    }
}
