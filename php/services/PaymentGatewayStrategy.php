<?php

interface PaymentGatewayStrategy
{
    public function name(): string;

    public function charge(array $payload): array;
}
