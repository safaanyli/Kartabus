<?php

namespace App\Filament\Resources\BusSeats\Pages;

use App\Filament\Resources\BusSeats\BusSeatResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBusSeat extends ViewRecord
{
    protected static string $resource = BusSeatResource::class;

    protected static ?string $title = 'Detail Kursi';

    protected static ?string $breadcrumb = 'Detail Kursi';

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->label('Edit'),
        ];
    }
}
