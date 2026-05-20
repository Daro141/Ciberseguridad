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
rate_limit_or_fail('gestionar_reto_' . (int)$_SESSION['user_id'], 20, 300);

$uid = (int)$_SESSION['user_id'];
$id_reto = (int)($_POST['id_reto'] ?? 0);
$accion = (string)($_POST['accion'] ?? '');
$materia = trim((string)($_POST['materia'] ?? 'global'));
$materias_validas = ['global', 'ids', 'fdc', 'cds'];
if (!in_array($materia, $materias_validas, true)) {
    $materia = 'global';
}
$usuario_nombre_safe = e($_SESSION['nombre'] ?? 'usuario');

if ($id_reto <= 0 || !in_array($accion, ['aceptar', 'rechazar'], true)) {
    http_response_code(400);
    exit('Solicitud inválida.');
}

function registrarLogGestion($conn, string $mensaje, string $tipo): void {
    $stmt_log = mysqli_prepare($conn, 'INSERT INTO pvp_logs (mensaje, tipo) VALUES (?, ?)');
    if ($stmt_log) {
        mysqli_stmt_bind_param($stmt_log, 'ss', $mensaje, $tipo);
        mysqli_stmt_execute($stmt_log);
        mysqli_stmt_close($stmt_log);
    }
}

$stmt_info = mysqli_prepare($conn, "SELECT modo FROM pvp_retos WHERE id_reto = ? AND id_desafiado = ? AND estado = 'pendiente' LIMIT 1");
mysqli_stmt_bind_param($stmt_info, 'ii', $id_reto, $uid);
mysqli_stmt_execute($stmt_info);
$res_info = mysqli_stmt_get_result($stmt_info);
if (mysqli_num_rows($res_info) === 0) {
    mysqli_stmt_close($stmt_info);
    header('Location: index.php');
    exit;
}
$reto_info = mysqli_fetch_assoc($res_info);
$es_blackhat = ($reto_info && $reto_info['modo'] === 'blackhat');
mysqli_stmt_close($stmt_info);

if ($accion === 'aceptar') {
    $stmt_upd = mysqli_prepare($conn, "UPDATE pvp_retos SET estado = 'aceptado' WHERE id_reto = ? AND id_desafiado = ? AND estado = 'pendiente'");
    mysqli_stmt_bind_param($stmt_upd, 'ii', $id_reto, $uid);
    mysqli_stmt_execute($stmt_upd);
    mysqli_stmt_close($stmt_upd);

    $tipo_log = $es_blackhat ? 'warning' : 'success';
    registrarLogGestion($conn, "ACTUALIZACIÓN: [$usuario_nombre_safe] aceptó el reto. Combate en curso.", $tipo_log);

    $materia_url = urlencode($materia);
    header("Location: duelo.php?materia=$materia_url&reto=$id_reto&rol=desafiado");
    exit;
}

$stmt_del = mysqli_prepare($conn, "DELETE FROM pvp_retos WHERE id_reto = ? AND id_desafiado = ? AND estado = 'pendiente'");
mysqli_stmt_bind_param($stmt_del, 'ii', $id_reto, $uid);
mysqli_stmt_execute($stmt_del);
mysqli_stmt_close($stmt_del);

registrarLogGestion($conn, "INFO: [$usuario_nombre_safe] declinó un enfrentamiento.", 'info');
header('Location: index.php?msg=reto_rechazado');
exit;
