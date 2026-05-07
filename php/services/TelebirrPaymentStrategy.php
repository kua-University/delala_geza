<?php

class TelebirrPaymentStrategy implements PaymentGatewayStrategy
{
    public function name(): string
    {
        return 'telebirr';
    }

    public function charge(array $payload): array
    {
        return [
            'provider' => $this->name(),
            'status' => 'approved',
            'reference' => 'TB-' . strtoupper(substr(md5($payload['idempotency_key']), 0, 10)),
        ];
    }
}
