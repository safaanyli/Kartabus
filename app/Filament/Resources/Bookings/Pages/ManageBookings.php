<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use App\Filament\Resources\Concerns\ResetsTableFiltersAndSearch;
use Filament\Resources\Pages\ManageRecords;

class ManageBookings extends ManageRecords
{
    use ResetsTableFiltersAndSearch;

    protected static string $resource = BookingResource::class;

    protected static ?string $title = 'Data Pemesanan';

    protected static ?string $breadcrumb = 'Pemesanan';

    protected ?string $subheading = 'Tinjau pemesanan, detail kursi, dan pembayaran.';

    protected function getHeaderActions(): array
    {
        return [];
    }
}
