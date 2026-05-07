<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::start();
$user = SessionManager::requireRole(['seller']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponse::error('Invalid request', 405);
}

$input = json_decode((string) file_get_contents('php://input'), true);
$propertyId = (int) (($input['id'] ?? $_POST['id'] ?? 0));
if ($propertyId <= 0) {
    JsonResponse::error('Missing property ID.', 400);
}

$repository = new PropertyRepository($conn);
$property = $repository->findById($propertyId);
if ($property && (int) $property['user_id'] === (int) $user['id'] && !empty($property['image'])) {
    $path = dirname(__DIR__) . '/images/properties/' . $property['image'];
    if (file_exists($path)) {
        unlink($path);
    }
}

$service = new PropertyService($repository, new AuditLogRepository($conn));
$service->delete($propertyId, (int) $user['id']);

JsonResponse::success([
    'message' => 'Property deleted successfully.',
]);
