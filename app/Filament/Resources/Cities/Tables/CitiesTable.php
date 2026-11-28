<?php

namespace App\Filament\Resources\Cities\Tables;

use App\Filament\Resources\Actions\ProtectedDeleteAction;
use App\Models\City;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Size;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_city')
                    ->label('No')
                    ->rowIndex(),
                TextColumn::make('nama_kota')
                    ->label('Nama Kota')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jenis_wilayah')
                    ->label('Jenis Wilayah')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),
                TextColumn::make('provinsi')
                    ->label('Provinsi')
                    ->searchable()
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->iconButton()
                    ->tooltip('Lihat detail')
                    ->modal()
                    ->modalHeading('Detail Kota')
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->iconButton()
                    ->tooltip('Edit kota')
                    ->modal()
                    ->modalHeading('Edit Kota')
                    ->modalSubmitActionLabel('Simpan')
                    ->modalCancelActionLabel('Batal')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                ProtectedDeleteAction::make(
                    fn (City $record): bool => $record->originRoutes()->exists() || $record->destinationRoutes()->exists(),
                    'Kota yang digunakan sebagai asal atau tujuan rute tidak dapat dihapus.',
                )
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->iconButton()
                    ->tooltip(fn (City $record): ?string => $record->originRoutes()->exists() || $record->destinationRoutes()->exists()
                        ? 'Kota yang digunakan dalam rute tidak dapat dihapus.'
                        : 'Hapus kota')
                    ->modalHeading('Hapus Kota')
                    ->modalSubmitActionLabel('Hapus Kota')
                    ->modalCancelActionLabel('Batal')
                    ->modalWidth('lg')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
            ])
            ->filters([
                SelectFilter::make('jenis_wilayah')
                    ->label('Jenis Wilayah')
                    ->placeholder('Semua Jenis')
                    ->options([
                        'Kota' => 'Kota',
                        'Kabupaten' => 'Kabupaten',
                        'Kawasan Perkotaan' => 'Kawasan Perkotaan',
                    ])
                    ->native(false),
            ], FiltersLayout::AboveContent)
            ->filtersFormColumns(1)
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
            ->searchPlaceholder('Cari nama kota atau provinsi...')
            ->emptyStateHeading('Belum ada data kota')
            ->emptyStateDescription('Tambahkan kota untuk digunakan sebagai asal atau tujuan rute.')
            ->defaultSort('nama_kota')
            ->paginated(fn (): bool => City::query()->count() > 8)
            ->defaultPaginationPageOption(8)
            ->paginationPageOptions([8, 16, 25, 50]);
    }
}
