<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponse::error('Method not allowed', 405);
}

$input = json_decode((string) file_get_contents('php://input'), true);
$payload = is_array($input) ? $input : $_POST;

$mode = strtolower(trim((string) ($payload['mode'] ?? 'login')));
$authService = new AuthService(new UserRepository($conn), new RateLimiter());

if ($mode === 'guest') {
    $user = $authService->loginGuest(trim((string) ($payload['guest_name'] ?? 'Guest Explorer')));
    JsonResponse::success([
        'message' => 'Guest session started.',
        'user' => $user,
    ]);
}

$email = trim((string) ($payload['email'] ?? ''));
$password = (string) ($payload['password'] ?? '');
$role = strtolower(trim((string) ($payload['role'] ?? '')));

if ($email === '' || $password === '' || $role === '') {
    JsonResponse::error('Email, password, and role are required.', 400);
}

$user = $authService->login($email, $password, $role);

JsonResponse::success([
    'message' => 'Login successful',
    'user' => $user,
]);
