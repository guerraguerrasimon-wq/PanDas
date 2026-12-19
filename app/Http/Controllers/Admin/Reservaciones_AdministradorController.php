<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mesa;
use App\Models\Reservacion;
use App\Services\ReservationAvailabilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class Reservaciones_AdministradorController extends Controller
{
    public function updateReservation(
        Request $request,
        int $reservation,
        ReservationAvailabilityService $availability
    ) {
        $validated = $request->validate([
            'mesa_id' => ['required', 'integer', 'exists:mesas,id'],
            'estado' => ['required', 'in:PENDIENTE,CONFIRMADA,RECHAZADA,CANCELADA,COMPLETADA'],
        ]);

        DB::transaction(function () use ($validated, $reservation, $availability) {
            $table = Mesa::query()->whereKey($validated['mesa_id'])->lockForUpdate()->firstOrFail();
            $booking = Reservacion::query()->whereKey($reservation)->lockForUpdate()->firstOrFail();
            $nextState = $validated['estado'];
            $allowedTransitions = [
                Reservacion::STATE_PENDING => [
                    Reservacion::STATE_PENDING,
                    Reservacion::STATE_CONFIRMED,
                    Reservacion::STATE_REJECTED,
                    Reservacion::STATE_CANCELLED,
                ],
                Reservacion::STATE_CONFIRMED => [
                    Reservacion::STATE_CONFIRMED,
                    Reservacion::STATE_CANCELLED,
                    Reservacion::STATE_COMPLETED,
                ],
                Reservacion::STATE_REJECTED => [Reservacion::STATE_REJECTED],
                Reservacion::STATE_CANCELLED => [Reservacion::STATE_CANCELLED],
                Reservacion::STATE_COMPLETED => [Reservacion::STATE_COMPLETED],
            ];

            if (! in_array($nextState, $allowedTransitions[$booking->estado] ?? [], true)) {
                throw ValidationException::withMessages(['estado' => 'No se permite esa transición de estado.']);
            }

            if (in_array($nextState, config('reservations.blocking_states'), true)) {
                if (! $table->activa || $table->capacidad < $booking->personas) {
                    throw ValidationException::withMessages(['mesa_id' => 'La mesa está inactiva o no tiene capacidad suficiente.']);
                }

                if ($availability->hasConflicts(
                    $table->id,
                    $booking->fecha->format('Y-m-d'),
                    substr($booking->hora, 0, 5),
                    $booking->duracion_minutos,
                    $booking->id
                )) {
                    throw ValidationException::withMessages(['mesa_id' => 'La mesa ya está asignada en ese horario.']);
                }
            }

            if ($nextState === Reservacion::STATE_COMPLETED && $booking->startsAt()->isFuture()) {
                throw ValidationException::withMessages(['estado' => 'No se puede completar una reservación futura.']);
            }

            $booking->update([
                'mesa_id' => $table->id,
                'estado' => $nextState,
            ]);
        }, 3);

        return back()->with('ok', 'La reservación fue actualizada.');
    }

    public function storeTable(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:40', 'unique:mesas,nombre'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        Mesa::query()->create($validated + ['activa' => true]);

        return back()->with('ok', 'La mesa fue creada.');
    }

    public function updateTableDetails(Request $request, int $table)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:40', Rule::unique('mesas', 'nombre')->ignore($table)],
            'capacidad' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        DB::transaction(function () use ($validated, $table) {
            $mesa = Mesa::query()->whereKey($table)->lockForUpdate()->firstOrFail();
            $tooSmall = $mesa->reservaciones()
                ->whereIn('estado', config('reservations.blocking_states'))
                ->where('personas', '>', $validated['capacidad'])
                ->whereDate('fecha', '>=', today())
                ->get(['fecha', 'hora'])
                ->contains(fn (Reservacion $reservation) => $reservation->startsAt()->isFuture());

            if ($tooSmall) {
                throw ValidationException::withMessages([
                    'capacidad' => 'No se puede reducir la capacidad por debajo de una reservación próxima.',
                ]);
            }

            $mesa->update([
                'nombre' => $validated['nombre'],
                'capacidad' => (int) $validated['capacidad'],
            ]);
        }, 3);

        return back()->with('ok', 'Los datos de la mesa fueron actualizados.');
    }

    public function updateTableStatus(Request $request, int $table)
    {
        $validated = $request->validate(['activa' => ['required', 'boolean']]);

        $updated = DB::transaction(function () use ($validated, $table) {
            $mesa = Mesa::query()->whereKey($table)->lockForUpdate()->firstOrFail();

            if (! $validated['activa']) {
                $hasFutureBookings = $mesa->reservaciones()
                    ->whereIn('estado', config('reservations.blocking_states'))
                    ->whereDate('fecha', '>=', today())
                    ->get(['fecha', 'hora'])
                    ->contains(fn (Reservacion $reservation) => $reservation->startsAt()->isFuture());

                if ($hasFutureBookings) {
                    throw ValidationException::withMessages([
                        'activa' => 'No se puede desactivar una mesa con reservaciones próximas.',
                    ]);
                }
            }

            $mesa->update(['activa' => (bool) $validated['activa']]);
            return $mesa->activa;
        }, 3);

        return back()->with('ok', $updated ? 'La mesa fue activada.' : 'La mesa fue desactivada.');
    }
}
