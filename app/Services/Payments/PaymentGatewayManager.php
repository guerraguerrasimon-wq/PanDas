<?php

namespace App\Services\Payments;

use App\Contracts\Payments\PaymentGateway;
use LogicException;

class PaymentGatewayManager
{
    public function provider(): string
    {
        return (string) config('payments.driver', 'none');
    }

    public function isConfigured(): bool
    {
        $provider = $this->provider();
        $configuration = config("payments.providers.{$provider}");
        $adapter = is_array($configuration) ? ($configuration['adapter'] ?? null) : null;
        $credentials = is_array($configuration) ? ($configuration['credentials'] ?? []) : [];

        if (! is_string($adapter) || ! class_exists($adapter) || ! is_array($credentials)) {
            return false;
        }

        foreach ($credentials as $credential) {
            if (! is_string($credential) || trim($credential) === '') {
                return false;
            }
        }

        return app($adapter) instanceof PaymentGateway;
    }

    public function gateway(): PaymentGateway
    {
        if (! $this->isConfigured()) {
            throw new LogicException('A supported payment provider and its credentials are not configured.');
        }

        $adapter = config('payments.providers.'.$this->provider().'.adapter');

        return app($adapter);
    }
}
