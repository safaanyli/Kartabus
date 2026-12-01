<?php

namespace App\Filament\Resources\Routes\Pages;

use App\Filament\Resources\Routes\RouteResource;
use App\Models\City;
use Filament\Actions\Action;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateRoute extends CreateRecord
{
    protected static string $resource = RouteResource::class;

    protected static ?string $title = 'Tambah Rute';

    protected static ?string $breadcrumb = 'Tambah Rute';

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()->label('Simpan');
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()->label('Batal');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $originCityId = City::query()
            ->where('nama_kota', 'Purwokerto')
            ->orderBy('id_city')
            ->value('id_city');

        if ($originCityId === null) {
            throw ValidationException::withMessages([
                'data.kota_asal_info' => 'Kota Purwokerto belum tersedia. Tambahkan data kota tersebut sebelum menyimpan rute.',
            ]);
        }

        $data['id_kota_asal'] = $originCityId;

        return $data;
    }
}
