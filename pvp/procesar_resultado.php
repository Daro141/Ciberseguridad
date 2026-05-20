<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método inválido.');
}
require_login();

$uid = (int)$_SESSION['user_id'];
$usuario_nombre_safe = htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8');

function registrarLog($conn, $mensaje, $tipo) {
    $stmt_log = mysqli_prepare($conn, "INSERT INTO pvp_logs (mensaje, tipo) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt_log, "ss", $mensaje, $tipo);
    mysqli_stmt_execute($stmt_log);
    mysqli_stmt_close($stmt_log);
}

// 1. DEFENSA REPLAY ATTACKS
if (!isset($_POST['token_combate']) || !isset($_SESSION['token_combate']) || !hash_equals($_SESSION['token_combate'], $_POST['token_combate'])) {
    registrarLog($conn, "CRITICAL: [$usuario_nombre_safe] intentó un Ataque de Replay en la asignación de XP.", 'critical');
    header("Location: index.php?msg=trampa_detectada");
    exit();
}
unset($_SESSION['token_combate']); 

// 2. TIEMPO DEL SERVIDOR
if (!isset($_SESSION['tiempo_inicio'])) {
    header("Location: index.php?msg=trampa_detectada");
    exit();
}
$tiempo_real = microtime(true) - $_SESSION['tiempo_inicio'];
unset($_SESSION['tiempo_inicio']);

// 3. CÁLCULO DE ACIERTOS REAL 
$respuestas_enviadas = json_decode((string)($_POST['respuestas_usuario'] ?? '[]'), true);
if (!is_array($respuestas_enviadas)) {
    $respuestas_enviadas = [];
}
$respuestas_enviadas = array_slice($respuestas_enviadas, 0, 10, true);
$aciertos = 0;

if (isset($_SESSION['soluciones_combate'])) {
    foreach ($respuestas_enviadas as $id_pregunta => $opcion_elegida) {
        $id_pregunta = (int)$id_pregunta;
        $opcion_elegida = (string)$opcion_elegida;
        if (!in_array($opcion_elegida, ['a', 'b', 'c'], true)) {
            continue;
        }
        if (isset($_SESSION['soluciones_combate'][$id_pregunta]) &&
            hash_equals((string)$_SESSION['soluciones_combate'][$id_pregunta], $opcion_elegida)) {
            $aciertos++;
        }
    }
    unset($_SESSION['soluciones_combate']);
}

if ($tiempo_real < 1.5 && $aciertos > 0) {
    registrarLog($conn, "WARNING: [$usuario_nombre_safe] bloqueado por velocidad de respuesta sospechosa (Bot).", 'warning');
    header("Location: index.php?msg=bot_detectado");
    exit();
}

$materia = clean_text((string)($_POST['materia'] ?? 'global'), 30);
$materiasPermitidas = ['global', 'ids', 'fdc', 'cds'];
if (!in_array($materia, $materiasPermitidas, true)) {
    $materia = 'global';
}
$id_reto = (int)($_POST['id_reto'] ?? 0);

$puntos_ganados = (int)(($aciertos * 100) - (int)($tiempo_real / 2));
if ($puntos_ganados < 0) $puntos_ganados = 0;

// --- CORAZA DE DIAMANTE: Lógica de Reto (Anti-IDOR y Anti-Rol Spoofing) ---
if ($id_reto > 0) {
    
    // Verificamos en la DB la verdadera identidad y rol del usuario
    $stmt_check = mysqli_prepare($conn, "SELECT id_retador, id_desafiado FROM pvp_retos WHERE id_reto = ?");
    mysqli_stmt_bind_param($stmt_check, "i", $id_reto);
    mysqli_stmt_execute($stmt_check);
    $res_check = mysqli_stmt_get_result($stmt_check);
    $reto_db = mysqli_fetch_assoc($res_check);
    mysqli_stmt_close($stmt_check);

    if (!$reto_db) { die("Error: Reto inexistente."); }

    if ($uid === (int)$reto_db['id_retador']) {
        $columna_puntos = "puntaje_retador";
    } elseif ($uid === (int)$reto_db['id_desafiado']) {
        $columna_puntos = "puntaje_desafiado";
    } else {
        registrarLog($conn, "CRITICAL: [$usuario_nombre_safe] intentó inyectar puntos en un reto ajeno.", 'critical');
        die("Acceso denegado: No perteneces a este duelo.");
    }

    $stmt_upd = mysqli_prepare($conn, "UPDATE pvp_retos SET $columna_puntos = ? WHERE id_reto = ?");
    mysqli_stmt_bind_param($stmt_upd, "ii", $puntos_ganados, $id_reto);
    mysqli_stmt_execute($stmt_upd);
    mysqli_stmt_close($stmt_upd);

    $stmt_fin = mysqli_prepare($conn, "SELECT puntaje_retador, puntaje_desafiado, modo, id_retador, id_desafiado, 
                                     (SELECT nombre FROM usuarios WHERE id = id_retador) as nom_retador,
                                     (SELECT nombre FROM usuarios WHERE id = id_desafiado) as nom_desafiado 
                                     FROM pvp_retos WHERE id_reto = ?");
    mysqli_stmt_bind_param($stmt_fin, "i", $id_reto);
    mysqli_stmt_execute($stmt_fin);
    $check_fin = mysqli_stmt_get_result($stmt_fin);
    
    if ($check_fin && mysqli_num_rows($check_fin) > 0) {
        $reto_data = mysqli_fetch_assoc($check_fin);

        if ($reto_data['puntaje_retador'] !== NULL && $reto_data['puntaje_desafiado'] !== NULL) {
            
            $stmt_est = mysqli_prepare($conn, "UPDATE pvp_retos SET estado = 'finalizado' WHERE id_reto = ?");
            mysqli_stmt_bind_param($stmt_est, "i", $id_reto);
            mysqli_stmt_execute($stmt_est);
            mysqli_stmt_close($stmt_est);
            
            $pts_retador = (int)$reto_data['puntaje_retador'];
            $pts_desafiado = (int)$reto_data['puntaje_desafiado'];
            $modo = $reto_data['modo'];

            if ($pts_desafiado > $pts_retador) {
                $id_ganador = (int)$reto_data['id_desafiado']; $id_perdedor = (int)$reto_data['id_retador'];
                $nom_ganador = htmlspecialchars($reto_data['nom_desafiado'], ENT_QUOTES, 'UTF-8'); 
                $nom_perdedor = htmlspecialchars($reto_data['nom_retador'], ENT_QUOTES, 'UTF-8');
                $pts_ganador = $pts_desafiado;
            } else {
                $id_ganador = (int)$reto_data['id_retador']; $id_perdedor = (int)$reto_data['id_desafiado'];
                $nom_ganador = htmlspecialchars($reto_data['nom_retador'], ENT_QUOTES, 'UTF-8'); 
                $nom_perdedor = htmlspecialchars($reto_data['nom_desafiado'], ENT_QUOTES, 'UTF-8');
                $pts_ganador = $pts_retador;
            }

            if ($modo === 'blackhat') {
                $robo = $pts_ganador; 
                
                $stmt_robo_perd = mysqli_prepare($conn, "UPDATE pvp_stats SET puntos_victoria = GREATEST(0, puntos_victoria - ?) WHERE id_usuario = ?");
                mysqli_stmt_bind_param($stmt_robo_perd, "ii", $robo, $id_perdedor);
                mysqli_stmt_execute($stmt_robo_perd);
                mysqli_stmt_close($stmt_robo_perd);

                $stmt_robo_gan = mysqli_prepare($conn, "UPDATE pvp_stats SET puntos_victoria = puntos_victoria + ? WHERE id_usuario = ?");
                mysqli_stmt_bind_param($stmt_robo_gan, "ii", $robo, $id_ganador);
                mysqli_stmt_execute($stmt_robo_gan);
                mysqli_stmt_close($stmt_robo_gan);
                
                registrarLog($conn, "CRITICAL: [$nom_ganador] superó a [$nom_perdedor] y le extrajo $robo XP (BLACKHAT).", 'critical');

            } else {
                $stmt_vic = mysqli_prepare($conn, "UPDATE pvp_stats SET puntos_victoria = puntos_victoria + ?, duelos_ganados = duelos_ganados + 1 WHERE id_usuario = ?");
                mysqli_stmt_bind_param($stmt_vic, "ii", $pts_ganador, $id_ganador);
                mysqli_stmt_execute($stmt_vic);
                mysqli_stmt_close($stmt_vic);
            }
        }
    }
    mysqli_stmt_close($stmt_fin);
} else {
    // Duelo Solitario
    if ($aciertos >= 3) {
        $stmt_sol = mysqli_prepare($conn, "UPDATE pvp_stats SET puntos_victoria = puntos_victoria + ?, duelos_ganados = duelos_ganados + 1 WHERE id_usuario = ?");
        mysqli_stmt_bind_param($stmt_sol, "ii", $puntos_ganados, $uid);
        mysqli_stmt_execute($stmt_sol);
        mysqli_stmt_close($stmt_sol);
        $msg_retorno = "victoria";
    } else {
        $msg_retorno = "derrota";
    }
}

if ($aciertos >= 3) {
    $stmt_hist = mysqli_prepare($conn, "INSERT INTO pvp_historial (id_retador, materia, puntaje_retador, ganador_id) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt_hist, "isii", $uid, $materia, $puntos_ganados, $uid);
} else {
    $stmt_hist = mysqli_prepare($conn, "INSERT INTO pvp_historial (id_retador, materia, puntaje_retador, ganador_id) VALUES (?, ?, ?, NULL)");
    mysqli_stmt_bind_param($stmt_hist, "isi", $uid, $materia, $puntos_ganados);
}
mysqli_stmt_execute($stmt_hist);
mysqli_stmt_close($stmt_hist);

header("Location: index.php?msg=" . ($msg_retorno ?? "finalizado") . "&xp=$puntos_ganados");
exit();
?>