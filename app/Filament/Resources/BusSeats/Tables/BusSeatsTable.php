<?php

namespace App\Filament\Resources\BusSeats\Tables;

use App\Filament\Resources\Actions\ProtectedDeleteAction;
use App\Filament\Resources\BusSeats\Pages\ListBusSeats;
use App\Models\Bus;
use App\Models\BusSeat;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Size;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BusSeatsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_seat')
                    ->label('No')
                    ->rowIndex(),
                TextColumn::make('bus.nama_bus')
                    ->label('Nama Bus')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nomor_kursi')
                    ->label('Nomor Kursi')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('tipe_kursi')
                    ->label('Tipe Kursi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status_aktif')
                    ->label('Status Operasional')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Aktif' : 'Tidak Aktif')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('is_booked_for_selected_schedule')
                    ->label('Ketersediaan Jadwal')
                    ->state(fn (BusSeat $record, ListBusSeats $livewire): string => match (true) {
                        $record->id_bus !== $livewire->selectedBusId => '—',
                        ! $record->status_aktif => 'Tidak Aktif',
                        (bool) $record->is_booked_for_selected_schedule => 'Sudah Dipesan',
                        default => 'Tersedia',
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Tersedia' => 'primary',
                        'Sudah Dipesan' => 'danger',
                        'Tidak Aktif' => 'gray',
                        default => 'gray',
                    })
                    ->visible(fn (ListBusSeats $livewire): bool => filled($livewire->selectedScheduleId)),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->iconButton()
                    ->tooltip('Lihat detail')
                    ->modal()
                    ->modalHeading('Detail Kursi')
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->iconButton()
                    ->tooltip('Edit kursi')
                    ->modal()
                    ->modalHeading('Edit Kursi')
                    ->modalSubmitActionLabel('Simpan')
                    ->modalCancelActionLabel('Batal')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                ProtectedDeleteAction::make(
                    fn (BusSeat $record): bool => $record->bookingDetails()->exists(),
                    'Kursi yang memiliki riwayat pemesanan tidak dapat dihapus.',
                )
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->iconButton()
                    ->tooltip(fn (BusSeat $record): ?string => $record->bookingDetails()->exists()
                        ? 'Kursi yang memiliki riwayat pemesanan tidak dapat dihapus.'
                        : 'Hapus kursi')
                    ->modalHeading('Hapus Kursi')
                    ->modalSubmitActionLabel('Hapus Kursi')
                    ->modalCancelActionLabel('Batal')
                    ->modalWidth('lg')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
            ])
            ->filters([
                SelectFilter::make('id_bus')
                    ->label('Bus')
                    ->placeholder('Semua Bus')
                    ->options(fn (): array => Bus::query()->orderBy('nama_bus')->pluck('nama_bus', 'id_bus')->all())
                    ->searchable()
                    ->native(false),
                SelectFilter::make('tipe_kursi')
                    ->label('Tipe Kursi')
                    ->placeholder('Semua Tipe')
                    ->options([
                        'Ekonomi' => 'Ekonomi',
                        'Bisnis' => 'Bisnis',
                        'Executive' => 'Executive',
                    ])
                    ->native(false),
                SelectFilter::make('status_aktif')
                    ->label('Status')
                    ->placeholder('Semua Status')
                    ->options([
                        '1' => 'Aktif',
                        '0' => 'Tidak Aktif',
                    ])
                    ->native(false),
            ], FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->deferFilters(false)
            ->filtersResetAction(fn (Action $action): Action => $action
                ->label('Reset')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->button()
                ->disabled(fn ($livewire): bool => ! $livewire->hasActiveTableFiltersOrSearch())
                ->action('resetTableFiltersAndSearch')
                ->size(Size::Small))
            ->filtersResetActionPosition(FiltersResetActionPosition::Header)
            ->searchPlaceholder('Cari nomor kursi atau nama bus...')
            ->emptyStateHeading('Belum ada data kursi')
            ->emptyStateDescription('Tambahkan kursi untuk mulai mengelola armada.')
            ->defaultSort('nomor_kursi')
            ->paginated(fn (): bool => BusSeat::query()->count() > 8)
            ->defaultPaginationPageOption(8)
            ->paginationPageOptions([8, 16, 25, 50]);
    }
}
