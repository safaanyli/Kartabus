<?php

namespace App\Filament\Resources\AdminActivities\Pages;

use App\Filament\Resources\AdminActivities\AdminActivityResource;
use App\Filament\Resources\Concerns\ResetsTableFiltersAndSearch;
use Filament\Resources\Pages\ManageRecords;

class ManageAdminActivities extends ManageRecords
{
    use ResetsTableFiltersAndSearch;

    protected static string $resource = AdminActivityResource::class;

    protected static ?string $title = 'Audit Trail';

    protected static ?string $breadcrumb = 'Audit Trail';

    protected ?string $subheading = 'Riwayat perubahan penting yang dilakukan oleh admin.';

    protected function getHeaderActions(): array
    {
        return [];
    }
}
