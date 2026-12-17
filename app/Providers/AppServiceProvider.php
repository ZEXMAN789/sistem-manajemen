<?php

namespace App\Providers;

use App\Models\OrganizationSetting;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        Carbon::setLocale('id');
        Paginator::useTailwind();

        View::composer('*', function ($view) {
            if ($view->offsetExists('orgSetting')) {
                return;
            }

            try {
                if (Schema::hasTable('organization_settings')) {
                    $view->with('orgSetting', OrganizationSetting::current());
                }
            } catch (\Throwable) {
                $view->with('orgSetting', new OrganizationSetting([
                    'nama_organisasi' => 'PC PMII Wonosobo',
                    'tagline' => 'Dzikir, Fikir, dan Amal Sholeh',
                    'periode_aktif' => '2025-2026',
                ]));
            }
        });
    }
}
