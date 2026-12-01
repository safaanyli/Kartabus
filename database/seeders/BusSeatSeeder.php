<?php

namespace Database\Seeders;

use App\Models\Bus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BusSeatSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $buses = Bus::query()
                ->orderBy('id_bus')
                ->lockForUpdate()
                ->get();

            if ($buses->isEmpty()) {
                throw new RuntimeException('BusSeatSeeder requires at least one bus.');
            }

            foreach ($buses as $bus) {
                $capacity = (int) $bus->kapasitas;
                $seatCount = $bus->busSeats()->count();

                if ($capacity < 1) {
                    throw new RuntimeException("Bus {$bus->id_bus} has an invalid capacity.");
                }

                if ($seatCount > $capacity) {
                    throw new RuntimeException(
                        "Bus {$bus->id_bus} has more seats than its capacity; no seats were added."
                    );
                }
            }

            foreach ($buses as $bus) {
                $existingNumbers = array_fill_keys(
                    $bus->busSeats()->pluck('nomor_kursi')->all(),
                    true,
                );
                $seatCount = count($existingNumbers);
                $seatType = in_array($bus->kelas_bus, ['Ekonomi', 'Bisnis', 'Executive'], true)
                    ? $bus->kelas_bus
                    : 'Ekonomi';
                $index = 0;

                while ($seatCount < (int) $bus->kapasitas) {
                    $seatNumber = $this->seatNumber($index++);

                    if (isset($existingNumbers[$seatNumber])) {
                        continue;
                    }

                    $seat = $bus->busSeats()->firstOrCreate(
                        ['nomor_kursi' => $seatNumber],
                        [
                            'tipe_kursi' => $seatType,
                            'status_aktif' => true,
                        ],
                    );

                    $existingNumbers[$seatNumber] = true;
                    $seatCount = $seat->wasRecentlyCreated
                        ? $seatCount + 1
                        : $bus->busSeats()->count();
                }
            }
        });
    }

    private function seatNumber(int $index): string
    {
        $letters = ['A', 'B', 'C', 'D'];
        $row = intdiv($index, count($letters)) + 1;

        return $row.$letters[$index % count($letters)];
    }
}
