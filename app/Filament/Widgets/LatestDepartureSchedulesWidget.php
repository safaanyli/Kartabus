<?php

namespace App\Filament\Widgets;

use App\Models\Schedule;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestDepartureSchedulesWidget extends TableWidget
{
    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Jadwal Keberangkatan Terbaru')
            ->description('Keberangkatan mendatang')
            ->query(
                Schedule::query()
                    ->with(['bus:id_bus,nama_bus', 'route.originCity:id_city,nama_kota', 'route.destinationCity:id_city,nama_kota'])
                    ->whereIn('status_jadwal', ['aktif', 'berangkat'])
                    ->whereDate('tanggal_berangkat', '>=', now()->toDateString())
                    ->orderBy('tanggal_berangkat')
                    ->orderBy('jam_berangkat')
                    ->limit(5),
            )
            ->columns([
                TextColumn::make('bus.nama_bus')->label('Nama Bus'),
                TextColumn::make('route.nama_rute')
                    ->label('Rute')
                    ->formatStateUsing(fn (?Schedule $record) => $record?->route
                        ? (($record->route->originCity?->nama_kota ?? '-').' -> '.($record->route->destinationCity?->nama_kota ?? '-'))
                        : '-'),
                TextColumn::make('tanggal_berangkat')->label('Tanggal Keberangkatan')->date('d M Y'),
                TextColumn::make('jam_berangkat')->label('Jam Keberangkatan')->time('H:i'),
                TextColumn::make('status_jadwal')
                    ->label('Status')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'aktif' => 'Aktif',
                        'berangkat' => 'Berangkat',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                        default => ucfirst($state),
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'berangkat' => 'primary',
                        'selesai' => 'gray',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->emptyStateHeading('Belum ada jadwal keberangkatan mendatang.')
            ->paginated(false);
    }
}
