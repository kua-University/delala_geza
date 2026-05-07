<?php

class ChapaPaymentStrategy implements PaymentGatewayStrategy
{
    public function name(): string
    {
        return 'chapa';
    }

    public function charge(array $payload): array
    {
        return [
            'provider' => $this->name(),
            'status' => 'approved',
            'reference' => 'CH-' . strtoupper(substr(sha1($payload['idempotency_key']), 0, 10)),
        ];
    }
}
