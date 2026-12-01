<?php

namespace App\Filament\Resources\Bookings;

use App\Filament\Resources\Bookings\Pages\ManageBookings;
use App\Filament\Services\BookingStatusService;
use App\Models\Booking;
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

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationLabel = 'Pemesanan';

    protected static string|\UnitEnum|null $navigationGroup = 'Menu Utama';

    protected static ?string $modelLabel = 'Pemesanan';

    protected static ?string $pluralModelLabel = 'Data Pemesanan';

    protected static ?int $navigationSort = 7;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('kode_booking')
                    ->label('Kode Pemesanan')
                    ->badge()
                    ->color('gray')
                    ->columnSpanFull(),
                TextEntry::make('user.nama')
                    ->label('Nama Pengguna'),
                TextEntry::make('user.email')
                    ->label('Email'),
                TextEntry::make('user.no_hp')
                    ->label('Nomor HP')
                    ->placeholder('Belum diisi'),
                TextEntry::make('status_booking')
                    ->label('Status')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'menunggu' => 'Menunggu',
                        'dikonfirmasi' => 'Dikonfirmasi',
                        'dibatalkan' => 'Dibatalkan',
                        default => (string) $state,
                    })
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'menunggu' => 'warning',
                        'dikonfirmasi' => 'success',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    }),
                TextEntry::make('schedule.bus.nama_bus')
                    ->label('Bus'),
                TextEntry::make('schedule.route.nama_rute')
                    ->label('Rute'),
                TextEntry::make('schedule.tanggal_berangkat')
                    ->label('Tanggal Keberangkatan')
                    ->date('d M Y'),
                TextEntry::make('schedule.jam_berangkat')
                    ->label('Jam Keberangkatan')
                    ->time('H:i'),
                TextEntry::make('bookingDetails')
                    ->label('Kursi dan Harga')
                    ->state(fn (Booking $record): string => $record->bookingDetails
                        ->map(fn ($detail): string => ($detail->busSeat?->nomor_kursi ?? 'Kursi #'.$detail->id_seat)
                            .' — Rp '.number_format((float) $detail->harga_satuan, 0, ',', '.'))
                        ->join('; '))
                    ->columnSpanFull(),
                TextEntry::make('payments')
                    ->label('Riwayat Pembayaran')
                    ->state(fn (Booking $record): string => $record->payments->isEmpty()
                        ? 'Belum ada pembayaran'
                        : $record->payments->map(fn ($payment): string => $payment->metode_pembayaran
                            .' — Rp '.number_format((float) $payment->jumlah_bayar, 0, ',', '.')
                            .' — '.$payment->status_pembayaran)
                            ->join('; '))
                    ->columnSpanFull(),
                TextEntry::make('total_harga')
                    ->label('Total Pemesanan')
                    ->formatStateUsing(fn ($state): string => 'Rp '.number_format((float) $state, 0, ',', '.')),
                TextEntry::make('tanggal_pemesanan')
                    ->label('Waktu Pemesanan')
                    ->dateTime('d M Y, H:i'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_booking')
                    ->label('No')
                    ->rowIndex(),
                TextColumn::make('kode_booking')
                    ->label('Kode Pemesanan')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('user.nama')
                    ->label('Pengguna')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('schedule.route.nama_rute')
                    ->label('Rute')
                    ->placeholder('-'),
                TextColumn::make('schedule.tanggal_berangkat')
                    ->label('Keberangkatan')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('booking_details_count')
                    ->label('Kursi')
                    ->counts('bookingDetails')
                    ->alignCenter(),
                TextColumn::make('total_harga')
                    ->label('Total')
                    ->formatStateUsing(fn ($state): string => 'Rp '.number_format((float) $state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('status_booking')
                    ->label('Status')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'menunggu' => 'Menunggu',
                        'dikonfirmasi' => 'Dikonfirmasi',
                        'dibatalkan' => 'Dibatalkan',
                        default => (string) $state,
                    })
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'menunggu' => 'warning',
                        'dikonfirmasi' => 'success',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('tanggal_pemesanan')
                    ->label('Dipesan')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status_booking')
                    ->label('Status')
                    ->placeholder('Semua Status')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'dikonfirmasi' => 'Dikonfirmasi',
                        'dibatalkan' => 'Dibatalkan',
                    ])
                    ->native(false),
            ])
            ->filtersLayout(FiltersLayout::AboveContent)
            ->deferFilters(false)
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->iconButton()
                    ->tooltip('Lihat detail pemesanan')
                    ->modal()
                    ->modalHeading('Detail Pemesanan')
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('3xl')
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                Action::make('confirm')
                    ->label('Konfirmasi')
                    ->icon('heroicon-o-check-circle')
                    ->iconButton()
                    ->tooltip('Konfirmasi pemesanan')
                    ->color('success')
                    ->visible(fn (Booking $record): bool => $record->status_booking === 'menunggu')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pemesanan')
                    ->modalDescription('Pemesanan hanya dapat dikonfirmasi jika jadwal, kursi, dan pembayaran tercatat valid.')
                    ->modalSubmitActionLabel('Konfirmasi')
                    ->modalCancelActionLabel('Batal')
                    ->action(function (Booking $record, BookingStatusService $service): void {
                        $actor = auth()->user();

                        if (! $actor instanceof User) {
                            throw new AuthorizationException('Hanya admin aktif yang dapat mengubah status pemesanan.');
                        }

                        try {
                            $service->confirm($record, $actor);
                        } catch (DomainException $exception) {
                            Notification::make()
                                ->title('Pemesanan belum dapat dikonfirmasi')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title('Pemesanan berhasil dikonfirmasi')
                            ->success()
                            ->send();
                    })
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
                Action::make('cancel')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->iconButton()
                    ->tooltip('Batalkan pemesanan')
                    ->color('danger')
                    ->visible(fn (Booking $record): bool => $record->status_booking === 'menunggu')
                    ->requiresConfirmation()
                    ->modalHeading('Batalkan Pemesanan')
                    ->modalDescription('Pemesanan hanya dapat dibatalkan jika belum ada pembayaran tercatat.')
                    ->modalSubmitActionLabel('Batalkan')
                    ->modalCancelActionLabel('Kembali')
                    ->action(function (Booking $record, BookingStatusService $service): void {
                        $actor = auth()->user();

                        if (! $actor instanceof User) {
                            throw new AuthorizationException('Hanya admin aktif yang dapat mengubah status pemesanan.');
                        }

                        try {
                            $service->cancel($record, $actor);
                        } catch (DomainException $exception) {
                            Notification::make()
                                ->title('Pemesanan belum dapat dibatalkan')
                                ->body($exception->getMessage())
                                ->danger()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title('Pemesanan berhasil dibatalkan')
                            ->success()
                            ->send();
                    })
                    ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
            ])
            ->searchPlaceholder('Cari kode pemesanan atau nama pengguna...')
            ->filtersResetAction(fn (Action $action): Action => $action
                ->label('Reset')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->button()
                ->disabled(fn ($livewire): bool => ! $livewire->hasActiveTableFiltersOrSearch())
                ->action('resetTableFiltersAndSearch'))
            ->filtersResetActionPosition(FiltersResetActionPosition::Header)
            ->emptyStateHeading('Belum ada data pemesanan')
            ->emptyStateDescription('Pemesanan dari pengguna akan tampil di sini.')
            ->defaultSort('tanggal_pemesanan', 'desc')
            ->paginated(fn (): bool => Booking::query()->count() > 8)
            ->defaultPaginationPageOption(8)
            ->paginationPageOptions([8, 16, 25, 50]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with([
            'user:id_user,nama,email,no_hp',
            'schedule.bus:id_bus,nama_bus',
            'schedule.route:id_route,nama_rute,id_kota_asal,id_kota_tujuan',
            'schedule.route.originCity:id_city,nama_kota',
            'schedule.route.destinationCity:id_city,nama_kota',
            'bookingDetails.busSeat:id_seat,nomor_kursi,id_bus',
            'payments:id_payment,id_booking,metode_pembayaran,jumlah_bayar,status_pembayaran,waktu_bayar',
        ]);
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
            'index' => ManageBookings::route('/'),
        ];
    }
}
