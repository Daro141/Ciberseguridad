<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/db.php';

require_login();
header('Content-Type: application/json; charset=utf-8');

function jsonResponse(array $data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$userId = (int)($_SESSION['user_id'] ?? 0);
$rol = (string)($_SESSION['rol'] ?? 'alumno');
$action = (string)($_GET['action'] ?? 'read');
$materia = clean_text((string)($_GET['materia'] ?? 'global'), 20);

$canalesValidos = ['global', 'ids', 'fdc', 'cds', 'profesores', 'admin'];
if (!in_array($materia, $canalesValidos, true)) {
    audit_log('chat_canal_invalido', ['canal' => $materia]);
    jsonResponse(['error' => 'Canal inválido'], 400);
}

$acl = [
    'alumno' => ['global', 'ids', 'fdc', 'cds'],
    'profesor' => ['global', 'ids', 'fdc', 'cds', 'profesores'],
    'admin' => ['*'],
];

function tieneAccesoChat(string $rol, string $materia, array $acl): bool {
    if (!isset($acl[$rol])) {
        return false;
    }
    return in_array('*', $acl[$rol], true) || in_array($materia, $acl[$rol], true);
}

if (!tieneAccesoChat($rol, $materia, $acl)) {
    audit_log('chat_acceso_denegado', ['rol' => $rol, 'canal' => $materia]);
    jsonResponse(['error' => 'Acceso denegado'], 403);
}

if ($action === 'send') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        jsonResponse(['error' => 'Método inválido'], 405);
    }

    verify_csrf();
    rate_limit_or_fail('chat_send_' . $materia . '_' . $userId, 8, 60);

    $mensaje = trim((string)($_POST['mensaje'] ?? ''));
    $mensaje = preg_replace('/\s+/u', ' ', $mensaje) ?? $mensaje;

    if ($mensaje === '') {
        jsonResponse(['error' => 'Mensaje vacío'], 400);
    }

    if ((function_exists('mb_strlen') ? mb_strlen($mensaje, 'UTF-8') : strlen($mensaje)) > 500) {
        jsonResponse(['error' => 'Mensaje demasiado largo'], 400);
    }

    $stmt = mysqli_prepare($conn, 'INSERT INTO chat (usuario_id, materia, mensaje) VALUES (?, ?, ?)');
    if (!$stmt) {
        audit_log('chat_db_prepare_error', []);
        jsonResponse(['error' => 'Error interno'], 500);
    }

    mysqli_stmt_bind_param($stmt, 'iss', $userId, $materia, $mensaje);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if (!$ok) {
        audit_log('chat_db_execute_error', []);
        jsonResponse(['error' => 'No se pudo enviar'], 500);
    }

    jsonResponse(['success' => true]);
}

if ($action === 'read') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        jsonResponse(['error' => 'Método inválido'], 405);
    }

    $limit = (int)($_GET['limit'] ?? 30);
    $limit = max(1, min(100, $limit));

    $stmt = mysqli_prepare(
        $conn,
        'SELECT chat.mensaje, chat.fecha, usuarios.nombre
         FROM chat
         INNER JOIN usuarios ON chat.usuario_id = usuarios.id
         WHERE chat.materia = ?
         ORDER BY chat.fecha DESC
         LIMIT ?'
    );

    if (!$stmt) {
        audit_log('chat_db_select_prepare_error', []);
        jsonResponse(['error' => 'Error interno'], 500);
    }

    mysqli_stmt_bind_param($stmt, 'si', $materia, $limit);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $mensajes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $mensajes[] = [
            'mensaje' => (string)($row['mensaje'] ?? ''),
            'nombre' => (string)($row['nombre'] ?? 'Usuario'),
            'hora' => date('H:i', strtotime((string)($row['fecha'] ?? 'now'))),
        ];
    }
    mysqli_stmt_close($stmt);

    $mensajes = array_reverse($mensajes);
    jsonResponse($mensajes);
}

jsonResponse(['error' => 'Acción inválida'], 400);
