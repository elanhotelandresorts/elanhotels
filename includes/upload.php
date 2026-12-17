<?php
declare(strict_types=1);

/**
 * ÉLAN Jawai — Secure File Upload Handler (Images & PDF Brochures)
 * Validates real MIME type via finfo_file(), enforces allowlists & size caps,
 * generates randomized filenames, and stores inside uploads/ (protected by uploads/.htaccess).
 */
final class Uploader
{
    private const IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    private const PDF_MIMES = [
        'application/pdf' => 'pdf',
    ];
    private const MAX_IMAGE_BYTES = 5 * 1024 * 1024;  // 5 MB
    private const MAX_PDF_BYTES = 10 * 1024 * 1024;   // 10 MB

    /**
     * Upload an image to uploads/images/.
     * Returns ['ok' => bool, 'path' => string, 'width' => ?int, 'height' => ?int, 'size_label' => string, 'error' => string]
     */
    public static function uploadImage(array $file): array
    {
        return self::handle($file, self::IMAGE_MIMES, self::MAX_IMAGE_BYTES, 'images', true);
    }

    /**
     * Upload a PDF brochure to uploads/brochures/.
     */
    public static function uploadPdf(array $file): array
    {
        return self::handle($file, self::PDF_MIMES, self::MAX_PDF_BYTES, 'brochures', false);
    }

    private static function handle(array $file, array $allowedMimes, int $maxBytes, string $subDir, bool $isImage): array
    {
        $err = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($err !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => self::uploadErrorText($err)];
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            return ['ok' => false, 'error' => 'Invalid upload source.'];
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            $mb = round($maxBytes / (1024 * 1024));
            return ['ok' => false, 'error' => "File size must be under {$mb} MB."];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmp);
        if (!isset($allowedMimes[$mime])) {
            return ['ok' => false, 'error' => 'Unsupported file type (' . $mime . ').'];
        }
        $ext = $allowedMimes[$mime];

        $width = null;
        $height = null;
        if ($isImage) {
            $info = @getimagesize($tmp);
            if ($info === false) {
                return ['ok' => false, 'error' => 'File is not a valid image.'];
            }
            $width = (int) $info[0];
            $height = (int) $info[1];
        }

        $targetDir = ELAN_ROOT . '/uploads/' . $subDir;
        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return ['ok' => false, 'error' => 'Could not create upload directory.'];
        }

        $origBase = pathinfo((string) ($file['name'] ?? 'file'), PATHINFO_FILENAME);
        $safeBase = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9\-]+/', '-', $origBase), '-'));
        $safeBase = substr($safeBase ?: 'file', 0, 40);
        $filename = $safeBase . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
        $destFull = $targetDir . '/' . $filename;

        if (!move_uploaded_file($tmp, $destFull)) {
            return ['ok' => false, 'error' => 'Failed to save uploaded file.'];
        }
        @chmod($destFull, 0644);

        $sizeLabel = $size >= 1048576
            ? round($size / 1048576, 1) . ' MB'
            : max(1, (int) round($size / 1024)) . ' KB';

        return [
            'ok' => true,
            'path' => 'uploads/' . $subDir . '/' . $filename,
            'width' => $width,
            'height' => $height,
            'size_label' => $sizeLabel,
            'error' => '',
        ];
    }

    /**
     * Safely delete a file ONLY if it resides inside uploads/ (never touches original assets/).
     */
    public static function deleteUploadedFile(?string $relativePath): bool
    {
        $rel = ltrim((string) ($relativePath ?? ''), '/');
        if ($rel === '' || !str_starts_with($rel, 'uploads/')) {
            return false;
        }
        $uploadsRoot = realpath(ELAN_ROOT . '/uploads');
        $target = realpath(ELAN_ROOT . '/' . $rel);
        if ($uploadsRoot === false || $target === false) {
            return false;
        }
        if (!str_starts_with($target, $uploadsRoot . DIRECTORY_SEPARATOR) || !is_file($target)) {
            return false;
        }
        return @unlink($target);
    }

    private static function uploadErrorText(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Uploaded file exceeds server size limit.',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE => 'No file was selected.',
            default => 'Upload failed (code ' . $code . ').',
        };
    }
}
