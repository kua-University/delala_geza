<?php

class SessionManager
{
    public static function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function login(array $user): void
    {
        self::start();
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = $user['id'] ?? null;
        $_SESSION['user_name'] = $user['name'] ?? 'Guest';
        $_SESSION['user_email'] = $user['email'] ?? '';
        $_SESSION['user_role'] = $user['role'] ?? 'guest';
        $_SESSION['user_mode'] = $user['mode'] ?? 'registered';
    }

    public static function logout(): void
    {
        self::start();
        $_SESSION = [];
        session_destroy();
    }

    public static function currentUser(): ?array
    {
        self::start();
        if (empty($_SESSION['logged_in'])) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'] ?? null,
            'name' => $_SESSION['user_name'] ?? 'Guest',
            'email' => $_SESSION['user_email'] ?? '',
            'role' => $_SESSION['user_role'] ?? 'guest',
            'mode' => $_SESSION['user_mode'] ?? 'registered',
        ];
    }

    public static function requireLogin(): array
    {
        $user = self::currentUser();
        if (!$user) {
            JsonResponse::error('Authentication required', 401);
        }
        return $user;
    }

    public static function requireRole(array $allowedRoles): array
    {
        $user = self::requireLogin();
        if (!in_array($user['role'], $allowedRoles, true)) {
            JsonResponse::error('You do not have permission for this action', 403, [
                'required_roles' => $allowedRoles,
                'current_role' => $user['role'],
            ]);
        }
        return $user;
    }
}
