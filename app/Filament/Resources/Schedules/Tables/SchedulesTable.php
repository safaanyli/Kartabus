<?php

namespace App\Filament\Resources\Schedules\Tables;

use App\Filament\Resources\Actions\ProtectedDeleteAction;
use App\Models\Bus;
use App\Models\Route as BusRoute;
use App\Models\Schedule;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Size;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_schedule')
                    ->label('No')
                    ->rowIndex(),
                TextColumn::make('bus.nama_bus')
                    ->label('Nama Bus')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('route.nama_rute')
                    ->label('Nama Rute')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tanggal_berangkat')
                    ->label('Tanggal Keberangkatan')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('jam_berangkat')
                    ->label('Jam Keberangkatan')
                    ->time('H:i')
                    ->sortable(),
                TextColumn::make('estimasi_tiba')
                    ->label('Estimasi Tiba')
                    ->time('H:i')
                    ->sortable(),
                TextColumn::make('harga')
                    ->label('Harga Tiket')
                    ->money('IDR', locale: 'id', decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'aktif' => 'Aktif',
                        'berangkat' => 'Berangkat',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (Schedule $record): string => match ($record->status_jadwal) {
                        'aktif' => 'success',
                        'berangkat' => 'info',
                        'selesai' => 'gray',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->iconButton()
                    ->tooltip('Lihat detail')
                    ->modal()
                    ->modalHeading('Detail Jadwal')
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->iconButton()
                    ->tooltip('Edit jadwal')
                    ->modal()
                    ->modalHeading('Edit Jadwal')
                    ->modalSubmitActionLabel('Simpan')
                    ->modalCancelActionLabel('Batal')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                ProtectedDeleteAction::make(
                    fn (Schedule $record): bool => $record->bookings()->exists(),
                    'Jadwal yang memiliki pemesanan tidak dapat dihapus.',
                )
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->iconButton()
                    ->tooltip(fn (Schedule $record): ?string => $record->bookings()->exists()
                        ? 'Jadwal yang memiliki pemesanan tidak dapat dihapus.'
                        : 'Hapus jadwal')
                    ->modalHeading('Hapus Jadwal')
                    ->modalSubmitActionLabel('Hapus Jadwal')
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
                SelectFilter::make('id_route')
                    ->label('Rute')
                    ->placeholder('Semua Rute')
                    ->options(fn (): array => BusRoute::query()->orderBy('nama_rute')->pluck('nama_rute', 'id_route')->all())
                    ->searchable()
                    ->native(false),
                SelectFilter::make('status_jadwal')
                    ->label('Status')
                    ->placeholder('Semua Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'berangkat' => 'Berangkat',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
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
            ->searchPlaceholder('Cari bus atau rute...')
            ->emptyStateHeading('Belum ada data jadwal')
            ->emptyStateDescription('Buat jadwal untuk menawarkan layanan perjalanan bus.')
            ->defaultSort('tanggal_berangkat', 'desc')
            ->paginated(fn (): bool => Schedule::query()->count() > 8)
            ->defaultPaginationPageOption(8)
            ->paginationPageOptions([8, 16, 25, 50]);
    }
}
