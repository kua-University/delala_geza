<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::start();
$user = SessionManager::requireRole(['seller']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponse::error('Invalid request', 405);
}

$uploader = new FileUploadService();
$image = $uploader->store($_FILES['image'] ?? []);

$payload = [
    'property_type' => trim((string) ($_POST['property_type'] ?? '')),
    'transaction_type' => trim((string) ($_POST['transaction_type'] ?? '')),
    'price' => (int) ($_POST['price'] ?? 0),
    'location' => trim((string) ($_POST['location'] ?? '')),
    'size' => (int) ($_POST['size'] ?? 0),
    'rooms' => (int) ($_POST['rooms'] ?? 0),
    'movein_date' => trim((string) ($_POST['movein'] ?? '')),
    'image' => $image,
];

$service = new PropertyService(new PropertyRepository($conn), new AuditLogRepository($conn));
$service->create((int) $user['id'], $payload);

JsonResponse::success([
    'message' => 'Property listed successfully.',
]);
