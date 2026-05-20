<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';

require_login();

$uid = (int)$_SESSION['user_id'];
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

$_SESSION['token_zeroday'] = bin2hex(random_bytes(32));
$_SESSION['tiempo_inicio_zd'] = microtime(true);
$_SESSION['zeroday_answers'] = [];
$_SESSION['zeroday_ids'] = [];

$stmt = mysqli_prepare($conn, "SELECT id_pregunta AS id, materia, pregunta, op_a, op_b, op_c, correcta FROM preguntas ORDER BY RAND() LIMIT 10");
if (!$stmt) {
    http_response_code(500);
    exit('Error interno del servidor.');
}
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$preguntas_crudas = mysqli_fetch_all($res, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

if (count($preguntas_crudas) < 10) {
    header('Location: index.php?msg=faltan_preguntas_db');
    exit;
}

$preguntas_seguras = [];
foreach ($preguntas_crudas as $p) {
    $id = (int)$p['id'];
    $correcta = in_array((string)$p['correcta'], ['a', 'b', 'c'], true) ? (string)$p['correcta'] : '';
    if ($id <= 0 || $correcta === '') {
        continue;
    }

    $_SESSION['zeroday_answers'][$id] = $correcta;
    $_SESSION['zeroday_ids'][] = $id;

    $preguntas_seguras[] = [
        'id'       => $id,
        'materia'  => (string)$p['materia'],
        'pregunta' => (string)$p['pregunta'],
        'op_a'     => (string)$p['op_a'],
        'op_b'     => (string)$p['op_b'],
        'op_c'     => (string)$p['op_c'],
    ];
}

if (count($preguntas_seguras) < 10) {
    header('Location: index.php?msg=faltan_preguntas_db');
    exit;
}

$token = $_SESSION['token_zeroday'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CyberLab // EVENTO ZERO-DAY</title>
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #000; color: white; font-family: 'Fira Code', monospace; overflow: hidden; }
        .arena-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; background-image: radial-gradient(circle at center, rgba(255, 71, 87, 0.15) 0%, transparent 80%); }
        .question-card { background: rgba(15, 23, 42, 0.9); border: 3px solid #ff4757; border-radius: 10px; padding: 40px; box-shadow: 0 0 50px rgba(255, 71, 87, 0.4); max-width: 800px; width: 100%; position: relative; }
        .timer-badge { font-size: 1.5rem; background: #ff4757; color: white; font-weight: 900; padding: 10px 20px; border-radius: 5px; }
        .option-btn { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2); color: white; text-align: left; transition: 0.3s; margin-bottom: 12px; border-radius: 5px; padding: 15px; width: 100%; font-family: 'Segoe UI', sans-serif;}
        .option-btn:hover { background: rgba(255, 71, 87, 0.2); border-color: #ff4757; transform: translateX(10px); }
        .blink { animation: blinker 1s linear infinite; }
        @keyframes blinker { 50% { opacity: 0; } }
        .btn-abandonar { background: transparent; border: 1px dashed #ff4757; color: #ff4757; transition: 0.3s; }
        .btn-abandonar:hover { background: #ff4757; color: white; box-shadow: 0 0 15px rgba(255, 71, 87, 0.4); }
    </style>
</head>
<body>
    <div class="arena-container">
        <div class="question-card text-center">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="text-danger fw-bold text-uppercase blink"><i class="fas fa-biohazard me-2"></i> INFILTRACIÓN: Nivel <span id="ronda">1</span>/10</span>
                <span class="timer-badge" id="timer">0.00s</span>
            </div>
            <div id="game-box">
                <h3 id="pregunta-texto" class="mb-4" style="font-family: 'Segoe UI', sans-serif;">Inicializando Protocolo...</h3>
                <div id="opciones-box"></div>
                <div class="mt-5 pt-3 border-top border-danger border-opacity-25">
                    <button onclick="confirmarAbandono()" class="btn btn-abandonar btn-sm font-monospace w-100 py-2"><i class="fas fa-skull me-2"></i> ABORTAR INFILTRACIÓN</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const preguntas = <?php echo json_encode($preguntas_seguras, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
        const tokenZeroDay = <?php echo json_encode($token); ?>;
        let indiceActual = 0;
        let tiempoInicio = Date.now();
        const respuestasUsuario = {};
        let enviado = false;

        function escapeHtml(value) {
            return String(value).replace(/[&<>'"]/g, function(c) {
                return {'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[c];
            });
        }

        setInterval(() => {
            let totalS = (Date.now() - tiempoInicio) / 1000;
            document.getElementById('timer').innerText = totalS.toFixed(2) + 's';
        }, 50);

        function cargarPregunta() {
            if (indiceActual >= preguntas.length) return enviarResultado(false);
            document.getElementById('ronda').innerText = indiceActual + 1;
            const p = preguntas[indiceActual];
            document.getElementById('pregunta-texto').innerHTML = `<span class="badge bg-warning text-dark mb-2">${escapeHtml(p.materia).toUpperCase()}</span><br>${escapeHtml(p.pregunta)}`;
            const box = document.getElementById('opciones-box');
            box.innerHTML = '';

            ['a', 'b', 'c'].forEach(letra => {
                let btn = document.createElement('button');
                btn.className = 'option-btn';
                btn.innerText = p['op_' + letra];
                btn.onclick = () => {
                    respuestasUsuario[p.id] = letra;
                    indiceActual++;
                    cargarPregunta();
                };
                box.appendChild(btn);
            });
        }

        function confirmarAbandono() {
            if (confirm('⚠️ ALERTA DE SISTEMA:\n\nSi abortas la infiltración ahora, perderás tu intento del día.\n\n¿Estás seguro de desconectarte?')) {
                enviarResultado(true);
            }
        }

        function enviarResultado(abandono) {
            if (enviado) return;
            enviado = true;
            let tiempoTotal = (Date.now() - tiempoInicio) / 1000;
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = 'procesar_zeroday.php';

            const campos = {
                token_zeroday: tokenZeroDay,
                tiempo_cliente: tiempoTotal,
                abandono: abandono ? '1' : '0',
                respuestas_json: JSON.stringify(respuestasUsuario)
            };

            Object.keys(campos).forEach(name => {
                let input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = campos[name];
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }

        cargarPregunta();
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = function(e) { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 67 || e.keyCode == 74)) || (e.ctrlKey && (e.keyCode == 85 || e.keyCode == 83))) { return false; } };
    </script>
</body>
</html>
