<?php

class PropertyRepository
{
    public function __construct(private mysqli $conn)
    {
    }

    public function search(array $filters = []): array
    {
        $clauses = ["1=1"];

        if (!empty($filters['location']) && $filters['location'] !== 'All locations') {
            $location = mysqli_real_escape_string($this->conn, $filters['location']);
            $clauses[] = "(location LIKE '%$location%' OR SOUNDEX(location) = SOUNDEX('$location'))";
        }

        if (!empty($filters['keyword'])) {
            $keyword = mysqli_real_escape_string($this->conn, $filters['keyword']);
            $clauses[] = "(property_type LIKE '%$keyword%' OR location LIKE '%$keyword%')";
        }

        if (!empty($filters['min_price'])) {
            $clauses[] = 'price >= ' . (int) $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $clauses[] = 'price <= ' . (int) $filters['max_price'];
        }

        if (!empty($filters['transaction_type']) && $filters['transaction_type'] !== 'All') {
            $transactionType = mysqli_real_escape_string($this->conn, $filters['transaction_type']);
            $clauses[] = "transaction_type = '$transactionType'";
        }

        if (!empty($filters['property_type']) && $filters['property_type'] !== 'All') {
            $propertyType = mysqli_real_escape_string($this->conn, $filters['property_type']);
            $clauses[] = "property_type = '$propertyType'";
        }

        $sql = "
            SELECT p.*, u.first_name AS owner_name
            FROM properties p
            LEFT JOIN users u ON p.user_id = u.id
            WHERE " . implode(' AND ', $clauses) . "
            ORDER BY p.id DESC
        ";

        $result = mysqli_query($this->conn, $sql);
        $properties = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $properties[] = $row;
            }
        }

        return $properties;
    }

    public function findById(int $id): ?array
    {
        $sql = "
            SELECT p.*, u.first_name AS owner_name
            FROM properties p
            LEFT JOIN users u ON p.user_id = u.id
            WHERE p.id = $id
            LIMIT 1
        ";
        $result = mysqli_query($this->conn, $sql);
        if (!$result || mysqli_num_rows($result) === 0) {
            return null;
        }
        return mysqli_fetch_assoc($result) ?: null;
    }

    public function findByUserId(int $userId): array
    {
        $sql = "SELECT * FROM properties WHERE user_id = $userId ORDER BY id DESC";
        $result = mysqli_query($this->conn, $sql);
        $properties = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $properties[] = $row;
            }
        }
        return $properties;
    }

    public function create(int $userId, array $payload): bool
    {
        $propertyType = mysqli_real_escape_string($this->conn, $payload['property_type']);
        $transactionType = mysqli_real_escape_string($this->conn, $payload['transaction_type']);
        $price = (int) $payload['price'];
        $location = mysqli_real_escape_string($this->conn, $payload['location']);
        $size = (int) $payload['size'];
        $rooms = (int) $payload['rooms'];
        $moveinDate = mysqli_real_escape_string($this->conn, $payload['movein_date']);
        $image = mysqli_real_escape_string($this->conn, $payload['image']);

        $sql = "
            INSERT INTO properties
            (user_id, property_type, transaction_type, price, location, size, rooms, movein_date, image)
            VALUES
            ($userId, '$propertyType', '$transactionType', $price, '$location', $size, $rooms, '$moveinDate', '$image')
        ";

        return (bool) mysqli_query($this->conn, $sql);
    }

    public function update(int $propertyId, int $userId, array $payload): bool
    {
        $propertyType = mysqli_real_escape_string($this->conn, $payload['property_type']);
        $transactionType = mysqli_real_escape_string($this->conn, $payload['transaction_type']);
        $price = (int) $payload['price'];
        $location = mysqli_real_escape_string($this->conn, $payload['location']);
        $size = (int) $payload['size'];
        $rooms = (int) $payload['rooms'];
        $moveinDate = mysqli_real_escape_string($this->conn, $payload['movein_date']);
        $imageSql = '';

        if (!empty($payload['image'])) {
            $image = mysqli_real_escape_string($this->conn, $payload['image']);
            $imageSql = ", image = '$image'";
        }

        $sql = "
            UPDATE properties SET
                property_type = '$propertyType',
                transaction_type = '$transactionType',
                price = $price,
                location = '$location',
                size = $size,
                rooms = $rooms,
                movein_date = '$moveinDate'
                $imageSql
            WHERE id = $propertyId AND user_id = $userId
        ";

        return (bool) mysqli_query($this->conn, $sql);
    }

    public function delete(int $propertyId, int $userId): bool
    {
        $sql = "DELETE FROM properties WHERE id = $propertyId AND user_id = $userId";
        return (bool) mysqli_query($this->conn, $sql);
    }
}
