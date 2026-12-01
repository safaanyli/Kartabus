<?php

namespace App\Filament\Resources\Routes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class RouteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('kota_asal_info')
                    ->label('Kota Asal')
                    ->default('Purwokerto')
                    ->afterStateHydrated(fn (TextInput $component) => $component->state('Purwokerto'))
                    ->readOnly()
                    ->dehydrated(false)
                    ->helperText('Semua perjalanan KARTABUS berangkat dari Purwokerto.'),

                Select::make('id_kota_tujuan')
                    ->label('Kota Tujuan')
                    ->relationship(
                        name: 'destinationCity',
                        titleAttribute: 'nama_kota',
                        modifyQueryUsing: fn (Builder $query) => $query->where('provinsi', 'Jawa Tengah')
                            ->where('nama_kota', '!=', 'Purwokerto'),
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false)
                    ->helperText('Pilih kota tujuan di Jawa Tengah.')
                    ->noOptionsMessage('Belum ada kota tujuan di Jawa Tengah.'),

                TextInput::make('nama_rute')
                    ->label('Nama Rute')
                    ->required()
                    ->maxLength(100)
                    ->placeholder('Contoh: Purwokerto - Semarang')
                    ->columnSpanFull(),

                Select::make('status_rute')
                    ->label('Status Rute')
                    ->options([
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                    ])
                    ->required()
                    ->default('aktif')
                    ->native(false),

            ]);
    }
}
