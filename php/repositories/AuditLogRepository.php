<?php

class AuditLogRepository
{
    public function __construct(private mysqli $conn)
    {
    }

    public function record(?int $actorId, string $entityType, ?int $entityId, string $actionName, string $details): void
    {
        $actorIdSql = $actorId ? (string) $actorId : 'NULL';
        $entityIdSql = $entityId ? (string) $entityId : 'NULL';
        $entityType = mysqli_real_escape_string($this->conn, $entityType);
        $actionName = mysqli_real_escape_string($this->conn, $actionName);
        $details = mysqli_real_escape_string($this->conn, $details);

        $sql = "
            INSERT INTO audit_logs (actor_id, entity_type, entity_id, action_name, details)
            VALUES ($actorIdSql, '$entityType', $entityIdSql, '$actionName', '$details')
        ";

        mysqli_query($this->conn, $sql);
    }
}
