<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::start();

$rateLimiter = new RateLimiter();
$rateLimiter->enforce('search-ip-' . ($_SERVER['REMOTE_ADDR'] ?? 'local'), 100, 60);

$repository = new PropertyRepository($conn);
$service = new PropertyService($repository, new AuditLogRepository($conn));

$propertyId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($propertyId > 0) {
    $property = $repository->findById($propertyId);
    JsonResponse::send([
        'properties' => $property ? [$property] : [],
        'meta' => [
            'query_mode' => 'details',
            'cqrs_read_model' => 'property_search_view',
        ],
    ]);
}

$filters = [
    'keyword' => trim((string) ($_GET['keyword'] ?? '')),
    'location' => trim((string) ($_GET['location'] ?? 'All locations')),
    'min_price' => (int) ($_GET['min_price'] ?? 0),
    'max_price' => (int) ($_GET['max_price'] ?? 0),
    'transaction_type' => trim((string) ($_GET['transaction_type'] ?? 'All')),
    'property_type' => trim((string) ($_GET['property_type'] ?? 'All')),
];

$properties = $service->browse($filters);

JsonResponse::send([
    'properties' => $properties,
    'meta' => [
        'query_mode' => 'search',
        'cqrs_read_model' => 'property_search_view',
        'count' => count($properties),
    ],
]);
