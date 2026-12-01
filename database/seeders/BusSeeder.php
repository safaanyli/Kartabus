<?php

namespace Database\Seeders;

use App\Models\Bus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BusSeeder extends Seeder
{
    public const BUS_CATALOG = [
        [
            'nama_bus' => 'KARTABUS Ekonomi 01',
            'nomor_polisi' => 'R 1001 KT',
            'kelas_bus' => 'Ekonomi',
            'kapasitas' => 40,
            'fasilitas' => 'AC, reclining seat',
            'status_bus' => 'aktif',
        ],
        [
            'nama_bus' => 'KARTABUS Bisnis 02',
            'nomor_polisi' => 'R 1002 KT',
            'kelas_bus' => 'Bisnis',
            'kapasitas' => 40,
            'fasilitas' => 'AC, reclining seat, USB charger',
            'status_bus' => 'aktif',
        ],
        [
            'nama_bus' => 'KARTABUS Executive 03',
            'nomor_polisi' => 'R 1003 KT',
            'kelas_bus' => 'Executive',
            'kapasitas' => 40,
            'fasilitas' => 'AC, reclining seat, USB charger',
            'status_bus' => 'aktif',
        ],
        [
            'nama_bus' => 'KARTABUS Ekonomi 04',
            'nomor_polisi' => 'R 1004 KT',
            'kelas_bus' => 'Ekonomi',
            'kapasitas' => 40,
            'fasilitas' => 'AC, reclining seat',
            'status_bus' => 'aktif',
        ],
        [
            'nama_bus' => 'KARTABUS Bisnis 05',
            'nomor_polisi' => 'R 1005 KT',
            'kelas_bus' => 'Bisnis',
            'kapasitas' => 40,
            'fasilitas' => 'AC, reclining seat, USB charger',
            'status_bus' => 'aktif',
        ],
        [
            'nama_bus' => 'KARTABUS Executive 06',
            'nomor_polisi' => 'R 1006 KT',
            'kelas_bus' => 'Executive',
            'kapasitas' => 40,
            'fasilitas' => 'AC, reclining seat, USB charger',
            'status_bus' => 'aktif',
        ],
        [
            'nama_bus' => 'KARTABUS Ekonomi 07',
            'nomor_polisi' => 'R 1007 KT',
            'kelas_bus' => 'Ekonomi',
            'kapasitas' => 40,
            'fasilitas' => 'AC, reclining seat',
            'status_bus' => 'aktif',
        ],
        [
            'nama_bus' => 'KARTABUS Bisnis 08',
            'nomor_polisi' => 'R 1008 KT',
            'kelas_bus' => 'Bisnis',
            'kapasitas' => 40,
            'fasilitas' => 'AC, reclining seat, USB charger',
            'status_bus' => 'aktif',
        ],
        [
            'nama_bus' => 'KARTABUS Executive 09',
            'nomor_polisi' => 'R 1009 KT',
            'kelas_bus' => 'Executive',
            'kapasitas' => 40,
            'fasilitas' => 'AC, reclining seat, USB charger',
            'status_bus' => 'aktif',
        ],
        [
            'nama_bus' => 'KARTABUS Ekonomi 10',
            'nomor_polisi' => 'R 1010 KT',
            'kelas_bus' => 'Ekonomi',
            'kapasitas' => 40,
            'fasilitas' => 'AC, reclining seat',
            'status_bus' => 'aktif',
        ],
    ];

    private const MINIMUM_BUS_COUNT = 10;

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (self::BUS_CATALOG as $busAttributes) {
                if (Bus::query()->count() >= self::MINIMUM_BUS_COUNT) {
                    return;
                }

                Bus::query()->firstOrCreate(
                    ['nomor_polisi' => $busAttributes['nomor_polisi']],
                    $busAttributes,
                );
            }

            if (Bus::query()->count() < self::MINIMUM_BUS_COUNT) {
                throw new RuntimeException('BusSeeder could not ensure the minimum of 10 buses.');
            }
        });
    }
}
