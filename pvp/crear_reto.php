<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Acceso denegado');
}

require_login();
verify_csrf();
rate_limit_or_fail('crear_reto_' . (int)$_SESSION['user_id'], 10, 300);

$retador_id = (int)$_SESSION['user_id'];
$retador_nombre = (string)($_SESSION['nombre'] ?? 'Desconocido');

$materias_validas = ['global', 'ids', 'fdc', 'cds'];
$materia = trim((string)($_POST['materia'] ?? ''));
if (!in_array($materia, $materias_validas, true)) {
    http_response_code(400);
    exit('Parámetro de materia inválido.');
}

$oponente_modo = trim((string)($_POST['oponente'] ?? ''));
$es_blackhat = isset($_POST['modo_blackhat']) ? 1 : 0;
$modo_texto = $es_blackhat ? 'blackhat' : 'normal';

if ($es_blackhat) {
    $stmt_xp = mysqli_prepare($conn, 'SELECT puntos_victoria FROM pvp_stats WHERE id_usuario = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt_xp, 'i', $retador_id);
    mysqli_stmt_execute($stmt_xp);
    $xp_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_xp));
    mysqli_stmt_close($stmt_xp);

    if (!$xp_data || (int)$xp_data['puntos_victoria'] < 100) {
        header('Location: index.php?msg=fondos_insuficientes');
        exit;
    }
}

if ($oponente_modo === 'aleatorio') {
    $stmt_rnd = mysqli_prepare($conn, 'SELECT id, nombre FROM usuarios WHERE id != ? ORDER BY RAND() LIMIT 1');
    mysqli_stmt_bind_param($stmt_rnd, 'i', $retador_id);
    mysqli_stmt_execute($stmt_rnd);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_rnd));
    mysqli_stmt_close($stmt_rnd);

    if (!$row) {
        header('Location: index.php?msg=solo_en_plataforma');
        exit;
    }

    $desafiado_id = (int)$row['id'];
    $desafiado_nombre = (string)$row['nombre'];
} else {
    $desafiado_id = (int)$oponente_modo;
    if ($desafiado_id <= 0 || $desafiado_id === $retador_id) {
        http_response_code(400);
        exit('Oponente inválido.');
    }

    $stmt_nom = mysqli_prepare($conn, 'SELECT nombre FROM usuarios WHERE id = ? LIMIT 1');
    mysqli_stmt_bind_param($stmt_nom, 'i', $desafiado_id);
    mysqli_stmt_execute($stmt_nom);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_nom));
    mysqli_stmt_close($stmt_nom);

    if (!$row) {
        http_response_code(404);
        exit('Oponente no encontrado.');
    }
    $desafiado_nombre = (string)$row['nombre'];
}

$stmt_reto = mysqli_prepare($conn, "INSERT INTO pvp_retos (id_retador, id_desafiado, materia, modo) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt_reto, 'iiss', $retador_id, $desafiado_id, $materia, $modo_texto);
mysqli_stmt_execute($stmt_reto);
$id_reto_nuevo = mysqli_insert_id($conn);
mysqli_stmt_close($stmt_reto);

$retador_safe = e($retador_nombre);
$desafiado_safe = e($desafiado_nombre);
if ($es_blackhat) {
    $mensaje_log = "CRITICAL: [$retador_safe] inició un protocolo BlackHat dirigido a [$desafiado_safe].";
    $tipo_log = 'critical';
} else {
    $mensaje_log = "INFO: Nuevo desafío emitido por [$retador_safe] en la materia [$materia].";
    $tipo_log = 'info';
}

$stmt_log = mysqli_prepare($conn, 'INSERT INTO pvp_logs (mensaje, tipo) VALUES (?, ?)');
mysqli_stmt_bind_param($stmt_log, 'ss', $mensaje_log, $tipo_log);
mysqli_stmt_execute($stmt_log);
mysqli_stmt_close($stmt_log);

$materia_url = urlencode($materia);
header("Location: duelo.php?materia=$materia_url&reto=$id_reto_nuevo&rol=retador");
exit;
