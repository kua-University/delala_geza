<?php

class BookingRepository
{
    public function __construct(private mysqli $conn)
    {
    }

    public function findByIdempotencyKey(string $key): ?array
    {
        $safeKey = mysqli_real_escape_string($this->conn, $key);
        $sql = "SELECT * FROM bookings WHERE idempotency_key = '$safeKey' LIMIT 1";
        $result = mysqli_query($this->conn, $sql);
        if (!$result || mysqli_num_rows($result) === 0) {
            return null;
        }
        return mysqli_fetch_assoc($result) ?: null;
    }

    public function create(array $payload): bool
    {
        $propertyId = (int) $payload['property_id'];
        $buyerId = isset($payload['buyer_id']) && $payload['buyer_id'] !== null ? (int) $payload['buyer_id'] : null;
        $guestName = mysqli_real_escape_string($this->conn, $payload['guest_name'] ?? '');
        $guestEmail = mysqli_real_escape_string($this->conn, $payload['guest_email'] ?? '');
        $provider = mysqli_real_escape_string($this->conn, $payload['payment_provider']);
        $idempotencyKey = mysqli_real_escape_string($this->conn, $payload['idempotency_key']);
        $status = mysqli_real_escape_string($this->conn, $payload['status']);

        $buyerIdSql = $buyerId !== null ? (string) $buyerId : 'NULL';
        $guestNameSql = $guestName !== '' ? "'$guestName'" : 'NULL';
        $guestEmailSql = $guestEmail !== '' ? "'$guestEmail'" : 'NULL';

        $sql = "
            INSERT INTO bookings
            (property_id, buyer_id, guest_name, guest_email, payment_provider, idempotency_key, status)
            VALUES
            ($propertyId, $buyerIdSql, $guestNameSql, $guestEmailSql, '$provider', '$idempotencyKey', '$status')
        ";

        return (bool) mysqli_query($this->conn, $sql);
    }

    public function allRecent(int $limit = 10): array
    {
        $sql = "
            SELECT b.*, p.location, p.property_type
            FROM bookings b
            LEFT JOIN properties p ON p.id = b.property_id
            ORDER BY b.id DESC
            LIMIT $limit
        ";
        $result = mysqli_query($this->conn, $sql);
        $bookings = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $bookings[] = $row;
            }
        }
        return $bookings;
    }
}
