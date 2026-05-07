<?php

require_once __DIR__ . '/bootstrap.php';

$service = new NotificationService(new NotificationRepository($conn), new EventBus());

JsonResponse::success([
    'notifications' => $service->latest(),
]);
