<?php

namespace App\Filament\Resources\Buses\Tables;

use App\Filament\Resources\Actions\ProtectedDeleteAction;
use App\Models\Bus;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Size;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BusesTable
{
    public static function configure(Table $table): Table
    {
        $isReferenced = static fn (Bus $record): bool => $record->busSeats()->exists() || $record->schedules()->exists();

        return $table
            ->columns([
                TextColumn::make('id_bus')
                    ->label('No')
                    ->rowIndex(),
                TextColumn::make('nama_bus')
                    ->label('Nama Bus')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nomor_polisi')
                    ->label('Nomor Polisi')
                    ->searchable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('kelas_bus')
                    ->label('Tipe Bus'),
                TextColumn::make('kapasitas')
                    ->label('Kapasitas')
                    ->formatStateUsing(fn ($state): string => "{$state} kursi")
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('status_bus')
                    ->label('Status')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                        'perawatan' => 'Perawatan',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (Bus $record): string => match ($record->status_bus) {
                        'aktif' => 'success',
                        'nonaktif' => 'danger',
                        'perawatan' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->iconButton()
                    ->tooltip('Lihat detail')
                    ->modal()
                    ->modalHeading('Detail Bus')
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-o-pencil-square')
                    ->iconButton()
                    ->tooltip('Edit bus')
                    ->modal()
                    ->modalHeading('Edit Bus')
                    ->modalSubmitActionLabel('Simpan')
                    ->modalCancelActionLabel('Batal')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                ProtectedDeleteAction::make(
                    $isReferenced,
                    'Bus yang masih memiliki kursi atau jadwal tidak dapat dihapus. Nonaktifkan bus sebagai gantinya.',
                )
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->iconButton()
                    ->tooltip(fn (Bus $record): string => $isReferenced($record)
                        ? 'Bus yang masih memiliki kursi atau jadwal tidak dapat dihapus.'
                        : 'Hapus bus')
                    ->modalHeading('Hapus Bus')
                    ->modalDescription('Apakah Anda yakin ingin menghapus bus ini? Tindakan ini tidak dapat dibatalkan.')
                    ->modalSubmitActionLabel('Hapus Bus')
                    ->modalCancelActionLabel('Batal')
                    ->modalWidth('lg')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
            ])
            ->filters([
                SelectFilter::make('kelas_bus')
                    ->label('Tipe Bus')
                    ->placeholder('Semua Tipe')
                    ->options([
                        'Ekonomi' => 'Ekonomi',
                        'Bisnis' => 'Bisnis',
                        'Executive' => 'Executive',
                    ])
                    ->native(false),
                SelectFilter::make('status_bus')
                    ->label('Status')
                    ->placeholder('Semua Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'perawatan' => 'Perawatan',
                        'nonaktif' => 'Nonaktif',
                    ])
                    ->native(false),
            ], FiltersLayout::AboveContent)
            ->filtersFormColumns(2)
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
            ->searchPlaceholder('Cari nama bus atau nomor polisi...')
            ->emptyStateHeading('Belum ada data bus')
            ->emptyStateDescription('Tambahkan bus untuk mulai mengelola armada.')
            ->defaultSort('nama_bus')
            ->paginated(fn (): bool => Bus::query()->count() > 8)
            ->defaultPaginationPageOption(8)
            ->paginationPageOptions([8, 16, 25, 50]);
    }
}
