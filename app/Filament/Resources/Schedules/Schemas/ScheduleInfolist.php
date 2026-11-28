<?php

namespace App\Filament\Resources\Schedules\Schemas;

use App\Models\Schedule;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ScheduleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('bus.nama_bus')
                    ->label('Nama Bus'),

                TextEntry::make('route.nama_rute')
                    ->label('Nama Rute'),

                TextEntry::make('tanggal_berangkat')
                    ->label('Tanggal Keberangkatan')
                    ->date('M j, Y'),

                TextEntry::make('jam_berangkat')
                    ->label('Jam Keberangkatan')
                    ->time('H:i'),

                TextEntry::make('estimasi_tiba')
                    ->label('Estimasi Tiba')
                    ->time('H:i'),

                TextEntry::make('harga')
                    ->label('Harga Tiket')
                    ->money('IDR', locale: 'id', decimalPlaces: 2),

                TextEntry::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'aktif' => 'Aktif',
                        'berangkat' => 'Berangkat',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                        default => (string) $state,
                    })
                    ->badge()
                    ->color(fn (Schedule $record): string => match ($record->status_jadwal) {
                        'aktif' => 'success',
                        'berangkat' => 'info',
                        'selesai' => 'gray',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    }),
            ]);
    }
}
