<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_seat_reservations', function (Blueprint $table) {
            $table->unsignedInteger('id_schedule');
            $table->unsignedInteger('id_seat');
            $table->unsignedInteger('id_booking');
            $table->primary(['id_schedule', 'id_seat']);
            $table->index('id_booking');
            $table->foreign('id_schedule')
                ->references('id_schedule')
                ->on('schedules')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreign('id_seat')
                ->references('id_seat')
                ->on('bus_seats')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreign('id_booking')
                ->references('id_booking')
                ->on('bookings')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });

        DB::table('booking_details')
            ->join('bookings', 'bookings.id_booking', '=', 'booking_details.id_booking')
            ->where('bookings.status_booking', '!=', 'dibatalkan')
            ->select([
                'bookings.id_schedule',
                'booking_details.id_seat',
                'booking_details.id_booking',
                'booking_details.id_detail',
            ])
            ->orderBy('booking_details.id_detail')
            ->chunkById(500, function ($details): void {
                DB::table('booking_seat_reservations')->insertOrIgnore(
                    $details
                        ->map(fn ($detail): array => [
                            'id_schedule' => $detail->id_schedule,
                            'id_seat' => $detail->id_seat,
                            'id_booking' => $detail->id_booking,
                        ])
                        ->all(),
                );
            }, 'booking_details.id_detail', 'id_detail');
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_seat_reservations');
    }
};
