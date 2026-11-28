<?php

namespace App\Filament\Resources\Routes\Schemas;

use App\Models\Route as BusRoute;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RouteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('nama_rute')
                    ->label('Nama Rute'),

                TextEntry::make('originCity.nama_kota')
                    ->label('Kota Asal')
                    ->placeholder('-'),

                TextEntry::make('destinationCity.nama_kota')
                    ->label('Kota Tujuan')
                    ->placeholder('-'),

                TextEntry::make('status_rute')
                    ->label('Status Rute')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                        default => (string) $state,
                    })
                    ->badge()
                    ->color(fn (BusRoute $record): string => match ($record->status_rute) {
                        'aktif' => 'success',
                        'nonaktif' => 'gray',
                        default => 'gray',
                    }),

            ]);
    }
}
