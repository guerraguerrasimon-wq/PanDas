<?php

namespace App\Contracts\Payments;

use App\Models\CustomerPaymentMethod;
use App\Models\OrderPayment;
use App\Models\User;
use App\ValueObjects\Payments\VerifiedPayment;
use Illuminate\Http\Request;

interface PaymentGateway
{
    public function createCheckoutUrl(OrderPayment $payment, User $user, string $returnUrl): string;

    public function createCardSetupUrl(User $user, string $returnUrl): string;

    public function verifyWebhook(Request $request): VerifiedPayment;

    public function fetchPayment(string $providerReference): VerifiedPayment;

    public function deleteStoredMethod(CustomerPaymentMethod $method): void;
}
