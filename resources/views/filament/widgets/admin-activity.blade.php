<x-filament-widgets::widget>
    <x-filament::section heading="Aktivitas Admin" description="Perubahan data terbaru">
        @forelse ($activities as $activity)
            <div class="flex gap-3 border-b border-gray-100 py-3 last:border-0 dark:border-white/10">
                <div class="min-w-0 flex-1">
                    <p class="text-sm text-gray-700 dark:text-gray-200">
                        <strong>{{ $activity->actor?->nama ?? 'Admin' }}</strong>
                        {{ match ($activity->action) {
                            'created' => 'menambahkan',
                            'updated' => 'memperbarui',
                            'deleted' => 'menghapus',
                            default => 'mengubah',
                        } }}
                        <strong>{{ $activity->subject_label }}</strong>
                    </p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $activity->created_at?->diffForHumans() }}</p>
                </div>
            </div>
        @empty
            <div class="flex min-h-32 items-center justify-center text-center">
                <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada aktivitas admin tercatat.</p>
            </div>
        @endforelse
    </x-filament::section>
</x-filament-widgets::widget>
