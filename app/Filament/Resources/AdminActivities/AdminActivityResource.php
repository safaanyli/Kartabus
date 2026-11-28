<?php

namespace App\Filament\Resources\AdminActivities;

use App\Filament\Resources\AdminActivities\Pages\ManageAdminActivities;
use App\Models\AdminActivity;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AdminActivityResource extends Resource
{
    protected static ?string $model = AdminActivity::class;

    protected static ?string $navigationLabel = 'Audit Trail';

    protected static string|\UnitEnum|null $navigationGroup = 'Menu Utama';

    protected static ?string $modelLabel = 'Aktivitas Admin';

    protected static ?string $pluralModelLabel = 'Audit Trail';

    protected static ?int $navigationSort = 9;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i:s'),
                TextEntry::make('actor.name')
                    ->label('Admin')
                    ->placeholder('Akun admin tidak tersedia'),
                TextEntry::make('action')
                    ->label('Tindakan')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'created' => 'Menambahkan',
                        'updated' => 'Memperbarui',
                        'deleted' => 'Menghapus',
                        default => (string) $state,
                    })
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),
                TextEntry::make('subject_label')
                    ->label('Data'),
                TextEntry::make('changes')
                    ->label('Perubahan')
                    ->state(fn (AdminActivity $record): string => json_encode(
                        $record->changes,
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
                    ) ?: 'Tidak ada rincian perubahan')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                TextColumn::make('actor.name')
                    ->label('Admin')
                    ->placeholder('Akun admin tidak tersedia')
                    ->searchable(),
                TextColumn::make('action')
                    ->label('Tindakan')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'created' => 'Menambahkan',
                        'updated' => 'Memperbarui',
                        'deleted' => 'Menghapus',
                        default => (string) $state,
                    })
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('subject_label')
                    ->label('Data')
                    ->searchable()
                    ->wrap(),
            ])
            ->filters([
                SelectFilter::make('action')
                    ->label('Tindakan')
                    ->placeholder('Semua Tindakan')
                    ->options([
                        'created' => 'Menambahkan',
                        'updated' => 'Memperbarui',
                        'deleted' => 'Menghapus',
                    ])
                    ->native(false),
                SelectFilter::make('subject_type')
                    ->label('Jenis Data')
                    ->placeholder('Semua Jenis Data')
                    ->options(fn (): array => AdminActivity::query()
                        ->distinct()
                        ->orderBy('subject_type')
                        ->pluck('subject_type', 'subject_type')
                        ->all())
                    ->native(false),
            ])
            ->filtersLayout(FiltersLayout::AboveContent)
            ->filtersFormColumns(2)
            ->deferFilters(false)
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->iconButton()
                    ->tooltip('Lihat rincian aktivitas')
                    ->modal()
                    ->modalHeading('Rincian Aktivitas Admin')
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
            ])
            ->searchPlaceholder('Cari admin atau data...')
            ->filtersResetAction(fn (Action $action): Action => $action
                ->label('Reset')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->button()
                ->disabled(fn ($livewire): bool => ! $livewire->hasActiveTableFiltersOrSearch())
                ->action('resetTableFiltersAndSearch'))
            ->filtersResetActionPosition(FiltersResetActionPosition::Header)
            ->emptyStateHeading('Belum ada aktivitas admin')
            ->emptyStateDescription('Perubahan penting oleh admin akan tercatat di sini.')
            ->defaultSort('created_at', 'desc')
            ->paginated(fn (): bool => AdminActivity::query()->count() > 8)
            ->defaultPaginationPageOption(8)
            ->paginationPageOptions([8, 16, 25, 50]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('actor');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAdminActivities::route('/'),
        ];
    }
}
