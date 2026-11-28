<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Concerns\ResetsTableFiltersAndSearch;
use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\ManageRecords;

class ManageUsers extends ManageRecords
{
    use ResetsTableFiltersAndSearch;

    protected static string $resource = UserResource::class;

    protected static ?string $title = 'Data Pengguna';

    protected static ?string $breadcrumb = 'Data Pengguna';

    protected ?string $subheading = 'Kelola akses dan status akun pengguna.';

    protected function getHeaderActions(): array
    {
        return [];
    }
}
