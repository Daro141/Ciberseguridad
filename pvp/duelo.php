<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();

// FIX ANTI-REPLAY y CRONÓMETRO SERVIDOR (Intacto)
$_SESSION['token_combate'] = bin2hex(random_bytes(16));
$_SESSION['tiempo_inicio'] = microtime(true); 

$materia = clean_text((string)($_GET['materia'] ?? 'global'), 30);
$materiasPermitidas = ['global', 'ids', 'fdc', 'cds'];
if (!in_array($materia, $materiasPermitidas, true)) {
    $materia = 'global';
}

// 🛡️ PROTECCIÓN SQLi: Uso de Prepared Statements para obtener preguntas
if ($materia === 'global') {
    $stmt = mysqli_prepare($conn, "SELECT * FROM preguntas ORDER BY RAND() LIMIT 5");
} else {
    $stmt = mysqli_prepare($conn, "SELECT * FROM preguntas WHERE materia = ? ORDER BY RAND() LIMIT 5");
    mysqli_stmt_bind_param($stmt, "s", $materia);
}

mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$preguntas_crudas = mysqli_fetch_all($res, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

// --- FIX WARNING ID Y SEGURIDAD XSS ---
$_SESSION['soluciones_combate'] = [];
$preguntas_seguras = [];

foreach ($preguntas_crudas as $index => $p) {
    // FIX del Warning: Buscamos si la columna se llama 'id' o 'id_pregunta'
    $id_real = $p['id'] ?? $p['id_pregunta'] ?? $index;
    
    // Guardamos la solución en el servidor vinculada al ID real
    $_SESSION['soluciones_combate'][$id_real] = $p['correcta'];
    
    // 🛡️ PROTECCIÓN XSS: Limpiamos la pregunta y las opciones para que no inyecten JS malicioso en la pantalla
    $preguntas_seguras[] = [
        'id'       => $id_real, // Estandarizamos para que JS siempre lea 'id' sin problemas
        'pregunta' => htmlspecialchars($p['pregunta'], ENT_QUOTES, 'UTF-8'),
        'op_a'     => htmlspecialchars($p['op_a'], ENT_QUOTES, 'UTF-8'),
        'op_b'     => htmlspecialchars($p['op_b'], ENT_QUOTES, 'UTF-8'),
        'op_c'     => htmlspecialchars($p['op_c'], ENT_QUOTES, 'UTF-8')
    ];
}

// 🛡️ Sanitización de variables para usarlas en el HTML/JS de forma segura
$materia_segura = $materia;
$reto_seguro = isset($_GET["reto"]) ? (int)$_GET["reto"] : 0;
$rol_seguro = clean_text((string)($_GET["rol"] ?? ""), 20);
if (!in_array($rol_seguro, ['retador', 'desafiado', ''], true)) {
    $rol_seguro = '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CyberLab // En Combate</title>
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #020617; color: #f8fafc; font-family: 'Inter', system-ui, -apple-system, sans-serif; overflow: hidden; }
        .arena-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: radial-gradient(circle at center, #0f172a 0%, #020617 100%); }
        .cyber-card { background: rgba(15, 23, 42, 0.8); border: 1px solid #1e293b; border-radius: 16px; backdrop-filter: blur(12px); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); padding: 2rem; width: 100%; max-width: 600px; position: relative; }
        .question-text { font-size: 1.25rem; font-weight: 600; margin-bottom: 1.5rem; color: #f1f5f9; line-height: 1.6; }
        .option-btn { background: #1e293b; border: 1px solid #334155; color: #94a3b8; padding: 1rem 1.5rem; border-radius: 12px; text-align: left; transition: all 0.2s; margin-bottom: 0.75rem; width: 100%; font-weight: 500; display: flex; align-items: center; }
        .option-btn:hover { background: #334155; color: #f8fafc; border-color: #475569; transform: translateX(4px); }
        .option-tag { background: #0f172a; color: #38bdf8; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; border-radius: 6px; margin-right: 12px; font-weight: 700; font-size: 0.875rem; border: 1px solid #1e293b; }
        .progress-bar-custom { height: 6px; background: #1e293b; border-radius: 3px; margin-bottom: 2rem; overflow: hidden; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, #38bdf8, #818cf8); width: 0%; transition: width 0.3s; }
    </style>
</head>
<body>
    <div class="arena-container">
        <div class="cyber-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2" id="materia-tag">
                    <i class="fas fa-microchip me-2"></i><?php echo strtoupper($materia_segura); ?>
                </span>
                <span class="text-secondary small font-monospace" id="pregunta-count">Pregunta 1/5</span>
            </div>
            
            <div class="progress-bar-custom">
                <div class="progress-fill" id="progreso"></div>
            </div>

            <div id="game-container">
                <div class="question-text" id="pregunta-texto">Cargando protocolo de combate...</div>
                <div id="opciones"></div>
            </div>
        </div>
    </div>

    <script>
        // Imprimimos el array que ya fue limpiado por PHP (No más peligro de XSS aquí)
        const preguntas = <?php echo json_encode($preguntas_seguras); ?>;
        let indiceActual = 0;
        let respuestasUsuario = {}; 

        function cargarPregunta() {
            if (indiceActual >= preguntas.length) {
                enviarResultado();
                return;
            }

            const p = preguntas[indiceActual];
            document.getElementById('pregunta-texto').innerText = p.pregunta;
            document.getElementById('pregunta-count').innerText = `Pregunta ${indiceActual + 1}/5`;
            document.getElementById('progreso').style.width = ((indiceActual) / 5 * 100) + '%';
            
            const contenedor = document.getElementById('opciones');
            contenedor.innerHTML = '';

            ['a', 'b', 'c'].forEach(op => {
                let btn = document.createElement('button');
                btn.className = 'option-btn';
                btn.innerHTML = `<span class="option-tag">${op.toUpperCase()}</span> ${p['op_' + op]}`;
                btn.onclick = () => seleccionar(p.id, op);
                contenedor.appendChild(btn);
            });
        }

        function seleccionar(id_pregunta, opcion) {
            respuestasUsuario[id_pregunta] = opcion;
            indiceActual++;
            cargarPregunta();
        }

        function enviarResultado() {
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = 'procesar_resultado.php';

            let inputRespuestas = document.createElement('input');
            inputRespuestas.type = 'hidden';
            inputRespuestas.name = 'respuestas_usuario';
            inputRespuestas.value = JSON.stringify(respuestasUsuario);

            let inputMateria = document.createElement('input');
            inputMateria.type = 'hidden';
            inputMateria.name = 'materia';
            inputMateria.value = <?php echo json_encode($materia_segura, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

            let inputReto = document.createElement('input');
            inputReto.type = 'hidden';
            inputReto.name = 'id_reto';
            inputReto.value = <?php echo json_encode((string)$reto_seguro, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

            let inputRol = document.createElement('input');
            inputRol.type = 'hidden';
            inputRol.name = 'rol';
            inputRol.value = <?php echo json_encode($rol_seguro, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

            let inputToken = document.createElement('input');
            inputToken.type = 'hidden';
            inputToken.name = 'token_combate';
            inputToken.value = <?php echo json_encode((string)$_SESSION["token_combate"], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

            form.appendChild(inputRespuestas);
            form.appendChild(inputMateria);
            form.appendChild(inputReto);
            form.appendChild(inputRol);
            form.appendChild(inputToken);
            document.body.appendChild(form);
            form.submit();
        }

        cargarPregunta();

        // Mantenemos tus bloqueos de seguridad visual
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = function(e) {
            if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 67 || e.keyCode == 74)) || (e.ctrlKey && (e.keyCode == 85 || e.keyCode == 83))) {
                return false;
            }
        };
    </script>
</body>
</html>