<?php

namespace App\Services;

use App\Models\Mesa;
use App\Models\Reservacion;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReservationAvailabilityService
{
    public function slots(string $date, int $people): array
    {
        $day = Carbon::parse($date, config('app.timezone'))->startOfDay();
        $opening = Carbon::parse($date.' '.config('reservations.opens_at'), config('app.timezone'));
        $closing = Carbon::parse($date.' '.config('reservations.closes_at'), config('app.timezone'));
        $duration = (int) config('reservations.duration_minutes');
        $interval = (int) config('reservations.slot_interval_minutes');
        $tables = Mesa::query()
            ->where('activa', true)
            ->where('capacidad', '>=', $people)
            ->orderBy('capacidad')
            ->get(['id', 'capacidad']);

        if ($duration < 1 || $interval < 1 || $opening->gte($closing) || $day->lt(today())) {
            return [];
        }

        $busy = $this->reservationsForDate($date);
        $slots = [];

        for ($start = $opening->copy(); $start->copy()->addMinutes($duration)->lte($closing); $start->addMinutes($interval)) {
            if ($start->lte(now(config('app.timezone'))) && $day->isToday()) {
                continue;
            }

            $availableTables = $tables->filter(
                fn (Mesa $table) => ! $this->overlapsAny($busy->where('mesa_id', $table->id), $start, $duration)
            )->count();

            $slots[] = [
                'time' => $start->format('H:i'),
                'available' => $availableTables > 0,
            ];
        }

        return $slots;
    }

    public function claimAvailableTable(string $date, string $time, int $people, ?int $exceptReservationId = null): ?Mesa
    {
        $start = Carbon::parse($date.' '.$time, config('app.timezone'));
        $duration = (int) config('reservations.duration_minutes');
        $tables = Mesa::query()
            ->where('activa', true)
            ->where('capacidad', '>=', $people)
            ->orderBy('capacidad')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $busy = $this->reservationsForDate($date, true, $exceptReservationId);

        foreach ($tables as $table) {
            if (! $this->overlapsAny($busy->where('mesa_id', $table->id), $start, $duration)) {
                return $table;
            }
        }

        return null;
    }

    public function hasConflicts(
        int $tableId,
        string $date,
        string $time,
        int $duration,
        ?int $exceptReservationId = null
    ): bool {
        $start = Carbon::parse($date.' '.$time, config('app.timezone'));
        $busy = $this->reservationsForDate($date, true, $exceptReservationId)
            ->where('mesa_id', $tableId);

        return $this->overlapsAny($busy, $start, $duration);
    }

    public function isValidSlot(string $date, string $time): bool
    {
        $opening = Carbon::parse($date.' '.config('reservations.opens_at'), config('app.timezone'));
        $closing = Carbon::parse($date.' '.config('reservations.closes_at'), config('app.timezone'));
        $start = Carbon::parse($date.' '.$time, config('app.timezone'));
        $interval = (int) config('reservations.slot_interval_minutes');
        $duration = (int) config('reservations.duration_minutes');

        if (
            $interval < 1
            || $duration < 1
            || $start->lt($opening)
            || $start->copy()->addMinutes($duration)->gt($closing)
            || ($start->isToday() && $start->lte(now(config('app.timezone'))))
        ) {
            return false;
        }

        return (($start->hour * 60 + $start->minute) - ($opening->hour * 60 + $opening->minute)) % $interval === 0;
    }

    private function reservationsForDate(string $date, bool $lock = false, ?int $exceptId = null): Collection
    {
        $query = Reservacion::query()
            ->whereDate('fecha', $date)
            ->whereIn('estado', config('reservations.blocking_states'));

        if ($exceptId !== null) {
            $query->where('id', '!=', $exceptId);
        }

        if ($lock && DB::transactionLevel() > 0) {
            $query->lockForUpdate();
        }

        return $query->get(['id', 'mesa_id', 'hora', 'duracion_minutos']);
    }

    private function overlapsAny(iterable $reservations, Carbon $start, int $duration): bool
    {
        $end = $start->copy()->addMinutes($duration);

        foreach ($reservations as $reservation) {
            $existingStart = Carbon::parse($start->format('Y-m-d').' '.$reservation->hora, config('app.timezone'));
            $existingEnd = $existingStart->copy()->addMinutes((int) $reservation->duracion_minutos);

            if ($start->lt($existingEnd) && $existingStart->lt($end)) {
                return true;
            }
        }

        return false;
    }
}
