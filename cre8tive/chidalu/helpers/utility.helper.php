<?php

function util_json_ok(array $data = [], int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
}

function util_json_error(string $message, int $code): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode(['error' => $message]);
}

// -------------------------
// Request helpers
// -------------------------
function util_input_json(): array {
    $raw = file_get_contents('php://input');
    if ($raw === false || $raw === '') return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function util_post(string $key, $default = null) {
    return isset($_POST[$key]) ? $_POST[$key] : $default;
}

function util_query(string $key, $default = null) {
    return isset($_GET[$key]) ? $_GET[$key] : $default;
}

// -------------------------
// Validation helpers
// -------------------------
function util_require_fields(array $data, array $fields): ?array {
    foreach ($fields as $field) {
        if (!isset($data[$field])) {
            return ['error' => $field . ' is required'];
        }
    }
    return null;
}

function util_is_email(string $value): bool {
    return (bool) filter_var($value, FILTER_VALIDATE_EMAIL);
}

function util_is_int_id($value): bool {
    if (is_int($value)) return $value > 0;
    if (is_string($value) && ctype_digit($value)) return (int)$value > 0;
    return false;
}

// -------------------------
// Upload helpers
// -------------------------
function util_handle_upload(array $file, array $options = []): array {
    $allowed = $options['allowed'] ?? [
        'image/jpeg','image/jpg','image/png','image/gif','image/webp',
        'video/mp4','video/avi','video/mov','video/wmv','video/flv','video/webm','video/mkv'
    ];
    $maxSize = $options['max_size'] ?? (100 * 1024 * 1024);
    $targetDir = $options['target_dir'] ?? (__DIR__ . '/../uploads');
    $publicPrefix = $options['public_prefix'] ?? 'uploads';

    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        $err = isset($file['error']) ? (string)$file['error'] : 'unknown';
        return ['error' => 'File upload failed: ' . $err];
    }

    $mime = null;
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
        }
    }
    if ($mime === null) {
        $mime = isset($file['type']) ? $file['type'] : '';
    }

    if (!in_array($mime, $allowed)) {
        return ['error' => 'File type not allowed'];
    }

    if (!isset($file['size']) || $file['size'] > $maxSize) {
        return ['error' => 'File too large'];
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $ext = pathinfo($file['name'] ?? '', PATHINFO_EXTENSION);
    $name = uniqid('', true) . '_' . time() . ($ext ? ('.' . $ext) : '');
    $path = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $name;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        return ['error' => 'Failed to save file'];
    }

    $publicPath = rtrim($publicPrefix, '/\\') . '/' . $name;
    return [
        'success' => true,
        'filepath' => $publicPath,
        'filename' => $name,
        'file_type' => $mime,
        'file_size' => $file['size']
    ];
}

// -------------------------
// Env helpers
// -------------------------
function util_env(string $key, $default = null) {
    $val = getenv($key);
    return $val === false ? $default : $val;
}

// -------------------------
// Pagination helpers
// -------------------------
function util_pagination_params(array $source, int $defaultLimit = 20, int $maxLimit = 100): array {
    $page = isset($source['page']) && ctype_digit((string)$source['page']) ? (int)$source['page'] : 1;
    $limit = isset($source['limit']) && ctype_digit((string)$source['limit']) ? (int)$source['limit'] : $defaultLimit;
    if ($limit > $maxLimit) $limit = $maxLimit;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;
    return [$offset, $limit, $page];
}

function util_pagination_meta(int $total, int $page, int $limit): array {
    $pages = $limit > 0 ? (int)ceil($total / $limit) : 1;
    return [
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'pages' => $pages
    ];
}

// -------------------------
// Time helpers
// -------------------------
function util_utc_now(): DateTimeImmutable {
    return new DateTimeImmutable('now', new DateTimeZone('UTC'));
}

function util_iso8601(DateTimeInterface $dt): string {
    return $dt->format(DATE_ISO8601);
}

?>


