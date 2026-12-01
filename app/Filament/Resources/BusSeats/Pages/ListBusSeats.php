<?php

namespace App\Filament\Resources\BusSeats\Pages;

use App\Filament\Resources\BusSeats\BusSeatResource;
use App\Filament\Resources\Concerns\ResetsTableFiltersAndSearch;
use App\Models\BookingDetail;
use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\Schedule;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class ListBusSeats extends ListRecords
{
    use ResetsTableFiltersAndSearch;

    protected string $view = 'filament.resources.bus-seats.pages.list-bus-seats';

    protected static string $resource = BusSeatResource::class;

    protected static ?string $title = 'Data Kursi';

    protected static ?string $breadcrumb = 'Data Kursi';

    protected ?string $subheading = 'Kelola kursi tiap armada bus.';

    public ?int $selectedBusId = null;

    public ?int $selectedScheduleId = null;

    public function mount(): void
    {
        parent::mount();

        $this->selectedBusId = Bus::query()
            ->orderBy('nama_bus')
            ->value('id_bus');

        $this->selectFirstScheduleForSelectedBus();
    }

    public function updatedSelectedBusId(): void
    {
        $this->selectFirstScheduleForSelectedBus();
        $this->resetPage();
    }

    public function updatedSelectedScheduleId(): void
    {
        if (! $this->getSelectedSchedule()) {
            $this->selectFirstScheduleForSelectedBus();
        }
    }

    protected function getTableQuery(): Builder|Relation|null
    {
        $query = parent::getTableQuery();
        $schedule = $this->getSelectedSchedule();

        if ($query instanceof Builder && $schedule) {
            $query->withExists([
                'bookingDetails as is_booked_for_selected_schedule' => fn (Builder $detailsQuery): Builder => $detailsQuery
                    ->forNonCancelledSchedule($schedule->id_schedule),
            ]);
        }

        return $query;
    }

    protected function getViewData(): array
    {
        $buses = Bus::query()
            ->orderBy('nama_bus')
            ->get(['id_bus', 'nama_bus']);
        $selectedBus = $buses->firstWhere('id_bus', $this->selectedBusId);
        $schedules = $selectedBus
            ? $selectedBus->schedules()
                ->with('route:id_route,nama_rute')
                ->orderBy('tanggal_berangkat')
                ->orderBy('jam_berangkat')
                ->get()
            : collect();
        $selectedSchedule = $schedules->firstWhere('id_schedule', $this->selectedScheduleId);
        $seats = $selectedBus
            ? $selectedBus->busSeats()->orderBy('nomor_kursi')->get()
            : collect();
        $bookedSeatIds = $selectedSchedule
            ? BookingDetail::query()
                ->forNonCancelledSchedule($selectedSchedule->id_schedule)
                ->whereIn('id_seat', $seats->pluck('id_seat'))
                ->pluck('id_seat')
                ->all()
            : [];
        $seatRows = $seats
            ->groupBy(function (BusSeat $seat): string {
                return preg_match('/^(\d+)[A-Z]+$/i', trim($seat->nomor_kursi), $matches)
                    ? $matches[1]
                    : 'Lainnya';
            })
            ->sortKeys(SORT_NATURAL | SORT_FLAG_CASE)
            ->map(function ($rowSeats, string $rowNumber) {
                $rowSeats = $rowSeats->sortBy('nomor_kursi', SORT_NATURAL | SORT_FLAG_CASE);

                if ($rowNumber === 'Lainnya') {
                    return $rowSeats->take(2)
                        ->concat([null])
                        ->concat($rowSeats->skip(2))
                        ->values();
                }

                $leftSeats = $rowSeats->filter(
                    fn (BusSeat $seat): bool => preg_match('/^\d+[AB]$/i', trim($seat->nomor_kursi)) === 1,
                );

                return $leftSeats
                    ->concat([null])
                    ->concat($rowSeats->reject(
                        fn (BusSeat $seat): bool => preg_match('/^\d+[AB]$/i', trim($seat->nomor_kursi)) === 1,
                    ))
                    ->values();
            });

        return [
            'buses' => $buses,
            'schedules' => $schedules,
            'selectedBus' => $selectedBus,
            'selectedSchedule' => $selectedSchedule,
            'seatRows' => $seatRows,
            'bookedSeatIds' => $bookedSeatIds,
        ];
    }

    private function selectFirstScheduleForSelectedBus(): void
    {
        $this->selectedScheduleId = $this->getSchedulesForSelectedBus()
            ->value('id_schedule');
    }

    private function getSchedulesForSelectedBus(): Builder
    {
        return Schedule::query()
            ->where('id_bus', $this->selectedBusId)
            ->orderBy('tanggal_berangkat')
            ->orderBy('jam_berangkat');
    }

    private function getSelectedSchedule(): ?Schedule
    {
        if (! $this->selectedBusId || ! $this->selectedScheduleId) {
            return null;
        }

        return Schedule::query()
            ->where('id_bus', $this->selectedBusId)
            ->find($this->selectedScheduleId);
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Kursi')
                ->icon('heroicon-o-plus')
                ->modal()
                ->modalHeading('Tambah Kursi')
                ->modalWidth('2xl')
                ->modalSubmitActionLabel('Simpan')
                ->modalCancelActionLabel('Batal')
                ->createAnother(false)
                ->extraModalWindowAttributes(['class' => 'kartabus-admin-modal']),
        ];
    }
}
