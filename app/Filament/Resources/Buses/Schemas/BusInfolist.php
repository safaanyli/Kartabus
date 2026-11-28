<?php

namespace App\Filament\Resources\Buses\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BusInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('nama_bus')
                    ->label('Nama Bus')
                    ->columnSpanFull(),
                TextEntry::make('nomor_polisi')
                    ->label('Nomor Polisi')
                    ->badge()
                    ->color('gray'),
                TextEntry::make('kelas_bus')
                    ->label('Tipe Bus'),
                TextEntry::make('kapasitas')
                    ->label('Kapasitas')
                    ->numeric(),
                TextEntry::make('fasilitas')
                    ->label('Fasilitas')
                    ->placeholder('Belum ada informasi')
                    ->columnSpanFull(),
                TextEntry::make('status_bus')
                    ->label('Status')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                        'perawatan' => 'Perawatan',
                        default => (string) $state,
                    })
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'aktif' => 'success',
                        'perawatan' => 'warning',
                        'nonaktif' => 'danger',
                        default => 'gray',
                    }),
            ]);
    }
}
