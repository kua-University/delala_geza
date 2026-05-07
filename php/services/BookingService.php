<?php

class BookingService
{
    private array $strategies;

    public function __construct(
        private BookingRepository $bookings,
        private PropertyRepository $properties,
        private UserRepository $users,
        private NotificationService $notifications,
        PaymentGatewayStrategy ...$strategies
    ) {
        $this->strategies = [];
        foreach ($strategies as $strategy) {
            $this->strategies[$strategy->name()] = $strategy;
        }
    }

    public function reserve(array $actor, array $payload): array
    {
        $propertyId = (int) ($payload['property_id'] ?? 0);
        $idempotencyKey = trim((string) ($payload['idempotency_key'] ?? ''));
        $providerName = strtolower(trim((string) ($payload['payment_provider'] ?? 'telebirr')));

        if ($propertyId <= 0 || $idempotencyKey === '') {
            JsonResponse::error('Property and idempotency key are required.', 400);
        }

        $existing = $this->bookings->findByIdempotencyKey($idempotencyKey);
        if ($existing) {
            return [
                'booking' => $existing,
                'duplicate' => true,
                'payment' => [
                    'provider' => $existing['payment_provider'],
                    'status' => 'reused',
                    'reference' => $existing['idempotency_key'],
                ],
            ];
        }

        $property = $this->properties->findById($propertyId);
        if (!$property) {
            JsonResponse::error('Property not found.', 404);
        }

        if (!isset($this->strategies[$providerName])) {
            JsonResponse::error('Unsupported payment gateway selected.', 400);
        }

        $payment = $this->strategies[$providerName]->charge([
            'idempotency_key' => $idempotencyKey,
            'property_id' => $propertyId,
        ]);

        $booking = [
            'property_id' => $propertyId,
            'buyer_id' => $actor['role'] === 'buyer' ? $actor['id'] : null,
            'guest_name' => $actor['role'] === 'guest' ? $actor['name'] : null,
            'guest_email' => $actor['role'] === 'guest' ? $actor['email'] : null,
            'payment_provider' => $payment['provider'],
            'idempotency_key' => $idempotencyKey,
            'status' => $payment['status'],
        ];

        if (!$this->bookings->create($booking)) {
            JsonResponse::error('Reservation failed during booking persistence.', 500);
        }

        $owner = $this->users->findOwnerForProperty($propertyId);
        $viewer = $actor['name'] ?: 'A guest';
        $this->notifications->broadcastReservation(
            $owner ? (int) $owner['id'] : null,
            $propertyId,
            'New reservation interest',
            $viewer . ' started a reservation for ' . $property['property_type'] . ' in ' . $property['location'] . '.'
        );

        return [
            'booking' => $this->bookings->findByIdempotencyKey($idempotencyKey),
            'duplicate' => false,
            'payment' => $payment,
        ];
    }
}
