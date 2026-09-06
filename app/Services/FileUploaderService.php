<?php

declare(strict_types=1);

final class FileUploaderService
{

    public static function uploadImage(array $file, string $uploadDir, string $prefix = 'img_'): ?string
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileInfo = pathinfo($file['name']);
        $ext = strtolower($fileInfo['extension'] ?? '');

        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $newFilename = $prefix . time() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFilename)) {
                return $newFilename;
            }
        }

        return null;
    }


    public static function uploadBase64(string $base64Data, string $uploadDir, string $prefix = 'img_'): ?string
    {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (strpos($base64Data, 'data:image') === 0) {
            $parts = explode(',', $base64Data);
            if (count($parts) === 2) {
                $base64Data = $parts[1];
            }
        }

        $imageData = base64_decode($base64Data);
        if ($imageData !== false) {
            $newFilename = $prefix . time() . '.jpg';
            if (file_put_contents($uploadDir . $newFilename, $imageData)) {
                return $newFilename;
            }
        }

        return null;
    }
}
