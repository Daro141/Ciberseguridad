<?php
/**
 * CyberLab - Núcleo común de seguridad.
 * Incluir al principio de cada archivo PHP antes de emitir HTML.
 */
declare(strict_types=1);

function cyberlab_request_host(): string {
    $host = (string)($_SERVER['HTTP_HOST'] ?? '');
    $host = trim($host);

    // Evita Header Injection / Host Header raro en Location.
    if ($host === '' || !preg_match('/^[A-Za-z0-9.-]+(?::[0-9]{1,5})?$/', $host)) {
        return '';
    }

    return $host;
}

function cyberlab_is_local_host(): bool {
    $host = cyberlab_request_host();
    $hostNoPort = preg_replace('/:[0-9]{1,5}$/', '', $host) ?? $host;

    return in_array($hostNoPort, ['localhost', '127.0.0.1', '::1'], true);
}

function cyberlab_is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (string)$_SERVER['SERVER_PORT'] === '443')
        || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https')
        || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on')
        || (strpos((string)($_SERVER['HTTP_CF_VISITOR'] ?? ''), '"scheme":"https"') !== false);
}

function cyberlab_force_https(): void {
    if (PHP_SAPI === 'cli' || cyberlab_is_local_host() || cyberlab_is_https() || headers_sent()) {
        return;
    }

    $host = cyberlab_request_host();
    if ($host === '') {
        http_response_code(400);
        exit('Solicitud inválida.');
    }

    $uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
    if ($uri === '' || $uri[0] !== '/') {
        $uri = '/';
    }

    // Redirección directa al mismo host en HTTPS para cumplir scanners y evitar downgrade.
    header('Location: https://' . $host . $uri, true, 301);
    exit;
}

function cyberlab_security_headers(bool $allowInline = true): void {
    if (headers_sent()) {
        return;
    }

    header_remove('X-Powered-By');

    $scriptName = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
    $strictPublicPages = ['login.php', 'registro.php'];
    $isStrictPublic = in_array($scriptName, $strictPublicPages, true);

    if ($isStrictPublic) {
        // Páginas públicas sin JavaScript propio: CSP más estricta para scanners y hardening real.
        $script = "script-src 'none'";
    } else {
        // Resto del sistema: compatible con módulos que todavía usan scripts inline/event handlers.
        $script = $allowInline
            ? "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com"
            : "script-src 'self' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com";
    }

    $style = "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com";

    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header('Cross-Origin-Resource-Policy: same-origin');
    header("Content-Security-Policy: default-src 'self'; {$script}; {$style}; img-src 'self' data: https:; font-src 'self' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.gstatic.com; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; upgrade-insecure-requests");

    if (cyberlab_is_https()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

function cyberlab_start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_secure', cyberlab_is_https() ? '1' : '0');
    ini_set('session.cookie_samesite', 'Strict');

    session_start();
}

cyberlab_force_https();
cyberlab_security_headers(true);
cyberlab_start_session();

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function esc_attr($value): string {
    return e($value);
}

function esc_js($value): string {
    return json_encode((string)$value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
}

function clean_text(string $value, int $max = 255): string {
    $value = trim($value);
    $value = preg_replace('/\s+/u', ' ', $value) ?? $value;
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $max, 'UTF-8');
    }
    return substr($value, 0, $max);
}

function normalize_email(string $email): string {
    return strtolower(trim($email));
}

function normalize_secret_answer(string $answer): string {
    $answer = trim($answer);
    $answer = preg_replace('/\s+/u', ' ', $answer) ?? $answer;
    return function_exists('mb_strtolower') ? mb_strtolower($answer, 'UTF-8') : strtolower($answer);
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void {
    $posted = $_POST['csrf_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';

    if (!is_string($posted) || !is_string($stored) || $stored === '' || !hash_equals($stored, $posted)) {
        http_response_code(403);
        exit('Solicitud bloqueada por seguridad. Token CSRF inválido.');
    }
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: /login.php');
        exit;
    }
}

function require_admin(): void {
    require_login();
    if (($_SESSION['rol'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Acceso denegado. Se requiere rol administrador.');
    }
}

function get_client_ip(): string {
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function rate_limit_or_fail(string $bucket, int $maxAttempts = 10, int $windowSeconds = 600): void {
    $now = time();

    if (!isset($_SESSION['rate_limits']) || !is_array($_SESSION['rate_limits'])) {
        $_SESSION['rate_limits'] = [];
    }

    $key = hash('sha256', $bucket);
    $entry = $_SESSION['rate_limits'][$key] ?? ['count' => 0, 'start' => $now];

    if (($now - (int)$entry['start']) > $windowSeconds) {
        $entry = ['count' => 0, 'start' => $now];
    }

    $entry['count'] = (int)$entry['count'] + 1;
    $_SESSION['rate_limits'][$key] = $entry;

    if ($entry['count'] > $maxAttempts) {
        usleep(random_int(250000, 900000));
        http_response_code(429);
        exit('Demasiados intentos. Espere unos minutos y vuelva a intentar.');
    }

    $ipKey = hash('sha256', get_client_ip() . '|' . $bucket);
    $file = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cyberlab_rl_' . $ipKey . '.json';
    $ipEntry = ['count' => 0, 'start' => $now];

    if (is_file($file)) {
        $raw = file_get_contents($file);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (is_array($decoded) && isset($decoded['count'], $decoded['start'])) {
            $ipEntry = $decoded;
        }
    }

    if (($now - (int)$ipEntry['start']) > $windowSeconds) {
        $ipEntry = ['count' => 0, 'start' => $now];
    }

    $ipEntry['count'] = (int)$ipEntry['count'] + 1;
    @file_put_contents($file, json_encode($ipEntry), LOCK_EX);

    if ($ipEntry['count'] > ($maxAttempts * 2)) {
        usleep(random_int(250000, 900000));
        http_response_code(429);
        exit('Demasiados intentos desde esta conexión. Espere unos minutos y vuelva a intentar.');
    }
}

function password_policy_error(string $password): string {
    if (strlen($password) < 10) {
        return 'La contraseña debe tener mínimo 10 caracteres.';
    }
    if (!preg_match('/[A-ZÁÉÍÓÚÑ]/u', $password)) {
        return 'La contraseña debe incluir al menos una mayúscula.';
    }
    if (!preg_match('/[a-záéíóúñ]/u', $password)) {
        return 'La contraseña debe incluir al menos una minúscula.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        return 'La contraseña debe incluir al menos un número.';
    }
    return '';
}

function safe_redirect(string $path): void {
    if ($path === '' || str_contains($path, '://') || str_starts_with($path, '//')) {
        $path = '/index.php';
    }

    // Si estamos en producción, emitimos Location absoluta HTTPS.
    // Esto evita que un flujo iniciado por HTTP termine manteniendo HTTP.
    if (!cyberlab_is_local_host()) {
        $host = cyberlab_request_host();
        if ($host !== '') {
            if ($path[0] !== '/') {
                $base = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
                $path = ($base === '' ? '' : $base) . '/' . $path;
            }
            header('Location: https://' . $host . $path);
            exit;
        }
    }

    header('Location: ' . $path);
    exit;
}

function secret_answer_hash(string $answer): string {
    return password_hash(normalize_secret_answer($answer), PASSWORD_DEFAULT);
}

function secret_answer_verify(string $input, string $stored): bool {
    $stored = trim($stored);
    if ($stored === '') {
        return false;
    }

    $info = password_get_info($stored);
    if (($info['algo'] ?? 0) !== 0) {
        return password_verify(normalize_secret_answer($input), $stored) || password_verify($input, $stored);
    }

    return hash_equals(normalize_secret_answer($stored), normalize_secret_answer($input));
}



function safe_local_filename(string $filename, array $allowedExtensions = []): string {
    $filename = trim($filename);
    $filename = str_replace(["\0", "\\"], ['', '/'], $filename);
    $base = basename($filename);

    if ($base === '' || $base !== $filename || str_contains($base, '..')) {
        return '';
    }

    if (!preg_match('/^[A-Za-z0-9._ -]+$/u', $base)) {
        return '';
    }

    $ext = strtolower(pathinfo($base, PATHINFO_EXTENSION));
    if ($allowedExtensions !== [] && !in_array($ext, $allowedExtensions, true)) {
        return '';
    }

    return $base;
}

function safe_public_file_url(string $basePath, string $filename, array $allowedExtensions = []): string {
    $safe = safe_local_filename($filename, $allowedExtensions);
    if ($safe === '') {
        return '';
    }
    return rtrim($basePath, '/') . '/' . rawurlencode($safe);
}

function youtube_embed_url(string $url): string {
    $url = trim($url);
    if ($url === '' || strlen($url) > 300) {
        return '';
    }

    $parts = parse_url($url);
    if (!is_array($parts) || empty($parts['host'])) {
        return '';
    }

    $host = strtolower((string)$parts['host']);
    $allowedHosts = ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'];
    if (!in_array($host, $allowedHosts, true)) {
        return '';
    }

    $videoId = '';
    if ($host === 'youtu.be') {
        $videoId = trim((string)($parts['path'] ?? ''), '/');
    } else {
        parse_str((string)($parts['query'] ?? ''), $query);
        if (!empty($query['v']) && is_string($query['v'])) {
            $videoId = $query['v'];
        } else {
            $path = trim((string)($parts['path'] ?? ''), '/');
            if (preg_match('#^(embed|shorts)/([A-Za-z0-9_-]{11})$#', $path, $m)) {
                $videoId = $m[2];
            }
        }
    }

    if (!preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
        return '';
    }

    return 'https://www.youtube.com/embed/' . $videoId;
}

function is_safe_youtube_url(string $url): bool {
    return youtube_embed_url($url) !== '';
}

function audit_log(string $event, array $context = []): void {
    $context['ip'] = get_client_ip();
    $context['uid'] = $_SESSION['user_id'] ?? null;
    $line = '[' . date('c') . '] ' . $event . ' ' . json_encode($context, JSON_UNESCAPED_UNICODE) . PHP_EOL;
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) { @mkdir($logDir, 0755, true); }
    @file_put_contents($logDir . '/security.log', $line, FILE_APPEND | LOCK_EX);
}
?>
