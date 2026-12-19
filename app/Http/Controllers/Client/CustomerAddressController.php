<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CustomerAddress;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerAddressController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alias' => ['required', 'string', 'max:40'],
            'ciudad' => ['required', 'string', 'max:60'],
            'direccion' => ['required', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:120'],
        ]);

        DB::transaction(function () use ($validated) {
            User::query()->whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $principal = ! CustomerAddress::query()->where('usuario_id', auth()->id())->exists();

            CustomerAddress::query()->create($validated + [
                'usuario_id' => auth()->id(),
                'principal' => $principal,
            ]);
        }, 3);

        return back()->with('ok', 'La dirección fue guardada.');
    }

    public function update(Request $request, int $address): RedirectResponse
    {
        $validated = $request->validate([
            'alias' => ['required', 'string', 'max:40'],
            'ciudad' => ['required', 'string', 'max:60'],
            'direccion' => ['required', 'string', 'max:255'],
            'referencia' => ['nullable', 'string', 'max:120'],
        ]);

        CustomerAddress::query()
            ->where('usuario_id', auth()->id())
            ->whereKey($address)
            ->firstOrFail()
            ->update($validated);

        return back()->with('ok', 'La dirección fue actualizada.');
    }

    public function makePrimary(int $address): RedirectResponse
    {
        DB::transaction(function () use ($address) {
            User::query()->whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $target = CustomerAddress::query()
                ->where('usuario_id', auth()->id())
                ->whereKey($address)
                ->lockForUpdate()
                ->firstOrFail();

            CustomerAddress::query()->where('usuario_id', auth()->id())->update(['principal' => false]);
            $target->update(['principal' => true]);
        }, 3);

        return back()->with('ok', 'La dirección principal fue actualizada.');
    }

    public function destroy(int $address): RedirectResponse
    {
        DB::transaction(function () use ($address) {
            User::query()->whereKey(auth()->id())->lockForUpdate()->firstOrFail();
            $target = CustomerAddress::query()
                ->where('usuario_id', auth()->id())
                ->whereKey($address)
                ->lockForUpdate()
                ->firstOrFail();
            $wasPrimary = $target->principal;
            $target->delete();

            if ($wasPrimary) {
                CustomerAddress::query()
                    ->where('usuario_id', auth()->id())
                    ->orderBy('id')
                    ->first()
                    ?->update(['principal' => true]);
            }
        }, 3);

        return back()->with('ok', 'La dirección fue eliminada.');
    }
}
