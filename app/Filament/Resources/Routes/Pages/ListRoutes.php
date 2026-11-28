<?php

namespace App\Filament\Resources\Routes\Pages;

use App\Filament\Resources\Concerns\ResetsTableFiltersAndSearch;
use App\Filament\Resources\Routes\RouteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRoutes extends ListRecords
{
    use ResetsTableFiltersAndSearch;

    protected static string $resource = RouteResource::class;

    protected static ?string $title = 'Data Rute';

    protected static ?string $breadcrumb = 'Data Rute';

    protected ?string $subheading = 'Rute perjalanan antar kota beserta tarif.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Rute')
                ->icon('heroicon-o-plus')
                ->modal()
                ->modalHeading('Tambah Rute')
                ->modalWidth('2xl')
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Batal')
                ->createAnother(false)
                ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
        ];
    }
}
