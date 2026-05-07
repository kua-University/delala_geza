<?php

class PropertyService
{
    public function __construct(
        private PropertyRepository $properties,
        private AuditLogRepository $auditLogs
    ) {
    }

    public function browse(array $filters): array
    {
        return $this->properties->search($filters);
    }

    public function create(int $userId, array $payload): void
    {
        if (!$this->properties->create($userId, $payload)) {
            JsonResponse::error('Failed to save the property listing.', 500);
        }

        $this->auditLogs->record($userId, 'property', null, 'create', json_encode($payload));
    }

    public function update(int $propertyId, int $userId, array $payload): void
    {
        if (!$this->properties->update($propertyId, $userId, $payload)) {
            JsonResponse::error('Failed to update the property.', 500);
        }

        $this->auditLogs->record($userId, 'property', $propertyId, 'update', json_encode($payload));
    }

    public function delete(int $propertyId, int $userId): void
    {
        if (!$this->properties->delete($propertyId, $userId)) {
            JsonResponse::error('Property not found or access denied.', 404);
        }

        $this->auditLogs->record($userId, 'property', $propertyId, 'delete', 'Property deleted by seller.');
    }
}
