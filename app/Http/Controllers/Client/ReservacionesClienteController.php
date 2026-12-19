<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Reservacion;
use App\Services\ReservationAvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class ReservacionesClienteController extends Controller
{
    public function availability(Request $request, ReservationAvailabilityService $availability): JsonResponse
    {
        if (! $this->schemaReady()) {
            return response()->json(['message' => 'El servicio de reservaciones no está configurado.'], 503);
        }

        $validated = $request->validate([
            'fecha' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'personas' => ['required', 'integer', 'min:1', 'max:'.config('reservations.max_party_size')],
        ]);

        return response()->json([
            'slots' => $availability->slots($validated['fecha'], (int) $validated['personas']),
            'duration_minutes' => (int) config('reservations.duration_minutes'),
        ]);
    }

    public function store(Request $request, ReservationAvailabilityService $availability): RedirectResponse
    {
        if (! $this->schemaReady()) {
            return back()->withInput()->withErrors(['reserva' => 'El servicio de reservaciones aún no está configurado.']);
        }

        $validated = $request->validate([
            'fecha' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'hora' => ['required', 'date_format:H:i'],
            'personas' => ['required', 'integer', 'min:1', 'max:'.config('reservations.max_party_size')],
            'notas' => ['nullable', 'string', 'max:255'],
        ]);

        if (! $availability->isValidSlot($validated['fecha'], $validated['hora'])) {
            throw ValidationException::withMessages(['hora' => 'El horario seleccionado no está disponible.']);
        }

        $reservation = DB::transaction(function () use ($validated, $availability) {
            $table = $availability->claimAvailableTable(
                $validated['fecha'],
                $validated['hora'],
                (int) $validated['personas']
            );

            if (! $table) {
                throw ValidationException::withMessages(['hora' => 'Ese horario acaba de ocuparse. Elige otro.']);
            }

            return Reservacion::query()->create([
                'usuario_id' => auth()->id(),
                'mesa_id' => $table->id,
                'fecha' => $validated['fecha'],
                'hora' => $validated['hora'],
                'duracion_minutos' => (int) config('reservations.duration_minutes'),
                'personas' => (int) $validated['personas'],
                'estado' => Reservacion::STATE_PENDING,
                'notas' => $validated['notas'] ?? null,
            ]);
        }, 3);

        return redirect()->route('reservations.index')
            ->with('ok', 'Tu solicitud quedó registrada y está pendiente de confirmación.');
    }

    public function cancel(Reservacion $reservation): RedirectResponse
    {
        if (! $this->schemaReady()) {
            return back()->withErrors(['reserva' => 'El servicio de reservaciones aún no está configurado.']);
        }

        abort_unless((int) $reservation->usuario_id === (int) auth()->id(), 404);

        if (! $reservation->canBeCancelled()) {
            return back()->withErrors(['reserva' => 'Esta reservación ya no se puede cancelar.']);
        }

        $updated = DB::transaction(function () use ($reservation) {
            $locked = Reservacion::query()->whereKey($reservation->id)->lockForUpdate()->firstOrFail();
            if (! $locked->canBeCancelled()) {
                return false;
            }

            $locked->update(['estado' => Reservacion::STATE_CANCELLED]);
            return true;
        }, 3);

        return $updated
            ? back()->with('ok', 'La reservación fue cancelada.')
            : back()->withErrors(['reserva' => 'Esta reservación ya no se puede cancelar.']);
    }

    private function schemaReady(): bool
    {
        return Schema::hasTable('reservaciones') && Schema::hasTable('mesas');
    }
}
