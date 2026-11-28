<?php

namespace App\Filament\Resources\BusSeats\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BusSeatInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('bus.nama_bus')
                    ->label('Nama Bus'),

                TextEntry::make('nomor_kursi')
                    ->label('Nomor Kursi'),

                TextEntry::make('tipe_kursi')
                    ->label('Tipe Kursi'),

                TextEntry::make('status_aktif')
                    ->label('Status Kursi')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Aktif' : 'Tidak Aktif')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
            ]);
    }
}
