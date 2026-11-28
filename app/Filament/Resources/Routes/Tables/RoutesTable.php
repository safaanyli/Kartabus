<?php

namespace App\Filament\Resources\Routes\Tables;

use App\Filament\Resources\Actions\ProtectedDeleteAction;
use App\Models\City;
use App\Models\Route as BusRoute;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Size;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RoutesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_route')
                    ->label('No')
                    ->rowIndex(),
                TextColumn::make('originCity.nama_kota')
                    ->label('Kota Asal')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('destinationCity.nama_kota')
                    ->label('Kota Tujuan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nama_rute')
                    ->label('Nama Rute')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status_rute')
                    ->label('Status Rute')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (BusRoute $record): string => match ($record->status_rute) {
                        'aktif' => 'success',
                        'nonaktif' => 'gray',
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
                    ->modalHeading('Detail Rute')
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->iconButton()
                    ->tooltip('Edit rute')
                    ->modal()
                    ->modalHeading('Edit Rute')
                    ->modalSubmitActionLabel('Simpan')
                    ->modalCancelActionLabel('Batal')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                ProtectedDeleteAction::make(
                    fn (BusRoute $record): bool => $record->schedules()->exists(),
                    'Rute yang memiliki jadwal tidak dapat dihapus.',
                )
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->iconButton()
                    ->tooltip(fn (BusRoute $record): ?string => $record->schedules()->exists()
                        ? 'Rute yang memiliki jadwal tidak dapat dihapus.'
                        : 'Hapus rute')
                    ->modalHeading('Hapus Rute')
                    ->modalSubmitActionLabel('Hapus Rute')
                    ->modalCancelActionLabel('Batal')
                    ->modalWidth('lg')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
            ])
            ->filters([
                SelectFilter::make('id_kota_asal')
                    ->label('Kota Asal')
                    ->placeholder('Semua Asal')
                    ->options(fn (): array => City::query()->orderBy('nama_kota')->pluck('nama_kota', 'id_city')->all())
                    ->searchable()
                    ->native(false),
                SelectFilter::make('id_kota_tujuan')
                    ->label('Kota Tujuan')
                    ->placeholder('Semua Tujuan')
                    ->options(fn (): array => City::query()->orderBy('nama_kota')->pluck('nama_kota', 'id_city')->all())
                    ->searchable()
                    ->native(false),
                SelectFilter::make('status_rute')
                    ->label('Status')
                    ->placeholder('Semua Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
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
            ->searchPlaceholder('Cari kota asal, tujuan, atau nama rute...')
            ->emptyStateHeading('Belum ada data rute')
            ->emptyStateDescription('Tambahkan rute untuk mengatur layanan keberangkatan.')
            ->defaultSort('nama_rute')
            ->paginated(fn (): bool => BusRoute::query()->count() > 8)
            ->defaultPaginationPageOption(8)
            ->paginationPageOptions([8, 16, 25, 50]);
    }
}
