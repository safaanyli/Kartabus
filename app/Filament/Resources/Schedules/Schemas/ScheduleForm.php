<?php

namespace App\Filament\Resources\Schedules\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Select::make('id_bus')
                    ->label('Nama Bus')
                    ->relationship(name: 'bus', titleAttribute: 'nama_bus')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false)
                    ->noOptionsMessage('Belum ada bus. Tambahkan bus terlebih dahulu.'),

                Select::make('id_route')
                    ->label('Rute')
                    ->relationship(name: 'route', titleAttribute: 'nama_rute')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false)
                    ->noOptionsMessage('Belum ada rute. Tambahkan rute terlebih dahulu.'),

                DatePicker::make('tanggal_berangkat')
                    ->label('Tanggal Keberangkatan')
                    ->required()
                    ->format('Y-m-d')
                    ->displayFormat('d M Y')
                    ->native(false),

                TimePicker::make('jam_berangkat')
                    ->label('Jam Keberangkatan')
                    ->required()
                    ->displayFormat('H:i:s'),

                TimePicker::make('estimasi_tiba')
                    ->label('Estimasi Tiba')
                    ->required()
                    ->displayFormat('H:i:s'),

                TextInput::make('harga')
                    ->label('Harga Tiket')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->step('0.01')
                    ->prefix('Rp')
                    ->placeholder('Contoh: 150000.00')
                    ->helperText('Masukkan tarif dalam rupiah Indonesia (IDR).'),

                Select::make('status_jadwal')
                    ->label('Status Jadwal')
                    ->options([
                        'aktif' => 'Aktif',
                        'berangkat' => 'Berangkat',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ])
                    ->required()
                    ->default('aktif')
                    ->native(false),
            ]);
    }
}
