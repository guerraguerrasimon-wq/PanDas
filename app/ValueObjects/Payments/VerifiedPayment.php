<?php

namespace App\ValueObjects\Payments;

final readonly class VerifiedPayment
{
    public function __construct(
        public string $providerReference,
        public PaymentStatus $status,
        public int $amountMinor,
        public string $currency,
        public ?string $idempotencyKey = null,
        public ?string $eventId = null,
    ) {
        if ($amountMinor < 0) {
            throw new \InvalidArgumentException('Payment amounts cannot be negative.');
        }
    }
}
