<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Services\UserAdministrationService;
use App\Models\Role;
use App\Models\User;
use BackedEnum;
use DomainException;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Enums\FiltersResetActionPosition;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationLabel = 'Data Pengguna';

    protected static string|\UnitEnum|null $navigationGroup = 'Menu Utama';

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Data Pengguna';

    protected static ?int $navigationSort = 6;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('nama')
                    ->label('Nama')
                    ->columnSpanFull(),
                TextEntry::make('email')
                    ->label('Email'),
                TextEntry::make('no_hp')
                    ->label('Nomor HP')
                    ->placeholder('Belum diisi'),
                TextEntry::make('role.nama_role')
                    ->label('Peran')
                    ->placeholder('Belum ditentukan'),
                TextEntry::make('status_aktif')
                    ->label('Status Akun')
                    ->formatStateUsing(fn (?bool $state): string => $state ? 'Aktif' : 'Nonaktif')
                    ->badge()
                    ->color(fn (?bool $state): string => $state ? 'success' : 'danger'),
                TextEntry::make('bookings_count')
                    ->label('Jumlah Pemesanan')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y, H:i'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_user')
                    ->label('No')
                    ->rowIndex(),
                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('no_hp')
                    ->label('Nomor HP')
                    ->searchable()
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('role.nama_role')
                    ->label('Peran')
                    ->badge()
                    ->color(fn (?string $state): string => $state === 'Admin' ? 'primary' : 'gray')
                    ->placeholder('Tidak ditentukan'),
                TextColumn::make('status_aktif')
                    ->label('Status')
                    ->formatStateUsing(fn (?bool $state): string => $state ? 'Aktif' : 'Nonaktif')
                    ->badge()
                    ->color(fn (?bool $state): string => $state ? 'success' : 'danger'),
                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('id_role')
                    ->label('Peran')
                    ->placeholder('Semua Peran')
                    ->options(fn (): array => Role::query()->orderBy('nama_role')->pluck('nama_role', 'id_role')->all())
                    ->native(false),
                SelectFilter::make('status_aktif')
                    ->label('Status')
                    ->placeholder('Semua Status')
                    ->options([
                        '1' => 'Aktif',
                        '0' => 'Nonaktif',
                    ])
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
                    ->tooltip('Lihat detail pengguna')
                    ->modal()
                    ->modalHeading('Detail Pengguna')
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('2xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                Action::make('toggleStatus')
                    ->label(fn (User $record): string => $record->status_aktif ? 'Nonaktifkan' : 'Aktifkan')
                    ->icon(fn (User $record): string => $record->status_aktif ? 'heroicon-o-no-symbol' : 'heroicon-o-check-circle')
                    ->iconButton()
                    ->tooltip(fn (User $record): string => $record->status_aktif ? 'Nonaktifkan akun' : 'Aktifkan akun')
                    ->color(fn (User $record): string => $record->status_aktif ? 'warning' : 'success')
                    ->disabled(fn (User $record): bool => $record->is(auth()->user()))
                    ->requiresConfirmation()
                    ->modalHeading(fn (User $record): string => $record->status_aktif ? 'Nonaktifkan Akun' : 'Aktifkan Akun')
                    ->modalDescription(fn (User $record): string => $record->status_aktif
                        ? 'Akun ini tidak akan dapat masuk ke panel setelah dinonaktifkan.'
                        : 'Akun ini akan dapat masuk kembali setelah diaktifkan.')
                    ->modalSubmitActionLabel('Ubah Status')
                    ->modalCancelActionLabel('Batal')
                    ->action(function (User $record, UserAdministrationService $service): void {
                        $actor = auth()->user();

                        if (! $actor instanceof User) {
                            throw new AuthorizationException('Hanya admin aktif yang dapat mengelola akun.');
                        }

                        try {
                            $isActive = $service->toggleStatus($record, $actor);
                        } catch (DomainException $exception) {
                            Notification::make()
                                ->title('Status akun tidak dapat diubah')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title($isActive ? 'Akun berhasil diaktifkan' : 'Akun berhasil dinonaktifkan')
                            ->success()
                            ->send();
                    })
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
            ])
            ->searchPlaceholder('Cari nama, email, atau nomor HP...')
            ->filtersResetAction(fn (Action $action): Action => $action
                ->label('Reset')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->button()
                ->disabled(fn ($livewire): bool => ! $livewire->hasActiveTableFiltersOrSearch())
                ->action('resetTableFiltersAndSearch'))
            ->filtersResetActionPosition(FiltersResetActionPosition::Header)
            ->emptyStateHeading('Belum ada data pengguna')
            ->emptyStateDescription('Akun pengguna yang terdaftar akan tampil di sini.')
            ->defaultSort('created_at', 'desc')
            ->paginated(fn (): bool => User::query()->count() > 8)
            ->defaultPaginationPageOption(8)
            ->paginationPageOptions([8, 16, 25, 50]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with('role')
            ->withCount('bookings');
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
            'index' => ManageUsers::route('/'),
        ];
    }
}
