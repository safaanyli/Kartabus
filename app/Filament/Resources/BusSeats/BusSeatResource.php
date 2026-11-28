<?php

namespace App\Filament\Resources\BusSeats;

use App\Filament\Resources\BusSeats\Pages\CreateBusSeat;
use App\Filament\Resources\BusSeats\Pages\EditBusSeat;
use App\Filament\Resources\BusSeats\Pages\ListBusSeats;
use App\Filament\Resources\BusSeats\Pages\ViewBusSeat;
use App\Filament\Resources\BusSeats\Schemas\BusSeatForm;
use App\Filament\Resources\BusSeats\Schemas\BusSeatInfolist;
use App\Filament\Resources\BusSeats\Tables\BusSeatsTable;
use App\Models\BusSeat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class BusSeatResource extends Resource
{
    protected static ?string $model = BusSeat::class;

    protected static ?string $navigationLabel = 'Data Kursi';

    protected static string|\UnitEnum|null $navigationGroup = 'Menu Utama';

    protected static ?string $modelLabel = 'Kursi';

    protected static ?string $pluralModelLabel = 'Data Kursi';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = 'icon-seat';

    protected static ?string $recordTitleAttribute = 'nomor_kursi';

    public static function form(Schema $schema): Schema
    {
        return BusSeatForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BusSeatInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BusSeatsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBusSeats::route('/'),
            'create' => CreateBusSeat::route('/create'),
            'view' => ViewBusSeat::route('/{record}'),
            'edit' => EditBusSeat::route('/{record}/edit'),
        ];
    }
}
