<?php

require_once __DIR__ . '/bootstrap.php';

SessionManager::start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    JsonResponse::error('Method not allowed', 405);
}

$input = json_decode((string) file_get_contents('php://input'), true);
$payload = is_array($input) ? $input : $_POST;

$firstName = trim((string) ($payload['fname'] ?? ''));
$lastName = trim((string) ($payload['lname'] ?? ''));
$email = trim((string) ($payload['email'] ?? ''));
$phone = trim((string) ($payload['phone'] ?? ''));
$role = strtolower(trim((string) ($payload['profile'] ?? '')));
$password = (string) ($payload['password'] ?? '');
$confirm = (string) ($payload['confirm'] ?? '');

if ($firstName === '' || $lastName === '' || $email === '' || $phone === '' || $role === '' || $password === '') {
    JsonResponse::error('All signup fields are required.', 400);
}

if ($password !== $confirm) {
    JsonResponse::error('Passwords do not match.', 400);
}

if (!in_array($role, ['buyer', 'seller'], true)) {
    JsonResponse::error('Choose buyer or seller during signup.', 400);
}

$authService = new AuthService(new UserRepository($conn), new RateLimiter());
$authService->signup([
    'first_name' => $firstName,
    'last_name' => $lastName,
    'email' => $email,
    'phone' => $phone,
    'role' => $role,
    'password' => $password,
]);

JsonResponse::success([
    'message' => 'Account created successfully. Please login.',
]);
