<?php
declare(strict_types=1);

/*
 * CyberLab - db.php blindado para XAMPP y producción.
 *
 * Producción recomendada:
 * 1) Crear ../cyberlab_private/db_config.php fuera de public_html.
 * 2) Definir allí CYBERLAB_DB_HOST, CYBERLAB_DB_USER, CYBERLAB_DB_PASS y CYBERLAB_DB_NAME.
 * 3) No guardar contraseñas reales dentro del public_html.
 */

if (
    PHP_SAPI !== 'cli'
    && isset($_SERVER['SCRIPT_FILENAME'])
    && realpath((string) $_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)
) {
    http_response_code(403);
    exit('Acceso denegado.');
}

$serverName = $_SERVER['SERVER_NAME'] ?? 'localhost';
$isLocal = in_array($serverName, ['localhost', '127.0.0.1', '::1'], true);

if (!defined('CYBERLAB_ENV')) {
    define('CYBERLAB_ENV', $isLocal ? 'local' : 'production');
}

/*
 * Forzar HTTPS en producción desde PHP.
 * Esto compensa hostings donde .htaccess fuerte genera Error 500.
 */
$host = trim((string)($_SERVER['HTTP_HOST'] ?? ''));
$hostNoPort = preg_replace('/:[0-9]{1,5}$/', '', $host) ?? $host;
$isLocalHost = in_array($hostNoPort, ['localhost', '127.0.0.1', '::1'], true);
$isHttpsRequest = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (string)$_SERVER['SERVER_PORT'] === '443')
    || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https')
    || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on')
    || (strpos((string)($_SERVER['HTTP_CF_VISITOR'] ?? ''), '"scheme":"https"') !== false);

if (PHP_SAPI !== 'cli' && !$isLocalHost && !$isHttpsRequest) {
    if ($host === '' || !preg_match('/^[A-Za-z0-9.-]+(?::[0-9]{1,5})?$/', $host)) {
        http_response_code(400);
        exit('Solicitud inválida.');
    }

    $uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
    if ($uri === '' || $uri[0] !== '/') {
        $uri = '/';
    }

    header('Location: https://' . $host . $uri, true, 301);
    exit;
}


$privateConfig = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'cyberlab_private' . DIRECTORY_SEPARATOR . 'db_config.php';
$hasPrivateConfig = is_file($privateConfig);

if ($hasPrivateConfig) {
    require_once $privateConfig;
}

if (!defined('CYBERLAB_DB_HOST')) {
    define('CYBERLAB_DB_HOST', getenv('CYBERLAB_DB_HOST') ?: 'localhost');
}
if (!defined('CYBERLAB_DB_USER')) {
    define('CYBERLAB_DB_USER', getenv('CYBERLAB_DB_USER') ?: ($isLocal ? 'root' : 'CAMBIAR_USUARIO_DB'));
}
if (!defined('CYBERLAB_DB_PASS')) {
    define('CYBERLAB_DB_PASS', getenv('CYBERLAB_DB_PASS') ?: ($isLocal ? '' : 'CAMBIAR_PASSWORD_DB'));
}
if (!defined('CYBERLAB_DB_NAME')) {
    define('CYBERLAB_DB_NAME', getenv('CYBERLAB_DB_NAME') ?: ($isLocal ? 'db_cibercrimen' : 'CAMBIAR_NOMBRE_DB'));
}
if (!defined('CYBERLAB_DB_PORT')) {
    define('CYBERLAB_DB_PORT', (int) (getenv('CYBERLAB_DB_PORT') ?: 3306));
}

if (CYBERLAB_ENV === 'production') {
    $badConfig = !$hasPrivateConfig
        && (
            CYBERLAB_DB_USER === 'CAMBIAR_USUARIO_DB'
            || CYBERLAB_DB_PASS === 'CAMBIAR_PASSWORD_DB'
            || CYBERLAB_DB_NAME === 'CAMBIAR_NOMBRE_DB'
            || CYBERLAB_DB_USER === 'root'
            || CYBERLAB_DB_PASS === ''
        );

    if ($badConfig) {
        error_log('[CyberLab DB] Configuración de base de datos de producción incompleta o insegura.');
        http_response_code(500);
        exit('Error interno del servidor. Configuración pendiente.');
    }
}

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['SERVER_PORT']) && (string)$_SERVER['SERVER_PORT'] === '443')
    || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https')
    || (strtolower((string)($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on')
    || (strpos((string)($_SERVER['HTTP_CF_VISITOR'] ?? ''), '"scheme":"https"') !== false);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.cookie_secure', $https ? '1' : '0');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_init();
if (!$conn) {
    error_log('[CyberLab DB] mysqli_init falló');
    http_response_code(500);
    exit(CYBERLAB_ENV === 'local' ? 'Error DB local: mysqli_init falló.' : 'Error interno del servidor.');
}

mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 5);

$connected = @mysqli_real_connect(
    $conn,
    CYBERLAB_DB_HOST,
    CYBERLAB_DB_USER,
    CYBERLAB_DB_PASS,
    CYBERLAB_DB_NAME,
    (int) CYBERLAB_DB_PORT
);

if (!$connected) {
    $errorCode = mysqli_connect_errno();
    $errorText = mysqli_connect_error();
    error_log('[CyberLab DB] Error conexión MySQL #' . $errorCode . ': ' . $errorText);

    if (CYBERLAB_ENV === 'local') {
        http_response_code(500);
        exit(
            'Error DB local. Código: ' . htmlspecialchars((string)$errorCode, ENT_QUOTES, 'UTF-8') .
            ' - ' . htmlspecialchars($errorText, ENT_QUOTES, 'UTF-8') .
            '<br><br>Revisá CYBERLAB_DB_HOST, CYBERLAB_DB_USER, CYBERLAB_DB_PASS y CYBERLAB_DB_NAME.'
        );
    }

    http_response_code(500);
    exit('Error interno del servidor.');
}

if (!mysqli_set_charset($conn, 'utf8mb4')) {
    error_log('[CyberLab DB] No se pudo configurar utf8mb4: ' . mysqli_error($conn));
}

if (!empty($_SESSION['id']) && is_numeric($_SESSION['id'])) {
    $uid = (int) $_SESSION['id'];
    $stmt = @mysqli_prepare($conn, 'UPDATE usuarios SET ultima_actividad = NOW() WHERE id = ? LIMIT 1');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $uid);
        @mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
