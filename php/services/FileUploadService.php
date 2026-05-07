<?php

class FileUploadService
{
    private array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    public function store(array $file): string
    {
        if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            JsonResponse::error('Please upload a valid property image.', 400);
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $this->allowedExtensions, true)) {
            JsonResponse::error('Allowed image types are JPG, PNG, and WebP.', 400);
        }

        $name = time() . '_' . random_int(1000, 9999) . '.' . $extension;
        $targetDir = dirname(__DIR__, 2) . '/images/properties';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $target = $targetDir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            JsonResponse::error('The image upload failed.', 500);
        }

        return $name;
    }
}
