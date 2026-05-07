<?php

class RateLimiter
{
    private string $storagePath;

    public function __construct(?string $storagePath = null)
    {
        $this->storagePath = $storagePath ?: __DIR__ . '/../storage/rate_limits';
        if (!is_dir($this->storagePath)) {
            mkdir($this->storagePath, 0777, true);
        }
    }

    public function enforce(string $bucket, int $limit, int $windowSeconds): void
    {
        $file = $this->storagePath . '/' . md5($bucket) . '.json';
        $now = time();
        $hits = [];

        if (file_exists($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            if (is_array($decoded)) {
                $hits = $decoded;
            }
        }

        $hits = array_values(array_filter($hits, static function ($timestamp) use ($now, $windowSeconds) {
            return ($now - (int) $timestamp) < $windowSeconds;
        }));

        if (count($hits) >= $limit) {
            JsonResponse::error('Too many requests. Please slow down and try again shortly.', 429, [
                'limit' => $limit,
                'window_seconds' => $windowSeconds,
            ]);
        }

        $hits[] = $now;
        file_put_contents($file, json_encode($hits));
    }
}
