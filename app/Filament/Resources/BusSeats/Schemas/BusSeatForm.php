<?php

namespace App\Filament\Resources\BusSeats\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class BusSeatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('id_bus')
                    ->label('Pilih Bus')
                    ->relationship(name: 'bus', titleAttribute: 'nama_bus')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->native(false)
                    ->noOptionsMessage('Belum ada bus. Tambahkan bus terlebih dahulu.')
                    ->columnSpanFull(),

                TextInput::make('nomor_kursi')
                    ->label('Nomor Kursi')
                    ->required()
                    ->maxLength(10)
                    ->placeholder('Contoh: 1A')
                    ->unique(
                        table: 'bus_seats',
                        column: 'nomor_kursi',
                        modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule
                            ->where('id_bus', $get('id_bus')),
                    )
                    ->validationMessages([
                        'unique' => 'Nomor kursi ini sudah digunakan pada bus yang dipilih.',
                    ]),

                Select::make('tipe_kursi')
                    ->label('Tipe Kursi')
                    ->options([
                        'Ekonomi' => 'Ekonomi',
                        'Bisnis' => 'Bisnis',
                        'Executive' => 'Executive',
                    ])
                    ->required()
                    ->native(false),

                Toggle::make('status_aktif')
                    ->label('Status Kursi')
                    ->default(true)
                    ->onColor('success')
                    ->offColor('gray')
                    ->onIcon('heroicon-m-check')
                    ->offIcon('heroicon-m-x-mark')
                    ->helperText('Nonaktifkan kursi yang tidak lagi digunakan. Kursi dengan riwayat pemesanan tidak dapat dihapus.')
                    ->columnSpanFull(),
            ]);
    }
}
