<?php

namespace App\Filament\Services;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\User;
use DomainException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class BookingStatusService
{
    public function confirm(Booking $booking, User $actor): void
    {
        $this->authorize($actor);

        DB::transaction(function () use ($booking): void {
            $currentBooking = Booking::query()
                ->lockForUpdate()
                ->findOrFail($booking->getKey());

            if ($currentBooking->status_booking !== 'menunggu') {
                throw new DomainException('Hanya pemesanan yang menunggu yang dapat dikonfirmasi.');
            }

            $schedule = $currentBooking->schedule()
                ->with('bus')
                ->lockForUpdate()
                ->firstOrFail();

            if ($schedule->status_jadwal !== 'aktif') {
                throw new DomainException('Jadwal tidak aktif sehingga pemesanan tidak dapat dikonfirmasi.');
            }

            $departureAt = Carbon::parse($schedule->tanggal_berangkat->toDateString().' '.$schedule->jam_berangkat);

            if (! $departureAt->isFuture()) {
                throw new DomainException('Jadwal keberangkatan yang sudah lewat tidak dapat dikonfirmasi.');
            }

            $bookingDetails = $currentBooking->bookingDetails()
                ->with('busSeat')
                ->get();

            if ($bookingDetails->isEmpty()) {
                throw new DomainException('Pemesanan belum memiliki kursi yang dipilih.');
            }

            if ($bookingDetails->count() > $schedule->bus->kapasitas) {
                throw new DomainException('Jumlah kursi pemesanan melebihi kapasitas bus.');
            }

            foreach ($bookingDetails as $detail) {
                if ($detail->busSeat?->id_bus !== $schedule->id_bus) {
                    throw new DomainException('Kursi pemesanan tidak sesuai dengan bus pada jadwal.');
                }
            }

            $seatIds = $bookingDetails->pluck('id_seat');
            $alreadyReserved = BookingDetail::query()
                ->whereIn('id_seat', $seatIds)
                ->whereHas('booking', fn ($query) => $query
                    ->where('id_schedule', $schedule->id_schedule)
                    ->where('id_booking', '!=', $currentBooking->id_booking)
                    ->where('status_booking', '!=', 'dibatalkan'))
                ->exists();

            if ($alreadyReserved) {
                throw new DomainException('Salah satu kursi sudah tercatat pada pemesanan aktif lain.');
            }

            DB::table('booking_seat_reservations')->insertOrIgnore(
                $seatIds
                    ->map(fn (int $seatId): array => [
                        'id_schedule' => $schedule->id_schedule,
                        'id_seat' => $seatId,
                        'id_booking' => $currentBooking->id_booking,
                    ])
                    ->all(),
            );

            $reservationConflict = DB::table('booking_seat_reservations')
                ->where('id_schedule', $schedule->id_schedule)
                ->whereIn('id_seat', $seatIds)
                ->where('id_booking', '!=', $currentBooking->id_booking)
                ->exists();

            if ($reservationConflict) {
                throw new DomainException('Salah satu kursi baru saja dipesan oleh transaksi lain.');
            }

            $totalInMinorUnits = $this->amountInMinorUnits((string) $currentBooking->total_harga);
            $paidInMinorUnits = $this->paidAmountInMinorUnits($currentBooking);

            if ($totalInMinorUnits <= 0 || $paidInMinorUnits < $totalInMinorUnits) {
                throw new DomainException('Pemesanan hanya dapat dikonfirmasi setelah pembayaran tercatat penuh.');
            }

            $currentBooking->update(['status_booking' => 'dikonfirmasi']);
        });
    }

    public function cancel(Booking $booking, User $actor): void
    {
        $this->authorize($actor);

        DB::transaction(function () use ($booking): void {
            $currentBooking = Booking::query()
                ->lockForUpdate()
                ->findOrFail($booking->getKey());

            if ($currentBooking->status_booking !== 'menunggu') {
                throw new DomainException('Hanya pemesanan yang menunggu yang dapat dibatalkan dari panel ini.');
            }

            if ($this->paidAmountInMinorUnits($currentBooking) > 0) {
                throw new DomainException('Pembayaran telah tercatat. Pembatalan menunggu alur pengembalian dana.');
            }

            $currentBooking->update(['status_booking' => 'dibatalkan']);

            DB::table('booking_seat_reservations')
                ->where('id_booking', $currentBooking->id_booking)
                ->delete();
        });
    }

    private function authorize(User $actor): void
    {
        if (! $actor->isActiveAdmin()) {
            throw new AuthorizationException('Hanya admin aktif yang dapat mengubah status pemesanan.');
        }
    }

    private function paidAmountInMinorUnits(Booking $booking): int
    {
        return $booking->payments()
            ->whereNotNull('waktu_bayar')
            ->get(['jumlah_bayar'])
            ->sum(fn ($payment): int => $this->amountInMinorUnits((string) $payment->jumlah_bayar));
    }

    private function amountInMinorUnits(string $amount): int
    {
        if (! preg_match('/^\d+(?:\.\d{1,2})?$/D', $amount)) {
            throw new DomainException('Nilai pembayaran tidak valid.');
        }

        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');

        return ((int) $whole * 100) + (int) str_pad($fraction, 2, '0');
    }
}
