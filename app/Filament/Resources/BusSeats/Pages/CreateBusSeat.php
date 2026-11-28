<?php

namespace App\Filament\Resources\BusSeats\Pages;

use App\Filament\Resources\BusSeats\BusSeatResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;

class CreateBusSeat extends CreateRecord
{
    protected static string $resource = BusSeatResource::class;

    protected static ?string $title = 'Tambah Kursi';

    protected static ?string $breadcrumb = 'Tambah Kursi';

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Simpan');
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()->label('Batal');
    }
}
