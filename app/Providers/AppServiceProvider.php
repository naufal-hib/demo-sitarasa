<?php

namespace App\Providers;

use App\Models\ActivityType;
use App\Policies\ActivityTypePolicy;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\PengajuanUpdate;


class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   */
  public function register(): void
  {
    Schema::defaultStringLength(191);
  }

  /**
   * Bootstrap any application services.
   */
  public function boot(): void
  {
    // Share pending count untuk superadmin - REALTIME tanpa cache
    View::composer(['components.sidebar', 'components.navbar'], function ($view) {
      if (Auth::check() && Auth::user()->roles->pluck('name')->contains('superadmin')) {
        // Langsung query tanpa cache untuk realtime update
        $pendingCount = PengajuanUpdate::where('status_pengajuan', 'pending')->count();
        $view->with('pendingPengajuanCount', $pendingCount);
      }
    });
  }

  protected $policies = [
    ActivityType::class => ActivityTypePolicy::class,
  ];
}
