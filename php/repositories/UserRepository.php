<?php

class UserRepository
{
    public function __construct(private mysqli $conn)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $safeEmail = mysqli_real_escape_string($this->conn, $email);
        $sql = "SELECT id, first_name, last_name, email, phone, role, password FROM users WHERE email = '$safeEmail' LIMIT 1";
        $result = mysqli_query($this->conn, $sql);
        if (!$result || mysqli_num_rows($result) === 0) {
            return null;
        }
        return mysqli_fetch_assoc($result) ?: null;
    }

    public function create(array $user): bool
    {
        $firstName = mysqli_real_escape_string($this->conn, $user['first_name']);
        $lastName = mysqli_real_escape_string($this->conn, $user['last_name']);
        $email = mysqli_real_escape_string($this->conn, $user['email']);
        $phone = mysqli_real_escape_string($this->conn, $user['phone']);
        $role = mysqli_real_escape_string($this->conn, $user['role']);
        $password = mysqli_real_escape_string($this->conn, $user['password']);

        $sql = "
            INSERT INTO users (first_name, last_name, email, phone, role, password)
            VALUES ('$firstName', '$lastName', '$email', '$phone', '$role', '$password')
        ";

        return (bool) mysqli_query($this->conn, $sql);
    }

    public function findOwnerForProperty(int $propertyId): ?array
    {
        $sql = "
            SELECT u.id, u.first_name, u.last_name, u.email, u.phone
            FROM properties p
            INNER JOIN users u ON p.user_id = u.id
            WHERE p.id = $propertyId
            LIMIT 1
        ";

        $result = mysqli_query($this->conn, $sql);
        if (!$result || mysqli_num_rows($result) === 0) {
            return null;
        }

        return mysqli_fetch_assoc($result) ?: null;
    }
}
