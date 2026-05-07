<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::logout();
JsonResponse::success([
    'message' => 'Logged out successfully.',
]);
