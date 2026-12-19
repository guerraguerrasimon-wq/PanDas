<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CustomerPaymentMethod;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function beginSetup(Request $request, PaymentGatewayManager $gateways): RedirectResponse
    {
        if (! $gateways->isConfigured()) {
            return back()->withErrors([
                'payment_methods' => 'No hay una pasarela de pago configurada. PANIA no solicita ni almacena datos completos de tarjetas.',
            ]);
        }

        $url = $gateways->gateway()->createCardSetupUrl(
            $request->user(),
            route('account.show', absolute: true),
        );

        return redirect()->away($url);
    }

    public function destroy(int $card, PaymentGatewayManager $gateways): RedirectResponse
    {
        $method = CustomerPaymentMethod::query()
            ->where('usuario_id', auth()->id())
            ->whereKey($card)
            ->firstOrFail();

        if (! $gateways->isConfigured() || $method->proveedor !== $gateways->provider()) {
            return back()->withErrors([
                'payment_methods' => 'No es posible eliminar este método sin la integración activa de su proveedor.',
            ]);
        }

        $gateways->gateway()->deleteStoredMethod($method);
        $method->update(['estado' => 'INACTIVO']);

        return back()->with('ok', 'El método de pago fue eliminado.');
    }
}
