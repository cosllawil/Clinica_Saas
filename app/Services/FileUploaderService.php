<?php

declare(strict_types=1);

final class FileUploaderService
{

    public static function uploadImage(array $file, string $uploadDir, string $prefix = 'img_'): ?string
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if (!isset($file['tmp_name'], $file['size']) || $file['size'] <= 0 || $file['size'] > 10 * 1024 * 1024) {
            return null;
        }

        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false || !in_array($imageInfo['mime'] ?? '', ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$imageInfo['mime']];
        $newFilename = $prefix . bin2hex(random_bytes(12)) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $newFilename)) {
            return $newFilename;
        }

        return null;
    }

    public static function uploadBase64(string $base64Data, string $uploadDir, string $prefix = 'img_'): ?string
    {
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!preg_match('#^data:image/(jpeg|png|webp);base64,(.+)$#s', $base64Data, $matches)) {
            return null;
        }
        $base64Data = $matches[2];

        if (strlen($base64Data) > 14 * 1024 * 1024) {
            return null;
        }
        $imageData = base64_decode($base64Data, true);
        if ($imageData === false || strlen($imageData) > 10 * 1024 * 1024) {
            return null;
        }
        $imageInfo = @getimagesizefromstring($imageData);
        if ($imageInfo === false || !in_array($imageInfo['mime'] ?? '', ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }
        $extension = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$imageInfo['mime']];
        $newFilename = $prefix . bin2hex(random_bytes(12)) . '.' . $extension;
        if (file_put_contents(rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $newFilename, $imageData, LOCK_EX) !== false) {
            return $newFilename;
        }

        return null;
    }
}
