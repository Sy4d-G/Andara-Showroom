<?php

namespace App\Providers;

use App\Models\ShowroomSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View as BladeView;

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
        RateLimiter::for('login', function (Request $request): array {
            $loginKey = Str::transliterate(Str::lower((string) $request->input('login', '')).'|'.$request->ip());

            return [
                Limit::perMinute(5)->by($loginKey),
                Limit::perMinute(15)->by($request->ip()),
            ];
        });

        $sharedShowroom = null;

        View::composer([
            'layouts.public',
            'layouts.panel',
            'auth.login',
            'public.*',
            'kasir.transactions.show',
            'owner.transactions.show',
            'owner.reports.index',
        ], function (BladeView $view) use (&$sharedShowroom): void {
            if (! $sharedShowroom instanceof ShowroomSetting) {
                $sharedShowroom = ShowroomSetting::current();
            }

            $view->with('showroom', $sharedShowroom);
        });
    }
}
