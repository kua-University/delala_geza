<?php

class SchemaProvisioner
{
    public static function ensure(mysqli $conn): void
    {
        $queries = [
            "CREATE TABLE IF NOT EXISTS bookings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                property_id INT NOT NULL,
                buyer_id INT DEFAULT NULL,
                guest_name VARCHAR(120) DEFAULT NULL,
                guest_email VARCHAR(190) DEFAULT NULL,
                payment_provider VARCHAR(40) NOT NULL,
                idempotency_key VARCHAR(120) NOT NULL UNIQUE,
                status VARCHAR(40) NOT NULL DEFAULT 'reserved',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS notifications (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT DEFAULT NULL,
                property_id INT DEFAULT NULL,
                title VARCHAR(190) NOT NULL,
                message TEXT NOT NULL,
                channel VARCHAR(30) NOT NULL DEFAULT 'in_app',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS audit_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                actor_id INT DEFAULT NULL,
                entity_type VARCHAR(80) NOT NULL,
                entity_id INT DEFAULT NULL,
                action_name VARCHAR(80) NOT NULL,
                details TEXT DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
        ];

        foreach ($queries as $query) {
            mysqli_query($conn, $query);
        }
    }
}
