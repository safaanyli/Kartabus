<?php

namespace App\Filament\Resources\Schedules\Pages;

use App\Filament\Resources\Concerns\ResetsTableFiltersAndSearch;
use App\Filament\Resources\Schedules\ScheduleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSchedules extends ListRecords
{
    use ResetsTableFiltersAndSearch;

    protected static string $resource = ScheduleResource::class;

    protected static ?string $title = 'Data Jadwal';

    protected static ?string $breadcrumb = 'Data Jadwal';

    protected ?string $subheading = 'Atur jadwal keberangkatan armada.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Jadwal')
                ->icon('heroicon-o-plus')
                ->modal()
                ->modalHeading('Tambah Jadwal')
                ->modalWidth('2xl')
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Batal')
                ->createAnother(false)
                ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
        ];
    }
}
