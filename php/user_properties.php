<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::start();
$user = SessionManager::requireRole(['seller']);

$properties = (new PropertyRepository($conn))->findByUserId((int) $user['id']);

JsonResponse::success([
    'properties' => $properties,
]);
