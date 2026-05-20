<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Acceso denegado.');
}

require_login();

$uid = (int)$_SESSION['user_id'];
$usuario_nombre = e($_SESSION['nombre'] ?? 'usuario');

function registrarLogZD($conn, string $mensaje, string $tipo): void {
    $stmt_log = mysqli_prepare($conn, 'INSERT INTO pvp_logs (mensaje, tipo) VALUES (?, ?)');
    if ($stmt_log) {
        mysqli_stmt_bind_param($stmt_log, 'ss', $mensaje, $tipo);
        mysqli_stmt_execute($stmt_log);
        mysqli_stmt_close($stmt_log);
    }
}

$postedToken = (string)($_POST['token_zeroday'] ?? '');
$sessionToken = (string)($_SESSION['token_zeroday'] ?? '');

if ($postedToken === '' || $sessionToken === '' || !hash_equals($sessionToken, $postedToken)) {
    registrarLogZD($conn, "CRITICAL: [$usuario_nombre] intentó manipular Zero-Day con token inválido.", 'critical');
    header('Location: index.php?msg=trampa_detectada');
    exit;
}

unset($_SESSION['token_zeroday']);

$correctas = $_SESSION['zeroday_answers'] ?? [];
$ids = $_SESSION['zeroday_ids'] ?? [];
unset($_SESSION['zeroday_answers'], $_SESSION['zeroday_ids']);

if (!is_array($correctas) || !is_array($ids) || count($correctas) < 10) {
    registrarLogZD($conn, "CRITICAL: [$usuario_nombre] intentó finalizar Zero-Day sin sesión válida de preguntas.", 'critical');
    header('Location: index.php?msg=trampa_detectada');
    exit;
}

if (isset($_SESSION['tiempo_inicio_zd'])) {
    $tiempo_calculado = microtime(true) - (float)$_SESSION['tiempo_inicio_zd'];
    unset($_SESSION['tiempo_inicio_zd']);
} else {
    $tiempo_calculado = 999.0;
}

$hoy = date('Y-m-d');
$stmt_check = mysqli_prepare($conn, "SELECT id_historial FROM pvp_historial WHERE id_retador = ? AND materia = 'zeroday' AND DATE(fecha_duelo) = ? LIMIT 1");
mysqli_stmt_bind_param($stmt_check, 'is', $uid, $hoy);
mysqli_stmt_execute($stmt_check);
$res_check = mysqli_stmt_get_result($stmt_check);
if (mysqli_num_rows($res_check) > 0) {
    mysqli_stmt_close($stmt_check);
    header('Location: index.php?msg=zeroday_jugado');
    exit;
}
mysqli_stmt_close($stmt_check);

$respuestasJson = (string)($_POST['respuestas_json'] ?? '{}');
$respuestas = json_decode($respuestasJson, true);
if (!is_array($respuestas)) {
    $respuestas = [];
}

$abandono = (string)($_POST['abandono'] ?? '0') === '1';
$aciertos = 0;
$total = count($ids);

foreach ($ids as $qid) {
    $qid = (int)$qid;
    $elegida = $respuestas[(string)$qid] ?? $respuestas[$qid] ?? null;
    if (is_string($elegida) && in_array($elegida, ['a', 'b', 'c'], true) && isset($correctas[$qid]) && hash_equals((string)$correctas[$qid], $elegida)) {
        $aciertos++;
    }
}

$victoria = (!$abandono && $aciertos === $total && $total >= 10);

if ($victoria && $tiempo_calculado < 3.0) {
    registrarLogZD($conn, "WARNING: [$usuario_nombre] completó Zero-Day demasiado rápido ($tiempo_calculado seg). Script detectado.", 'warning');
    header('Location: index.php?msg=bot_detectado');
    exit;
}

if ($victoria) {
    $puntos = 2000 - (int)$tiempo_calculado;
    if ($puntos < 1000) {
        $puntos = 1000;
    }

    $stmt_upd = mysqli_prepare($conn, 'UPDATE pvp_stats SET puntos_victoria = puntos_victoria + ?, medallas_zeroday = medallas_zeroday + 1 WHERE id_usuario = ?');
    mysqli_stmt_bind_param($stmt_upd, 'ii', $puntos, $uid);
    mysqli_stmt_execute($stmt_upd);
    mysqli_stmt_close($stmt_upd);

    registrarLogZD($conn, "CRITICAL-SUCCESS: [$usuario_nombre] sobrevivió a Zero-Day con $aciertos/$total.", 'success');

    $stmt_hist = mysqli_prepare($conn, "INSERT INTO pvp_historial (id_retador, materia, puntaje_retador, ganador_id) VALUES (?, 'zeroday', ?, ?)");
    mysqli_stmt_bind_param($stmt_hist, 'iii', $uid, $puntos, $uid);
    mysqli_stmt_execute($stmt_hist);
    mysqli_stmt_close($stmt_hist);

    header('Location: index.php?msg=zeroday_victoria');
    exit;
}

registrarLogZD($conn, "CRITICAL-FAILURE: [$usuario_nombre] falló Zero-Day con $aciertos/$total.", 'critical');
$puntos_derrota = 0;
$stmt_hist = mysqli_prepare($conn, "INSERT INTO pvp_historial (id_retador, materia, puntaje_retador, ganador_id) VALUES (?, 'zeroday', ?, NULL)");
mysqli_stmt_bind_param($stmt_hist, 'ii', $uid, $puntos_derrota);
mysqli_stmt_execute($stmt_hist);
mysqli_stmt_close($stmt_hist);

header('Location: index.php?msg=zeroday_muerte');
exit;
