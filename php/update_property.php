<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::start();
$user = SessionManager::requireRole(['seller']);

$repository = new PropertyRepository($conn);
$service = new PropertyService($repository, new AuditLogRepository($conn));

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $propertyId = (int) ($_GET['id'] ?? 0);
    if ($propertyId <= 0) {
        JsonResponse::error('Missing property ID', 400);
    }

    $property = $repository->findById($propertyId);
    if (!$property || (int) $property['user_id'] !== (int) $user['id']) {
        JsonResponse::error('Property not found', 404);
    }

    JsonResponse::success([
        'property' => $property,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $propertyId = (int) ($_POST['id'] ?? 0);
    if ($propertyId <= 0) {
        JsonResponse::error('Missing property ID', 400);
    }

    $payload = [
        'property_type' => trim((string) ($_POST['property_type'] ?? '')),
        'transaction_type' => trim((string) ($_POST['transaction_type'] ?? '')),
        'price' => (int) ($_POST['price'] ?? 0),
        'location' => trim((string) ($_POST['location'] ?? '')),
        'size' => (int) ($_POST['size'] ?? 0),
        'rooms' => (int) ($_POST['rooms'] ?? 0),
        'movein_date' => trim((string) ($_POST['movein'] ?? '')),
        'image' => '',
    ];

    if (!empty($_FILES['image']['name'])) {
        $payload['image'] = (new FileUploadService())->store($_FILES['image']);
    }

    $service->update($propertyId, (int) $user['id'], $payload);

    JsonResponse::success([
        'message' => 'Property updated successfully.',
    ]);
}

JsonResponse::error('Invalid request', 405);
