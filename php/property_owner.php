<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::start();
$user = SessionManager::currentUser();

if (!$user) {
    JsonResponse::send(['error' => 'unauthorized'], 401);
}

$propertyId = (int) ($_GET['property_id'] ?? 0);
if ($propertyId <= 0) {
    JsonResponse::send(['error' => 'invalid_property'], 400);
}

$owner = (new UserRepository($conn))->findOwnerForProperty($propertyId);
if (!$owner) {
    JsonResponse::send(['error' => 'not_found'], 404);
}

JsonResponse::send([
    'name' => trim($owner['first_name'] . ' ' . $owner['last_name']),
    'email' => $owner['email'],
    'phone' => $owner['phone'],
]);
