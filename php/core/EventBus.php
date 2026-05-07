<?php

class EventBus
{
    private string $logPath;

    public function __construct(?string $logPath = null)
    {
        $this->logPath = $logPath ?: __DIR__ . '/../storage/events.log';
        $directory = dirname($this->logPath);
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }
    }

    public function publish(string $eventName, array $payload): void
    {
        $entry = [
            'event' => $eventName,
            'payload' => $payload,
            'created_at' => gmdate('c'),
        ];

        file_put_contents($this->logPath, json_encode($entry) . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}
