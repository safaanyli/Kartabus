<?php

namespace App\Filament\Resources\BusSeats\Pages;

use App\Filament\Resources\BusSeats\BusSeatResource;
use App\Filament\Resources\Concerns\ResetsTableFiltersAndSearch;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBusSeats extends ListRecords
{
    use ResetsTableFiltersAndSearch;

    protected static string $resource = BusSeatResource::class;

    protected static ?string $title = 'Data Kursi';

    protected static ?string $breadcrumb = 'Data Kursi';

    protected ?string $subheading = 'Kelola kursi tiap armada bus.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Kursi')
                ->icon('heroicon-o-plus')
                ->modal()
                ->modalHeading('Tambah Kursi')
                ->modalWidth('2xl')
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Batal')
                ->createAnother(false)
                ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
        ];
    }
}
