<?php

class JsonResponse
{
    public static function send(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($payload);
        exit();
    }

    public static function success(array $payload = [], int $status = 200): void
    {
        self::send(array_merge(['success' => true], $payload), $status);
    }

    public static function error(string $message, int $status = 400, array $extra = []): void
    {
        self::send(array_merge(['success' => false, 'message' => $message], $extra), $status);
    }
}
