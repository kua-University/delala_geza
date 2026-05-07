<?php

class NotificationRepository
{
    public function __construct(private mysqli $conn)
    {
    }

    public function create(?int $userId, ?int $propertyId, string $title, string $message): bool
    {
        $title = mysqli_real_escape_string($this->conn, $title);
        $message = mysqli_real_escape_string($this->conn, $message);
        $userIdSql = $userId ? (string) $userId : 'NULL';
        $propertyIdSql = $propertyId ? (string) $propertyId : 'NULL';

        $sql = "
            INSERT INTO notifications (user_id, property_id, title, message)
            VALUES ($userIdSql, $propertyIdSql, '$title', '$message')
        ";

        return (bool) mysqli_query($this->conn, $sql);
    }

    public function latest(int $limit = 8): array
    {
        $sql = "SELECT * FROM notifications ORDER BY id DESC LIMIT $limit";
        $result = mysqli_query($this->conn, $sql);
        $items = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $items[] = $row;
            }
        }
        return $items;
    }
}
