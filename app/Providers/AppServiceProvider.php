<?php

namespace App\Providers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\PendaftaranPmr;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));
        Paginator::defaultView('components.pagination');

        // Badge notifikasi pada sidebar petugas
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            if ($user && $user->isStaff()) {
                $view->with('navBadge', [
                    'kunjungan' => Kunjungan::where('status', 'Menunggu Validasi')->count(),
                    'pmr' => PendaftaranPmr::where('status', 'Menunggu')->count(),
                    'obat' => Obat::menipis()->count(),
                ]);
            }
        });
    }
}
