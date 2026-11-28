<?php

namespace App\Filament\Resources\Buses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BusForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('nama_bus')
                    ->label('Nama Bus')
                    ->required()
                    ->maxLength(100)
                    ->columnSpanFull(),
                TextInput::make('nomor_polisi')
                    ->label('Nomor Polisi')
                    ->required()
                    ->maxLength(20)
                    ->unique(),
                TextInput::make('kapasitas')
                    ->label('Kapasitas')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->minValue(1),
                Select::make('kelas_bus')
                    ->label('Tipe Bus')
                    ->options([
                        'Ekonomi' => 'Ekonomi',
                        'Bisnis' => 'Bisnis',
                        'Executive' => 'Executive',
                    ])
                    ->required()
                    ->native(false),
                Select::make('status_bus')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'perawatan' => 'Perawatan',
                        'nonaktif' => 'Nonaktif',
                    ])
                    ->native(false)
                    ->required()
                    ->default('aktif'),
                Section::make('Fasilitas tambahan')
                    ->schema([
                        Textarea::make('fasilitas')
                            ->label('Fasilitas')
                            ->rows(3),
                    ])
                    ->collapsible()
                    ->collapsed()
                    ->columnSpanFull(),
            ]);
    }
}
