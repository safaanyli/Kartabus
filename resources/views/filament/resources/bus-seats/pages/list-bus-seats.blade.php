<x-filament-panels::page>
    <div class="grid min-w-0 grid-cols-1 items-start gap-6 xl:grid-cols-12">
        <section class="min-w-0 xl:col-span-8" aria-labelledby="seat-table-heading">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
                <header class="border-b border-gray-100 px-5 py-4 dark:border-white/10">
                    <h2 id="seat-table-heading" class="font-semibold text-gray-950 dark:text-white">Tabel Data Kursi</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Status operasional dan ketersediaan kursi ditampilkan terpisah.
                    </p>
                </header>
                <div class="overflow-x-auto">
                    {{ $this->table }}
                </div>
            </div>
        </section>

        <aside class="min-w-0 xl:col-span-4" aria-labelledby="seat-plan-heading">
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
                <header class="border-b border-gray-100 px-5 py-4 dark:border-white/10">
                    <h2 id="seat-plan-heading" class="font-semibold text-gray-950 dark:text-white">Denah Kursi</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih bus dan jadwal untuk melihat ketersediaan.</p>
                </header>

                <div class="space-y-4 p-5">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Bus
                        <select
                            wire:model.live="selectedBusId"
                            class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-gray-950 dark:text-white"
                        >
                            @forelse ($buses as $bus)
                                <option value="{{ $bus->id_bus }}">{{ $bus->nama_bus }}</option>
                            @empty
                                <option value="">Belum ada data bus</option>
                            @endforelse
                        </select>
                    </label>

                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Jadwal Keberangkatan
                        <select
                            wire:model.live="selectedScheduleId"
                            class="mt-1.5 block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-white/10 dark:bg-gray-950 dark:text-white"
                            @disabled($schedules->isEmpty())
                        >
                            @forelse ($schedules as $schedule)
                                <option value="{{ $schedule->id_schedule }}">
                                    {{ $schedule->tanggal_berangkat->locale('id')->isoFormat('D MMM YYYY') }}
                                    · {{ substr((string) $schedule->jam_berangkat, 0, 5) }}
                                    · {{ $schedule->route?->nama_rute ?? 'Rute tidak tersedia' }}
                                </option>
                            @empty
                                <option value="">Belum ada jadwal untuk bus ini</option>
                            @endforelse
                        </select>
                    </label>

                    @if ($selectedBus)
                        <div class="rounded-lg bg-blue-50 p-3 text-sm text-blue-900 dark:bg-blue-500/10 dark:text-blue-200">
                            <p class="font-semibold">{{ $selectedBus->nama_bus }}</p>
                            @if ($selectedSchedule)
                                <p class="mt-1">
                                    {{ $selectedSchedule->route?->nama_rute ?? 'Rute tidak tersedia' }}
                                    · {{ $selectedSchedule->tanggal_berangkat->locale('id')->isoFormat('D MMM YYYY') }}
                                    · {{ substr((string) $selectedSchedule->jam_berangkat, 0, 5) }}
                                </p>
                            @else
                                <p class="mt-1">Belum ada jadwal keberangkatan untuk bus ini.</p>
                            @endif
                        </div>
                    @endif

                    @if ($selectedBus && $selectedSchedule && $seatRows->isNotEmpty())
                        <div class="mx-auto max-w-sm rounded-[2rem] border-2 border-gray-200 bg-gray-50 p-4 dark:border-white/15 dark:bg-gray-950">
                            <div class="mb-4 flex items-center justify-between rounded-xl bg-white px-4 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500 shadow-sm dark:bg-gray-900 dark:text-gray-400">
                                <span aria-hidden="true">◉</span>
                                <span>Area Sopir · Depan Bus</span>
                            </div>

                            <div class="space-y-3">
                                @foreach ($seatRows as $rowNumber => $rowSeats)
                                    <div class="flex items-center justify-center gap-2" aria-label="Baris kursi {{ $rowNumber === 'Lainnya' ? '' : $rowNumber }}">
                                        @foreach ($rowSeats as $seat)
                                            @if ($seat === null)
                                                <span class="mx-1 w-3 shrink-0" aria-hidden="true"></span>
                                                @continue
                                            @endif

                                            @php
                                                $isBooked = in_array($seat->id_seat, $bookedSeatIds, true);
                                                $seatClass = ! $seat->status_aktif
                                                    ? 'border-gray-300 bg-gray-200 text-gray-500 opacity-60 dark:border-white/10 dark:bg-gray-800 dark:text-gray-500'
                                                    : ($isBooked
                                                        ? 'border-red-200 bg-red-100 text-red-700 dark:border-red-500/30 dark:bg-red-500/15 dark:text-red-300'
                                                        : 'border-blue-200 bg-blue-100 text-blue-700 dark:border-blue-500/30 dark:bg-blue-500/15 dark:text-blue-300');
                                            @endphp

                                            <span
                                                @class([
                                                    'grid h-10 w-10 shrink-0 place-items-center rounded-lg border text-[11px] font-bold shadow-sm',
                                                    $seatClass,
                                                ])
                                                title="{{ $seat->nomor_kursi }} · {{ ! $seat->status_aktif ? 'Tidak Aktif' : ($isBooked ? 'Sudah Dipesan' : 'Tersedia') }}"
                                                aria-label="Kursi {{ $seat->nomor_kursi }}: {{ ! $seat->status_aktif ? 'Tidak Aktif' : ($isBooked ? 'Sudah Dipesan' : 'Tersedia') }}"
                                            >
                                                {{ $seat->nomor_kursi }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @elseif ($selectedBus && ! $selectedSchedule)
                        <div class="rounded-lg border border-dashed border-gray-300 px-4 py-8 text-center text-sm text-gray-500 dark:border-white/15 dark:text-gray-400">
                            Belum ada jadwal keberangkatan untuk bus ini.
                        </div>
                    @elseif ($selectedBus && $seatRows->isEmpty())
                        <div class="rounded-lg border border-dashed border-gray-300 px-4 py-8 text-center text-sm text-gray-500 dark:border-white/15 dark:text-gray-400">
                            Belum ada kursi yang tercatat untuk bus ini.
                        </div>
                    @else
                        <div class="rounded-lg border border-dashed border-gray-300 px-4 py-8 text-center text-sm text-gray-500 dark:border-white/15 dark:text-gray-400">
                            Tambahkan bus terlebih dahulu untuk menampilkan denah kursi.
                        </div>
                    @endif

                    <div class="flex flex-wrap gap-x-4 gap-y-2 border-t border-gray-100 pt-4 text-xs text-gray-600 dark:border-white/10 dark:text-gray-400" aria-label="Legenda status kursi">
                        <span class="inline-flex items-center gap-2">
                            <span class="h-3 w-3 rounded-sm bg-blue-500"></span>
                            Tersedia
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="h-3 w-3 rounded-sm bg-red-500"></span>
                            Sudah Dipesan
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <span class="h-3 w-3 rounded-sm bg-gray-400"></span>
                            Tidak Aktif
                        </span>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</x-filament-panels::page>
