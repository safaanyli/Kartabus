<?php

namespace App\Filament\Resources\Cities\Pages;

use App\Filament\Resources\Cities\CityResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateCity extends CreateRecord
{
    protected static string $resource = CityResource::class;

    protected static ?string $title = 'Tambah Kota';

    protected static ?string $breadcrumb = 'Tambah Kota';

    public function mount(): void
    {
        Notification::make()
            ->title('Penambahan Kota Dinonaktifkan')
            ->body('Penambahan kota dinonaktifkan sementara sampai kebijakan Jenis Wilayah disepakati.')
            ->warning()
            ->send();

        $this->redirect(ListCities::getUrl());
    }
}
