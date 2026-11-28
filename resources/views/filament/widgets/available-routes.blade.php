<x-filament-widgets::widget>
    <x-filament::section heading="Rute dan Tarif Tersedia" description="Rute aktif dengan jadwal mendatang">
        @if ($routes->isEmpty())
            <p class="py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                Belum ada rute aktif dengan jadwal mendatang.
            </p>
        @else
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($routes as $route)
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm dark:border-white/10 dark:bg-gray-900">
                        <p class="font-semibold text-gray-950 dark:text-white">
                            {{ $route['origin'] }} <span class="text-gray-400">→</span> {{ $route['destination'] }}
                        </p>
                        <p class="mt-2 text-lg font-bold text-primary-600">
                            Mulai dari Rp {{ number_format((float) $route['fare'], 0, ',', '.') }}
                        </p>
                        @if ($route['departureDate'])
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Keberangkatan berikutnya: {{ $route['departureDate']->locale('id')->isoFormat('D MMM YYYY') }}
                                @if ($route['departureTime'])
                                    pukul {{ substr((string) $route['departureTime'], 0, 5) }}
                                @endif
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
