<?php

class NotificationService
{
    public function __construct(
        private NotificationRepository $notifications,
        private EventBus $eventBus
    ) {
    }

    public function broadcastReservation(?int $ownerId, int $propertyId, string $title, string $message): void
    {
        $this->notifications->create($ownerId, $propertyId, $title, $message);
        $this->eventBus->publish('reservation.created', [
            'owner_id' => $ownerId,
            'property_id' => $propertyId,
            'title' => $title,
            'message' => $message,
        ]);
    }

    public function latest(): array
    {
        return $this->notifications->latest();
    }
}
