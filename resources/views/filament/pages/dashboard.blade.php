<x-filament-panels::page class="kartabus-dashboard-page">
    <div class="kartabus-dashboard">
        <section class="kartabus-welcome">
            <div class="kartabus-welcome__content">
                <p class="kartabus-welcome__date">{{ $today }}</p>
                <h1>Selamat datang, Admin</h1>
                <p>Pantau armada, rute dan jadwal keberangkatan PO dalam satu tempat.</p>
            </div>
            <div class="kartabus-welcome__art" aria-hidden="true">
                <span class="kartabus-welcome__orb kartabus-welcome__orb--one"></span>
                <span class="kartabus-welcome__orb kartabus-welcome__orb--two"></span>
                <span class="kartabus-welcome__bus">
                    <svg viewBox="0 0 64 64" fill="none">
                        <path d="M13 44V19a8 8 0 0 1 8-8h22a8 8 0 0 1 8 8v25" stroke="currentColor" stroke-width="3"/>
                        <path d="M14 25h36M20 17h8v7h-8zm16 0h8v7h-8zM10 44h44v4a5 5 0 0 1-5 5h-3m-28 0h-3a5 5 0 0 1-5-5v-4Z" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/>
                        <circle cx="21" cy="43" r="3" fill="currentColor"/><circle cx="43" cy="43" r="3" fill="currentColor"/>
                    </svg>
                </span>
            </div>
        </section>

        <section class="kartabus-stat-grid" aria-label="Ringkasan operasional">
            @foreach ($stats as $stat)
                <article class="kartabus-stat-card">
                    <div class="kartabus-stat-card__top">
                        <span class="kartabus-stat-card__icon kartabus-stat-card__icon--{{ $stat['tone'] }}">
                            @include('filament.partials.dashboard-icon', ['name' => $stat['icon']])
                        </span>
                    </div>
                    <p class="kartabus-stat-card__label">{{ $stat['label'] }}</p>
                    <p class="kartabus-stat-card__value">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                    <p class="kartabus-stat-card__detail">{{ $stat['detail'] }}</p>
                </article>
            @endforeach
        </section>

        <section class="kartabus-stat-grid" aria-label="Ringkasan pemesanan dan pembayaran">
            @foreach ($bookingStats as $stat)
                <article class="kartabus-stat-card">
                    <div class="kartabus-stat-card__top">
                        <span class="kartabus-stat-card__icon kartabus-stat-card__icon--{{ $stat['tone'] }}">
                            @include('filament.partials.dashboard-icon', ['name' => $stat['icon']])
                        </span>
                    </div>
                    <p class="kartabus-stat-card__label">{{ $stat['label'] }}</p>
                    <p class="kartabus-stat-card__value">{{ $stat['value'] }}</p>
                    <p class="kartabus-stat-card__detail">{{ $stat['detail'] }}</p>
                </article>
            @endforeach
        </section>

        <section class="kartabus-chart-grid" aria-label="Grafik jadwal">
            <div class="kartabus-chart-card">
                @livewire(\App\Filament\Widgets\DepartureSchedulesChartWidget::class)
            </div>
            <div class="kartabus-chart-card">
                @livewire(\App\Filament\Widgets\SchedulesByRouteChartWidget::class)
            </div>
        </section>

        <section class="kartabus-bottom-grid">
            <article class="kartabus-panel kartabus-panel--departures">
                <header class="kartabus-panel__header">
                    <div>
                        <h2>Jadwal Keberangkatan Terbaru</h2>
                        <p>Keberangkatan mendatang</p>
                    </div>
                    <a href="{{ \App\Filament\Resources\Schedules\ScheduleResource::getUrl('index') }}" class="kartabus-panel__link">
                        Lihat semua <span aria-hidden="true">→</span>
                    </a>
                </header>

                @if ($departureSchedules->isEmpty())
                    <div class="kartabus-empty">
                        <span class="kartabus-empty__icon">@include('filament.partials.dashboard-icon', ['name' => 'calendar'])</span>
                        <p>Belum ada jadwal keberangkatan mendatang.</p>
                    </div>
                @else
                    <div class="kartabus-table-wrap">
                        <table class="kartabus-table">
                            <thead>
                                <tr>
                                    <th>Bus</th>
                                    <th>Rute</th>
                                    <th>Berangkat</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($departureSchedules as $schedule)
                                    <tr>
                                        <td>
                                            <span class="kartabus-table__bus">{{ $schedule->bus?->nama_bus ?? '-' }}</span>
                                        </td>
                                        <td>
                                            {{ $schedule->route?->originCity?->nama_kota ?? '-' }}
                                            <span class="kartabus-table__arrow">→</span>
                                            {{ $schedule->route?->destinationCity?->nama_kota ?? '-' }}
                                        </td>
                                        <td>
                                            <span>{{ $schedule->tanggal_berangkat->locale('id')->isoFormat('D MMM YYYY') }}</span>
                                            <small>{{ substr((string) $schedule->jam_berangkat, 0, 5) }}</small>
                                        </td>
                                        <td><span class="kartabus-status">{{ $schedule->status_jadwal === 'aktif' ? 'Terjadwal' : 'Berangkat' }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </article>

            <article class="kartabus-panel kartabus-panel--activity">
                <header class="kartabus-panel__header">
                    <div>
                        <h2>Aktivitas Admin</h2>
                        <p>Perubahan data terbaru</p>
                    </div>
                    <span class="kartabus-panel__activity-icon">@include('filament.partials.dashboard-icon', ['name' => 'activity'])</span>
                </header>
                @if ($adminActivities->isEmpty())
                    <div class="kartabus-empty kartabus-empty--activity">
                        <span class="kartabus-empty__icon">@include('filament.partials.dashboard-icon', ['name' => 'activity'])</span>
                        <p>Belum ada aktivitas admin tercatat.</p>
                        <small>Perubahan penting yang dilakukan admin akan muncul di sini.</small>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($adminActivities as $activity)
                            <div class="flex gap-3 border-b border-slate-100 pb-3 last:border-0 last:pb-0">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                                    @include('filament.partials.dashboard-icon', ['name' => 'activity'])
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs leading-5 text-slate-600">
                                        <strong class="font-semibold text-slate-800">{{ $activity->actor?->name ?? 'Admin' }}</strong>
                                        {{ match ($activity->action) {
                                            'created' => 'menambahkan',
                                            'updated' => 'memperbarui',
                                            'deleted' => 'menghapus',
                                            default => 'mengubah',
                                        } }}
                                        <strong class="font-semibold text-slate-800">{{ $activity->subject_label }}</strong>
                                    </p>
                                    <small class="mt-1 block text-[10px] text-slate-400">{{ $activity->created_at?->diffForHumans() }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </article>
        </section>

        <section class="kartabus-panel">
            <header class="kartabus-panel__header">
                <div>
                    <h2>Pemesanan Terbaru</h2>
                    <p>Transaksi dan status terbaru dari database</p>
                </div>
                <a href="{{ \App\Filament\Resources\Bookings\BookingResource::getUrl('index') }}" class="kartabus-panel__link">
                    Lihat semua <span aria-hidden="true">→</span>
                </a>
            </header>

            @if ($recentBookings->isEmpty())
                <div class="kartabus-empty">
                    <span class="kartabus-empty__icon">@include('filament.partials.dashboard-icon', ['name' => 'calendar'])</span>
                    <p>Belum ada data pemesanan.</p>
                    <small>Pemesanan yang masuk akan dirangkum di sini.</small>
                </div>
            @else
                <div class="kartabus-table-wrap">
                    <table class="kartabus-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pengguna</th>
                                <th>Rute</th>
                                <th>Tanggal Pemesanan</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentBookings as $booking)
                                <tr>
                                    <td><span class="kartabus-table__bus">{{ $booking->kode_booking }}</span></td>
                                    <td>{{ $booking->user?->name ?? '-' }}</td>
                                    <td>{{ $booking->schedule?->route?->nama_rute ?? '-' }}</td>
                                    <td>{{ $booking->tanggal_pemesanan?->locale('id')->isoFormat('D MMM YYYY') }}</td>
                                    <td>Rp {{ number_format((float) $booking->total_harga, 0, ',', '.') }}</td>
                                    <td>
                                        <span @class([
                                            'rounded-full px-2.5 py-1 text-[10px] font-semibold',
                                            'bg-amber-50 text-amber-700' => $booking->status_booking === 'menunggu',
                                            'bg-emerald-50 text-emerald-700' => $booking->status_booking === 'dikonfirmasi',
                                            'bg-rose-50 text-rose-700' => $booking->status_booking === 'dibatalkan',
                                        ])>
                                            {{ match ($booking->status_booking) {
                                                'menunggu' => 'Menunggu',
                                                'dikonfirmasi' => 'Dikonfirmasi',
                                                'dibatalkan' => 'Dibatalkan',
                                                default => $booking->status_booking,
                                            } }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="kartabus-panel kartabus-routes">
            <header class="kartabus-panel__header">
                <div>
                    <h2>Rute dan Tarif Tersedia</h2>
                    <p>Rute aktif beserta tarif dari jadwal mendatang</p>
                </div>
                <a href="{{ \App\Filament\Resources\Routes\RouteResource::getUrl('index') }}" class="kartabus-panel__link">
                    Lihat semua <span aria-hidden="true">→</span>
                </a>
            </header>

            @if ($routes->isEmpty())
                <div class="kartabus-empty kartabus-empty--routes">
                    <span class="kartabus-empty__icon">@include('filament.partials.dashboard-icon', ['name' => 'route'])</span>
                    <p>Belum ada rute aktif dengan jadwal mendatang.</p>
                    <small>Rute dan tarif akan tampil setelah jadwal aktif tersedia.</small>
                </div>
            @else
                <div class="kartabus-route-grid">
                    @foreach ($routes as $route)
                        <article class="kartabus-route-card">
                            <span class="kartabus-route-card__icon">@include('filament.partials.dashboard-icon', ['name' => 'route'])</span>
                            <p class="kartabus-route-card__cities">
                                {{ $route['origin'] }} <span aria-hidden="true">→</span> {{ $route['destination'] }}
                            </p>
                            <p class="kartabus-route-card__fare">
                                Mulai dari Rp {{ number_format((float) $route['fare'], 0, ',', '.') }}
                            </p>
                            @if ($route['departureDate'])
                                <p class="kartabus-route-card__next">
                                    Keberangkatan berikutnya:
                                    {{ $route['departureDate']->locale('id')->isoFormat('D MMM YYYY') }}
                                    @if ($route['departureTime'])
                                        · {{ substr((string) $route['departureTime'], 0, 5) }}
                                    @endif
                                </p>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-filament-panels::page>
