<?php

namespace App\Providers;

use App\Models\Berita;
use App\Models\Pesan;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        CarbonImmutable::setLocale('id');

        if (config('app.force_https')) {
            URL::forceScheme('https');
        }

        Vite::useAggressivePrefetching();

        View::share('site', config('site'));

        View::composer('layouts.dashboard', function ($view): void {
            $user = auth()->user();

            $view->with([
                'adminPesanBaru' => $user?->isAdmin() ? Pesan::query()->baru()->count() : 0,
                'kepsekApprovalCount' => $user?->isKepsek() ? Berita::query()->where('status', 'draft')->count() : 0,
            ]);
        });
    }
}
