<?php

namespace App\Filament\Resources\Buses\Pages;

use App\Filament\Resources\Buses\BusResource;
use App\Filament\Resources\Concerns\ResetsTableFiltersAndSearch;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBuses extends ListRecords
{
    use ResetsTableFiltersAndSearch;

    protected static string $resource = BusResource::class;

    protected static ?string $title = 'Data Bus';

    protected static ?string $breadcrumb = 'Data Bus';

    protected ?string $subheading = 'Kelola armada bus milik PO.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Bus')
                ->icon('heroicon-o-plus')
                ->modal()
                ->modalHeading('Tambah Bus')
                ->modalWidth('2xl')
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Batal')
                ->createAnother(false)
                ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
        ];
    }
}
