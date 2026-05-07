<?php

require_once __DIR__ . '/bootstrap.php';

$propertyRepo = new PropertyRepository($conn);
$bookingRepo = new BookingRepository($conn);
$notificationRepo = new NotificationRepository($conn);

$properties = $propertyRepo->search([]);
$bookings = $bookingRepo->allRecent();
$notifications = $notificationRepo->latest();

JsonResponse::success([
    'services' => [
        'auth' => 'up',
        'property_search' => 'up',
        'booking' => 'up',
        'notifications' => 'up',
        'event_bus' => file_exists(__DIR__ . '/storage/events.log') ? 'active' : 'ready',
    ],
    'metrics' => [
        'property_count' => count($properties),
        'recent_bookings' => count($bookings),
        'recent_notifications' => count($notifications),
    ],
]);
