<?php

namespace App\Filament\Pages;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Route as BusRoute;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class Reports extends Page
{
    use WithPagination;

    protected static ?string $navigationLabel = 'Laporan';

    protected static string|\UnitEnum|null $navigationGroup = 'Menu Utama';

    protected static ?int $navigationSort = 8;

    protected static ?string $title = 'Laporan';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected string $view = 'filament.pages.reports';

    public ?string $dateFrom = null;

    public ?string $dateTo = null;

    public ?string $bookingStatus = null;

    public ?string $routeId = null;

    public function mount(): void
    {
        $this->dateFrom = now()->startOfMonth()->toDateString();
        $this->dateTo = now()->toDateString();
    }

    public function applyFilters(): void
    {
        $this->validate([
            'dateFrom' => ['nullable', 'date'],
            'dateTo' => ['nullable', 'date', 'after_or_equal:dateFrom'],
            'bookingStatus' => ['nullable', Rule::in(['menunggu', 'dikonfirmasi', 'dibatalkan'])],
            'routeId' => ['nullable', 'integer', Rule::exists('routes', 'id_route')],
        ]);

        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->dateFrom = null;
        $this->dateTo = null;
        $this->bookingStatus = null;
        $this->routeId = null;
        $this->resetPage();
    }

    public function exportCsv(): StreamedResponse
    {
        $this->validate([
            'dateFrom' => ['nullable', 'date'],
            'dateTo' => ['nullable', 'date', 'after_or_equal:dateFrom'],
            'bookingStatus' => ['nullable', Rule::in(['menunggu', 'dikonfirmasi', 'dibatalkan'])],
            'routeId' => ['nullable', 'integer', Rule::exists('routes', 'id_route')],
        ]);

        $query = $this->filteredBookings()
            ->with([
                'schedule.route:id_route,nama_rute',
                'schedule.bus:id_bus,nama_bus',
            ])
            ->orderBy('id_booking');

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'wb');

            if ($handle === false) {
                throw new \RuntimeException('Tidak dapat membuka aliran unduhan laporan.');
            }

            fputcsv($handle, ['Kode Pemesanan', 'Tanggal Pemesanan', 'Rute', 'Bus', 'Keberangkatan', 'Total', 'Status'], ',', '"', '');

            $query->chunkById(200, function ($bookings) use ($handle): void {
                foreach ($bookings as $booking) {
                    $cells = [
                        $booking->kode_booking,
                        $booking->tanggal_pemesanan?->format('Y-m-d H:i:s'),
                        $booking->schedule?->route?->nama_rute,
                        $booking->schedule?->bus?->nama_bus,
                        $booking->schedule?->tanggal_berangkat?->format('Y-m-d'),
                        $booking->total_harga,
                        $booking->status_booking,
                    ];

                    fputcsv($handle, array_map($this->safeCsvCell(...), $cells), ',', '"', '');
                }
            }, 'id_booking');

            fclose($handle);
        }, 'laporan-pemesanan-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function getViewData(): array
    {
        $query = $this->filteredBookings();
        $paymentQuery = Payment::query()
            ->whereNotNull('waktu_bayar')
            ->whereHas('booking', fn (Builder $bookingQuery) => $this->applyBookingFilters($bookingQuery));

        return [
            'bookings' => (clone $query)
                ->with([
                    'user:id_user,nama',
                    'schedule.bus:id_bus,nama_bus',
                    'schedule.route:id_route,nama_rute',
                ])
                ->withCount('bookingDetails')
                ->orderByDesc('tanggal_pemesanan')
                ->paginate(8),
            'routes' => BusRoute::query()->orderBy('nama_rute')->get(['id_route', 'nama_rute']),
            'summary' => [
                'total' => (clone $query)->count(),
                'pending' => (clone $query)->where('status_booking', 'menunggu')->count(),
                'confirmed' => (clone $query)->where('status_booking', 'dikonfirmasi')->count(),
                'cancelled' => (clone $query)->where('status_booking', 'dibatalkan')->count(),
                'paymentCount' => (clone $paymentQuery)->count(),
                'paidAmount' => (clone $paymentQuery)->sum('jumlah_bayar'),
            ],
        ];
    }

    private function filteredBookings(): Builder
    {
        return $this->applyBookingFilters(Booking::query());
    }

    private function applyBookingFilters(Builder $query): Builder
    {
        return $query
            ->when($this->dateFrom, fn (Builder $builder, string $date) => $builder->whereDate('tanggal_pemesanan', '>=', $date))
            ->when($this->dateTo, fn (Builder $builder, string $date) => $builder->whereDate('tanggal_pemesanan', '<=', $date))
            ->when($this->bookingStatus, fn (Builder $builder, string $status) => $builder->where('status_booking', $status))
            ->when($this->routeId, fn (Builder $builder, string $id) => $builder->whereHas('schedule', fn (Builder $scheduleQuery) => $scheduleQuery->where('id_route', $id)));
    }

    private function safeCsvCell(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^\s*[=+\-@]/u', $value) === 1 ? "'".$value : $value;
    }
}
