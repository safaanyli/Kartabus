<?php

namespace App\Filament\Resources\Routes\Pages;

use App\Filament\Resources\Routes\RouteResource;
use App\Models\City;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditRoute extends EditRecord
{
    protected static string $resource = RouteResource::class;

    protected static ?string $title = 'Edit Rute';

    protected static ?string $breadcrumb = 'Edit Rute';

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

    protected function mutateFormDataBeforeSave(array $data): array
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
