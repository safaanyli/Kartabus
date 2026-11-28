<?php

namespace App\Providers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\City;
use App\Models\Payment;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use App\Observers\AdminActivityObserver;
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
        foreach ([
            User::class,
            Booking::class,
            BookingDetail::class,
            Payment::class,
            Bus::class,
            BusSeat::class,
            City::class,
            Route::class,
            Schedule::class,
        ] as $model) {
            $model::observe(AdminActivityObserver::class);
        }
    }
}
