<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::start();
$user = SessionManager::currentUser();
if (!$user) {
    JsonResponse::error('Please login or continue as guest first.', 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponse::error('Invalid request', 405);
}

$input = json_decode((string) file_get_contents('php://input'), true);
$payload = is_array($input) ? $input : $_POST;

$bookingService = new BookingService(
    new BookingRepository($conn),
    new PropertyRepository($conn),
    new UserRepository($conn),
    new NotificationService(new NotificationRepository($conn), new EventBus()),
    new TelebirrPaymentStrategy(),
    new ChapaPaymentStrategy()
);

$reservation = $bookingService->reserve($user, $payload);

JsonResponse::success([
    'message' => $reservation['duplicate']
        ? 'Duplicate tap safely ignored. Existing reservation reused.'
        : 'Reservation created successfully.',
    'reservation' => $reservation,
]);
