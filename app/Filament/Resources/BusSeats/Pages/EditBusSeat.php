<?php

namespace App\Filament\Resources\BusSeats\Pages;

use App\Filament\Resources\BusSeats\BusSeatResource;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBusSeat extends EditRecord
{
    protected static string $resource = BusSeatResource::class;

    protected static ?string $title = 'Edit Kursi';

    protected static ?string $breadcrumb = 'Edit Kursi';

    protected function getSaveFormAction(): Action
    {
        return parent::getSaveFormAction()->label('Simpan');
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()->label('Batal');
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()->label('Lihat'),
        ];
    }
}
