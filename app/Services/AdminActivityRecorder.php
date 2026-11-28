<?php

namespace App\Services;

use App\Models\AdminActivity;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\City;
use App\Models\Payment;
use App\Models\Route;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AdminActivityRecorder
{
    /**
     * @param  array<string, mixed>  $before
     * @param  array<string, mixed>  $after
     */
    public function record(Model $subject, string $action, array $before, array $after): void
    {
        $actor = Auth::user();

        if (! $actor instanceof User || ! $actor->isActiveAdmin()) {
            return;
        }

        $attributes = $this->auditedAttributes($subject);
        $before = array_intersect_key($before, array_flip($attributes));
        $after = array_intersect_key($after, array_flip($attributes));
        $changedAttributes = array_unique([...array_keys($before), ...array_keys($after)]);
        $changes = ['before' => [], 'after' => []];

        foreach ($changedAttributes as $attribute) {
            $previousValue = $this->normalizeValue($subject, $attribute, $before[$attribute] ?? null);
            $currentValue = $this->normalizeValue($subject, $attribute, $after[$attribute] ?? null);

            if ($previousValue === $currentValue) {
                continue;
            }

            $changes['before'][$attribute] = $previousValue;
            $changes['after'][$attribute] = $currentValue;
        }

        if ($changes['before'] === [] && $changes['after'] === []) {
            return;
        }

        AdminActivity::query()->create([
            'user_id' => $actor->getKey(),
            'action' => $action,
            'subject_type' => class_basename($subject),
            'subject_id' => (string) $subject->getKey(),
            'subject_label' => $this->subjectLabel($subject),
            'changes' => $changes,
            'created_at' => now(),
        ]);
    }

    private function normalizeValue(Model $subject, string $attribute, mixed $value): mixed
    {
        $cast = $subject->getCasts()[$attribute] ?? null;

        if ($value !== null && in_array($cast, ['bool', 'boolean'], true)) {
            return (bool) $value;
        }

        return $value;
    }

    /**
     * @return array<string>
     */
    private function auditedAttributes(Model $subject): array
    {
        return match ($subject::class) {
            User::class => ['status_aktif'],
            Booking::class => ['status_booking'],
            BookingDetail::class => ['id_booking', 'id_seat', 'harga_satuan'],
            Payment::class => ['metode_pembayaran', 'jumlah_bayar', 'status_pembayaran', 'waktu_bayar'],
            Bus::class => ['nama_bus', 'nomor_polisi', 'kelas_bus', 'kapasitas', 'status_bus'],
            BusSeat::class => ['id_bus', 'nomor_kursi', 'tipe_kursi', 'status_aktif'],
            City::class => ['nama_kota', 'jenis_wilayah', 'provinsi'],
            Route::class => ['id_kota_asal', 'id_kota_tujuan', 'nama_rute', 'status_rute'],
            Schedule::class => ['id_bus', 'id_route', 'tanggal_berangkat', 'jam_berangkat', 'estimasi_tiba', 'harga', 'status_jadwal'],
            default => [],
        };
    }

    private function subjectLabel(Model $subject): string
    {
        return match ($subject::class) {
            User::class => 'Pengguna #'.$subject->getKey(),
            Booking::class => 'Pemesanan '.($subject->getAttribute('kode_booking') ?: '#'.$subject->getKey()),
            Bus::class => 'Bus '.($subject->getAttribute('nama_bus') ?: '#'.$subject->getKey()),
            BusSeat::class => 'Kursi '.($subject->getAttribute('nomor_kursi') ?: '#'.$subject->getKey()),
            City::class => 'Kota '.($subject->getAttribute('nama_kota') ?: '#'.$subject->getKey()),
            Route::class => 'Rute '.($subject->getAttribute('nama_rute') ?: '#'.$subject->getKey()),
            default => class_basename($subject).' #'.$subject->getKey(),
        };
    }
}
