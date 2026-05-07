<?php

class AuthService
{
    public function __construct(
        private UserRepository $users,
        private RateLimiter $rateLimiter
    ) {
    }

    public function login(string $email, string $password, string $role): array
    {
        $this->rateLimiter->enforce('login-account-' . strtolower($email), 5, 60);

        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            JsonResponse::error('Invalid email or password', 401);
        }

        if (!in_array($role, ['buyer', 'seller'], true)) {
            JsonResponse::error('Choose buyer or seller to continue.', 400);
        }

        if ($user['role'] !== $role) {
            JsonResponse::error('This account does not match the selected role.', 403, [
                'account_role' => $user['role'],
                'selected_role' => $role,
            ]);
        }

        $sessionUser = [
            'id' => (int) $user['id'],
            'name' => trim($user['first_name'] . ' ' . $user['last_name']),
            'email' => $user['email'],
            'role' => $user['role'],
            'mode' => 'registered',
        ];

        SessionManager::login($sessionUser);
        return $sessionUser;
    }

    public function loginGuest(string $name = 'Guest Explorer'): array
    {
        $sessionUser = [
            'id' => null,
            'name' => $name,
            'email' => 'guest@delalageza.local',
            'role' => 'guest',
            'mode' => 'guest',
        ];

        SessionManager::login($sessionUser);
        return $sessionUser;
    }

    public function signup(array $payload): void
    {
        $existing = $this->users->findByEmail($payload['email']);
        if ($existing) {
            JsonResponse::error('Email already registered', 409);
        }

        $payload['password'] = password_hash($payload['password'], PASSWORD_DEFAULT);
        if (!$this->users->create($payload)) {
            JsonResponse::error('Signup failed. Please try again.', 500);
        }
    }
}
