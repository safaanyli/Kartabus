<x-filament-panels::page>
    <div class="space-y-6">
        <form wire:submit="applyFilters" class="kartabus-report-controls grid gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm md:grid-cols-2 xl:grid-cols-5">
            <label class="text-sm font-medium text-slate-700">
                Dari tanggal
                <input type="date" wire:model="dateFrom" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('dateFrom') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="text-sm font-medium text-slate-700">
                Sampai tanggal
                <input type="date" wire:model="dateTo" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('dateTo') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="text-sm font-medium text-slate-700">
                Status pemesanan
                <select wire:model="bookingStatus" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="dikonfirmasi">Dikonfirmasi</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
                @error('bookingStatus') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="text-sm font-medium text-slate-700">
                Rute
                <select wire:model="routeId" class="mt-1 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Rute</option>
                    @foreach ($routes as $route)
                        <option value="{{ $route->id_route }}">{{ $route->nama_rute }}</option>
                    @endforeach
                </select>
                @error('routeId') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:opacity-50" wire:loading.attr="disabled" wire:target="applyFilters">
                    Terapkan
                </button>
                <button type="button" wire:click="resetFilters" class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Reset
                </button>
            </div>
        </form>

        <section class="kartabus-report-summary grid gap-4 sm:grid-cols-2 xl:grid-cols-5" aria-label="Ringkasan laporan">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Total Pemesanan</p>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($summary['total'], 0, ',', '.') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Menunggu</p>
                <p class="mt-2 text-2xl font-bold text-amber-600">{{ number_format($summary['pending'], 0, ',', '.') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Dikonfirmasi</p>
                <p class="mt-2 text-2xl font-bold text-emerald-600">{{ number_format($summary['confirmed'], 0, ',', '.') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Dibatalkan</p>
                <p class="mt-2 text-2xl font-bold text-rose-600">{{ number_format($summary['cancelled'], 0, ',', '.') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">Pembayaran Tercatat</p>
                <p class="mt-2 text-2xl font-bold text-blue-700">Rp {{ number_format((float) $summary['paidAmount'], 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ number_format($summary['paymentCount'], 0, ',', '.') }} pembayaran bertanggal</p>
            </article>
        </section>

        <section class="kartabus-report-table overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div>
                    <h2 class="font-semibold text-slate-900">Rincian Pemesanan</h2>
                    <p class="mt-1 text-sm text-slate-500">Data mengikuti filter tanggal, status, dan rute.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="window.print()" class="inline-flex min-h-10 items-center rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Cetak
                    </button>
                    <button type="button" wire:click="exportCsv" wire:loading.attr="disabled" wire:target="exportCsv" class="kartabus-report-export inline-flex min-h-10 items-center gap-2 rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
                        <span wire:loading.remove wire:target="exportCsv">Unduh CSV</span>
                        <span wire:loading wire:target="exportCsv">Menyiapkan...</span>
                    </button>
                </div>
            </header>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-blue-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">
                        <tr>
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-5 py-3">Pengguna</th>
                            <th class="px-5 py-3">Rute</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Kursi</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($bookings as $booking)
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-5 py-3 font-semibold text-slate-800">{{ $booking->kode_booking }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-slate-600">{{ $booking->user?->name ?? '-' }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $booking->schedule?->route?->nama_rute ?? '-' }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-slate-600">{{ $booking->tanggal_pemesanan?->format('d M Y') }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $booking->booking_details_count }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-slate-600">Rp {{ number_format((float) $booking->total_harga, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-5 py-3">
                                    <span @class([
                                        'rounded-full px-2.5 py-1 text-xs font-semibold',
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
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <p class="font-medium text-slate-700">Tidak ada pemesanan pada periode ini.</p>
                                    <p class="mt-1 text-sm text-slate-500">Ubah filter atau tunggu data pemesanan masuk.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($bookings->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $bookings->links() }}</div>
            @endif
        </section>
    </div>
</x-filament-panels::page>
