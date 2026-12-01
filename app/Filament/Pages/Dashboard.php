<?php

namespace App\Filament\Pages;

use App\Models\AdminActivity;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\City;
use App\Models\Payment;
use App\Models\Route;
use App\Models\Schedule;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Enums\Width;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Dashboard';

    protected static string|\UnitEnum|null $navigationGroup = 'Menu Utama';

    protected static ?int $navigationSort = -2;

    protected string $view = 'filament.pages.dashboard';

    protected Width|string|null $maxContentWidth = 'full';

    public function getWidgets(): array
    {
        return [];
    }

    protected function getViewData(): array
    {
        $today = now()->toDateString();

        $upcomingSchedules = fn ($query) => $query
            ->where('status_jadwal', 'aktif')
            ->whereDate('tanggal_berangkat', '>=', $today);

        $routes = Route::query()
            ->with([
                'originCity:id_city,nama_kota',
                'destinationCity:id_city,nama_kota',
                'schedules' => fn ($query) => $upcomingSchedules($query)
                    ->orderBy('tanggal_berangkat')
                    ->orderBy('jam_berangkat')
                    ->limit(1),
            ])
            ->withMin(['schedules as starting_fare' => $upcomingSchedules], 'harga')
            ->where('status_rute', 'aktif')
            ->whereHas('originCity', fn ($query) => $query->where('nama_kota', 'Purwokerto'))
            ->whereHas('destinationCity', fn ($query) => $query->whereIn('provinsi', ['Central Java', 'Jawa Tengah']))
            ->whereHas('schedules', $upcomingSchedules)
            ->get()
            ->map(function (Route $route): array {
                $nextSchedule = $route->schedules->first();

                return [
                    'origin' => $route->originCity?->nama_kota ?? '-',
                    'destination' => $route->destinationCity?->nama_kota ?? '-',
                    'fare' => $route->starting_fare,
                    'departureDate' => $nextSchedule?->tanggal_berangkat,
                    'departureTime' => $nextSchedule?->jam_berangkat,
                ];
            });

        $paymentSummary = Payment::query()->whereNotNull('waktu_bayar');

        return [
            'today' => now()->locale('id')->isoFormat('dddd, D MMMM YYYY'),
            'stats' => [
                [
                    'label' => 'Total Bus',
                    'value' => Bus::query()->count(),
                    'detail' => Bus::query()->where('status_bus', 'aktif')->count().' bus aktif',
                    'icon' => 'bus',
                    'tone' => 'blue',
                ],
                [
                    'label' => 'Total Kursi',
                    'value' => BusSeat::query()->count(),
                    'detail' => BusSeat::query()->where('status_aktif', true)->count().' kursi aktif',
                    'icon' => 'seat',
                    'tone' => 'cyan',
                ],
                [
                    'label' => 'Total Kota',
                    'value' => City::query()->count(),
                    'detail' => 'Wilayah layanan Jawa Tengah',
                    'icon' => 'city',
                    'tone' => 'yellow',
                ],
                [
                    'label' => 'Total Rute',
                    'value' => Route::query()->count(),
                    'detail' => Route::query()->where('status_rute', 'aktif')->count().' rute aktif',
                    'icon' => 'route',
                    'tone' => 'green',
                ],
                [
                    'label' => 'Total Jadwal',
                    'value' => Schedule::query()->count(),
                    'detail' => Schedule::query()->where($upcomingSchedules)->count().' terjadwal',
                    'icon' => 'calendar',
                    'tone' => 'red',
                ],
            ],
            'bookingStats' => [
                [
                    'label' => 'Total Pemesanan',
                    'value' => number_format(Booking::query()->count(), 0, ',', '.'),
                    'detail' => 'Seluruh pemesanan tercatat',
                    'icon' => 'calendar',
                    'tone' => 'blue',
                ],
                [
                    'label' => 'Menunggu',
                    'value' => number_format(Booking::query()->where('status_booking', 'menunggu')->count(), 0, ',', '.'),
                    'detail' => 'Menunggu pembayaran atau konfirmasi',
                    'icon' => 'activity',
                    'tone' => 'yellow',
                ],
                [
                    'label' => 'Dikonfirmasi',
                    'value' => number_format(Booking::query()->where('status_booking', 'dikonfirmasi')->count(), 0, ',', '.'),
                    'detail' => 'Pemesanan terkonfirmasi',
                    'icon' => 'check',
                    'tone' => 'green',
                ],
                [
                    'label' => 'Dibatalkan',
                    'value' => number_format(Booking::query()->where('status_booking', 'dibatalkan')->count(), 0, ',', '.'),
                    'detail' => 'Pemesanan dibatalkan',
                    'icon' => 'close',
                    'tone' => 'red',
                ],
                [
                    'label' => 'Pembayaran Tercatat',
                    'value' => 'Rp '.number_format((float) (clone $paymentSummary)->sum('jumlah_bayar'), 0, ',', '.'),
                    'detail' => (clone $paymentSummary)->count().' pembayaran dengan waktu bayar',
                    'icon' => 'money',
                    'tone' => 'cyan',
                ],
            ],
            'recentBookings' => Booking::query()
                ->with([
                    'user:id_user,nama',
                    'schedule.route:id_route,nama_rute',
                    'schedule.bus:id_bus,nama_bus',
                ])
                ->orderByDesc('tanggal_pemesanan')
                ->limit(5)
                ->get(),
            'adminActivities' => AdminActivity::query()
                ->with('actor:id_user,nama')
                ->latest('created_at')
                ->limit(5)
                ->get(),
            'departureSchedules' => Schedule::query()
                ->with([
                    'bus:id_bus,nama_bus',
                    'route:id_route,nama_rute,id_kota_asal,id_kota_tujuan',
                    'route.originCity:id_city,nama_kota',
                    'route.destinationCity:id_city,nama_kota',
                ])
                ->where($upcomingSchedules)
                ->whereHas('route', fn ($query) => $query
                    ->whereHas('originCity', fn ($cityQuery) => $cityQuery->where('nama_kota', 'Purwokerto'))
                    ->whereHas('destinationCity', fn ($cityQuery) => $cityQuery->whereIn('provinsi', ['Central Java', 'Jawa Tengah'])))
                ->orderBy('tanggal_berangkat')
                ->orderBy('jam_berangkat')
                ->limit(5)
                ->get(),
            'routes' => $routes,
        ];
    }
}
