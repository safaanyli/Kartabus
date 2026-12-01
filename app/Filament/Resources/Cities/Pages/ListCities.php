<?php

namespace App\Filament\Resources\Cities\Pages;

use App\Filament\Resources\Cities\CityResource;
use App\Filament\Resources\Concerns\ResetsTableFiltersAndSearch;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCities extends ListRecords
{
    use ResetsTableFiltersAndSearch;

    protected static string $resource = CityResource::class;

    protected static ?string $title = 'Data Kota';

    protected static ?string $breadcrumb = 'Data Kota';

    protected ?string $subheading = 'Penambahan kota dinonaktifkan sementara hingga kebijakan Jenis Wilayah disepakati.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Kota')
                ->icon('heroicon-o-plus')
                ->authorize(true)
                ->disabled()
                ->tooltip('Penambahan kota sementara dinonaktifkan sampai kebijakan Jenis Wilayah disepakati.')
                ->modal()
                ->modalHeading('Tambah Kota')
                ->modalWidth('2xl')
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Batal')
                ->createAnother(false)
                ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
        ];
    }
}
