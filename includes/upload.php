<?php
require_once __DIR__ . '/security.php';

function secure_upload_file(array $file, string $targetDir, array $allowedMimes = [], int $maxBytes = 5242880): string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('No se pudo recibir el archivo.');
    }

    if (($file['size'] ?? 0) <= 0 || (int)$file['size'] > $maxBytes) {
        throw new RuntimeException('Archivo vacío o demasiado grande.');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Carga inválida.');
    }

    $defaultAllowed = [
        'application/pdf' => 'pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'text/plain' => 'txt',
    ];

    $allowed = $allowedMimes ?: $defaultAllowed;

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    if (!$finfo) {
        throw new RuntimeException('No se pudo validar el tipo de archivo.');
    }

    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!is_string($mime) || !isset($allowed[$mime])) {
        throw new RuntimeException('Formato no permitido.');
    }

    $ext = $allowed[$mime];
    $targetDir = rtrim($targetDir, DIRECTORY_SEPARATOR);

    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        throw new RuntimeException('No se pudo crear el directorio de destino.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
    $dest = $targetDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        throw new RuntimeException('No se pudo guardar el archivo.');
    }

    @chmod($dest, 0644);
    return $filename;
}

function subir_archivo($file) {
    return secure_upload_file($file, __DIR__ . '/../uploads', [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ], 2 * 1024 * 1024);
}
?>
