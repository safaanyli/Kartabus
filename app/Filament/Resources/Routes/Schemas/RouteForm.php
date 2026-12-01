<?php

namespace App\Filament\Resources\Routes\Schemas;

use App\Models\City;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Validation\Rule;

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
                    ->options(fn (): array => City::query()
                        ->where('provinsi', 'Jawa Tengah')
                        ->where('nama_kota', '!=', 'Purwokerto')
                        ->orderBy('nama_kota')
                        ->pluck('nama_kota', 'id_city')
                        ->all())
                    ->searchable()
                    ->required()
                    ->rules(function (): array {
                        $originCityId = City::query()
                            ->where('nama_kota', 'Purwokerto')
                            ->orderBy('id_city')
                            ->value('id_city');

                        return [
                            Rule::exists('cities', 'id_city')
                                ->where(fn (QueryBuilder $query): QueryBuilder => $query
                                    ->where('provinsi', 'Jawa Tengah')
                                    ->where('nama_kota', '!=', 'Purwokerto')),
                            ...($originCityId === null ? [] : [Rule::notIn([$originCityId])]),
                        ];
                    })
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
