<?php

namespace App\Filament\Resources\Cities\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                TextInput::make('nama_kota')
                    ->label('Nama Kota')
                    ->required()
                    ->maxLength(100),

                TextInput::make('provinsi')
                    ->label('Provinsi')
                    ->default('Jawa Tengah')
                    ->readOnly()
                    ->dehydrated()
                    ->dehydrateStateUsing(fn (): string => 'Jawa Tengah')
                    ->required()
                    ->maxLength(50)
                    ->helperText('Seluruh tujuan KARTABUS berada di Jawa Tengah.')
                    ->columnSpanFull(),
            ]);
    }
}
