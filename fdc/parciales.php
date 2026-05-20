<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    rate_limit_or_fail('fdc_parciales_' . (int)$_SESSION['user_id'], 30, 600);
}

$uid = (int)$_SESSION['user_id'];
$paso = isset($_POST['paso']) ? (string)$_POST['paso'] : 'modulos';
if (!in_array($paso, ['modulos', 'seleccion', 'examen', 'finalizar'], true)) {
    $paso = 'modulos';
}

// --- LÓGICA DE TABLAS (FDC) ---
$n_parcial = isset($_POST['num_parcial']) ? (int)$_POST['num_parcial'] : 1;
if (!in_array($n_parcial, [1,2,3,4], true)) { $n_parcial = 1; }
$tabla_ejercicios = 'ejercicios';
$tabla_historial = 'parciales_historial';

if ($n_parcial == 2) { $tabla_ejercicios = 'ejercicios_p2'; $tabla_historial = 'parciales_historial_p2'; }
elseif ($n_parcial == 3) { $tabla_ejercicios = 'ejercicios_p3'; $tabla_historial = 'parciales_historial_p3'; }
elseif ($n_parcial == 4) { $tabla_ejercicios = 'ejercicios_p4'; $tabla_historial = 'parciales_historial_p4'; }

// --- CONFIGURACIÓN DE DIFICULTAD ---
$config = [
    'facil' => [
        'cant' => 5, 
        'label' => 'Cadete Operativo', 
        'color' => '#4ade80', 
        'temas' => ["Conceptos", "Redes", "Hardware", "Motivaciones", "Legislación", "Fundamentos", "Tipología"], 
        'tiempo' => 0, 
        'desc' => 'Conceptos base de infraestructura y cibercrimen. Sin tiempo.'
    ],
    'medio' => [
        'cant' => 10, 
        'label' => 'Analista Nivel 1', 
        'color' => '#38bdf8', 
        'temas' => ["Malware", "Vectores", "Bases de Datos", "Software", "Superficies", "Ataques", "Intrusión", "Incidentes", "Economía"], 
        'tiempo' => 600, 
        'desc' => 'Amenazas, malware y arquitectura de datos. Límite: 10 Minutos.'
    ],
    'dificil' => [
        'cant' => 15, 
        'label' => 'Investigador Forense', 
        'color' => '#fbbf24', 
        'temas' => ["Seguridad", "OSINT", "CaaS", "Tríada", "Integridad", "Confidencialidad", "Disponibilidad", "Autenticidad", "SQL", "UML", "Vulnerabilidades", "Defensa"], 
        'tiempo' => 900, 
        'desc' => 'Análisis forense, OSINT y modelado de sistemas. Límite: 15 Minutos.'
    ],
    'extremo' => [
        'cant' => 20, 
        'label' => 'Root / Auditor Senior', 
        'color' => '#ef4444', 
        'temas' => "TODOS", 
        'tiempo' => 1200, 
        'desc' => 'Evaluación global completa. Límite: 20 Minutos.'
    ]
];

if ($paso === 'finalizar') {
    $exam = $_SESSION['fdc_exam'] ?? null;
    if (!is_array($exam) || empty($exam['ids']) || empty($exam['tabla']) || empty($exam['historial']) || empty($exam['dificultad'])) {
        http_response_code(400);
        exit('Examen expirado o inválido. Vuelva a iniciar el parcial.');
    }

    $allowedTables = ['ejercicios', 'ejercicios_p2', 'ejercicios_p3', 'ejercicios_p4'];
    $allowedHist = ['parciales_historial', 'parciales_historial_p2', 'parciales_historial_p3', 'parciales_historial_p4'];
    $tabla_ejercicios = in_array((string)$exam['tabla'], $allowedTables, true) ? (string)$exam['tabla'] : 'ejercicios';
    $tabla_historial = in_array((string)$exam['historial'], $allowedHist, true) ? (string)$exam['historial'] : 'parciales_historial';
    $dificultad = (string)$exam['dificultad'];
    $idsValidos = array_map('intval', (array)$exam['ids']);
    $totales = count($idsValidos);
    $aciertos = 0;
    $detalles_examen = [];
    $respuestas = is_array($_POST['respuestas'] ?? null) ? $_POST['respuestas'] : [];

    foreach ($idsValidos as $id) {
        $resp_user = trim((string)($respuestas[$id] ?? ''));
        $stmtQ = mysqli_prepare($conn, "SELECT pregunta, respuesta_correcta, justificacion FROM $tabla_ejercicios WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmtQ, 'i', $id);
        mysqli_stmt_execute($stmtQ);
        $q_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtQ));
        mysqli_stmt_close($stmtQ);

        if ($q_data) {
            $es_correcta = (strtolower(trim((string)$q_data['respuesta_correcta'])) === strtolower($resp_user));
            if ($es_correcta) { $aciertos++; }
            $detalles_examen[] = [
                'pregunta' => $q_data['pregunta'],
                'tu_respuesta' => $resp_user,
                'correcta' => $q_data['respuesta_correcta'],
                'es_correcta' => $es_correcta,
                'justificacion' => $q_data['justificacion'] ?? ''
            ];
        }
    }

    $puntaje = ($totales > 0) ? ($aciertos / $totales) * 10 : 0;
    $stmtHist = mysqli_prepare($conn, "INSERT INTO $tabla_historial (usuario_id, dificultad, preguntas_totales, aciertos, puntaje) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmtHist, 'isiid', $uid, $dificultad, $totales, $aciertos, $puntaje);
    mysqli_stmt_execute($stmtHist);
    mysqli_stmt_close($stmtHist);
    unset($_SESSION['fdc_exam']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FDC // Simulador de Parciales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@500&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #020617; --accent: #0ea5e9; }
        body { background: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; padding-bottom: 80px; background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%);}
        .box-glass { background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 28px; padding: 30px; backdrop-filter: blur(20px); box-shadow: 0 20px 50px rgba(0,0,0,0.3); }
        
        /* Navbar */
        .nav-ui { background: rgba(0,0,0,0.5); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.05); padding: 15px 0; margin-bottom: 40px; }

        .level-card { transition: 0.3s; cursor: pointer; height: 100%; border-left: 4px solid var(--card-color) !important; background: rgba(255,255,255,0.02); }
        .level-card:hover { transform: translateY(-5px); background: rgba(255,255,255,0.05); border-color: var(--card-color); box-shadow: 0 10px 30px rgba(0,0,0,0.4); }
        
        .q-card { background: rgba(255,255,255,0.01); border: 1px solid rgba(255,255,255,0.03); border-radius: 20px; padding: 30px; margin-bottom: 25px; transition: 0.3s; }
        .opt-label { background: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 18px 25px; transition: 0.2s; cursor: pointer; display: flex; align-items: center; width: 100%; margin-bottom: 10px; }
        .opt-label:hover { border-color: var(--accent); background: rgba(14, 165, 233, 0.05); }
        .q-input:checked + .opt-label { background: rgba(14, 165, 233, 0.15); border-color: var(--accent); color: white; font-weight: bold; }
        .q-input { display: none; }
        
        .progress-fixed { position: fixed; top: 0; left: 0; width: 100%; height: 5px; z-index: 2000; background: rgba(255,255,255,0.05); }
        .progress-bar-fill { height: 100%; background: var(--accent); width: 0%; transition: 0.5s; box-shadow: 0 0 15px var(--accent); }
        
        .audit-pass { border-left: 5px solid #22c55e; background: rgba(34, 197, 94, 0.05); padding: 25px; margin-bottom: 20px; border-radius: 20px; }
        .audit-fail { border-left: 5px solid #ef4444; background: rgba(239, 68, 68, 0.05); padding: 25px; margin-bottom: 20px; border-radius: 20px; }
        
        .btn-main { background: var(--accent); color: #020617; font-weight: 800; border-radius: 50px; padding: 12px 30px; border: none; transition: 0.3s; text-transform: uppercase; }
        .btn-main:hover { transform: scale(1.05); background: #fff; }
    </style>
</head>
<body>
    <?php if ($paso == 'examen'): ?><div class="progress-fixed"><div class="progress-bar-fill" id="pBar"></div></div><?php endif; ?>

    <nav class="nav-ui">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="../index.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">
                <i class="fas fa-door-open me-2"></i>DASHBOARD
            </a>
            <div class="text-end">
                <h4 class="fw-bold mb-0 text-white"><i class="fas fa-gavel text-accent me-2"></i>SIMULADOR <span class="text-accent">FDC</span></h4>
                <small class="opacity-50 text-uppercase fw-bold" style="font-size: 0.6rem; letter-spacing: 2px;">Investigación Criminalística</small>
            </div>
        </div>
    </nav>

    <div class="container" style="max-width: 900px;">
        
        <?php 
        // ==========================================
        // PASO 0: SELECCION DE MODULO
        // ==========================================
        if ($paso == 'modulos'): ?>
            <div class="text-center mb-5">
                <h2 class="fw-bold text-white">Módulos de Evaluación</h2>
                <p class="text-white-50">Selecciona el bloque de contenidos a evaluar.</p>
            </div>
            <div class="row g-4">
                <?php for($m=1; $m<=2; $m++): ?>
                <div class="col-12">
                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="paso" value="seleccion">
                        <input type="hidden" name="num_parcial" value="<?php echo $m; ?>">
                        <button type="submit" class="box-glass w-100 text-start text-white border-0 py-4" style="transition:0.3s;" onmouseover="this.style.borderColor='#0ea5e9'" onmouseout="this.style.borderColor='rgba(255, 255, 255, 0.05)'">
                            <h3 class="fw-bold mb-1"><i class="fas fa-folder-open me-3 text-info"></i>Simulador de Parciales Nº <?php echo $m; ?></h3>
                            <p class="text-white-50 mb-0">Habilitado: Contenidos de <?php echo ($m==1)?'Introducción y Budapest':'Taxonomía y Cibercrimen'; ?>.</p>
                        </button>
                    </form>
                </div>
                <?php endfor; ?>
                
                <div class="col-12 opacity-50">
                    <div class="box-glass w-100 text-start text-white border-0 py-4">
                        <h3 class="fw-bold mb-1"><i class="fas fa-lock me-3"></i>Simulador de Parciales Nº 3</h3>
                        <p class="text-white-50 mb-0">Bloqueado. Próximamente.</p>
                    </div>
                </div>
            </div>

        <?php 
        // ==========================================
        // PASO 1: SELECCION DE DIFICULTAD
        // ==========================================
        elseif ($paso == 'seleccion'): ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="text-info fw-bold mb-0">PARCIAL Nº <?php echo $n_parcial; ?> - Selecciona Dificultad</h4>
                <form method="POST">
                        <?php echo csrf_field(); ?><input type="hidden" name="paso" value="modulos"><button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill">Cambiar Módulo</button></form>
            </div>
            <div class="row g-4">
                <?php foreach ($config as $key => $c): ?>
                <div class="col-md-6">
                    <form method="POST" class="h-100">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="paso" value="examen">
                        <input type="hidden" name="dif" value="<?php echo $key; ?>">
                        <input type="hidden" name="num_parcial" value="<?php echo $n_parcial; ?>">
                        <button type="submit" class="box-glass level-card w-100 text-start text-white border-0" style="--card-color: <?php echo $c['color']; ?>;">
                            <h4 class="fw-bold" style="color: <?php echo $c['color']; ?>"><?php echo strtoupper($c['label']); ?></h4>
                            <p class="text-white-50 small mb-0"><?php echo $c['desc']; ?></p>
                            <span class="badge mt-3" style="background: rgba(255,255,255,0.05); color:<?php echo $c['color']; ?>"><?php echo $c['cant']; ?> PREGUNTAS</span>
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>

        <?php 
        // ==========================================
        // PASO 2: EL EXAMEN
        // ==========================================
        elseif ($paso == 'examen'): 
            $dif_key = $_POST['dif'];
            $temas_filtro = $config[$dif_key]['temas'];
            $limite = $config[$dif_key]['cant'];
            
            if ($temas_filtro === "TODOS") {
                $q = "SELECT * FROM $tabla_ejercicios WHERE tema LIKE '[PARCIAL]%' ORDER BY RAND() LIMIT $limite";
            } else {
                $condiciones = [];
                foreach($temas_filtro as $t) { $condiciones[] = "tema LIKE '%$t%'"; }
                $where_clause = implode(" OR ", $condiciones);
                $q = "SELECT * FROM $tabla_ejercicios WHERE ($where_clause) AND tema LIKE '[PARCIAL]%' ORDER BY RAND() LIMIT $limite";
            }
            
            $preguntas = mysqli_query($conn, $q);
            $preguntas_arr = [];
            if ($preguntas) {
                while ($rowP = mysqli_fetch_assoc($preguntas)) { $preguntas_arr[] = $rowP; }
            }
            $total_generadas = count($preguntas_arr);
            $_SESSION['fdc_exam'] = [
                'ids' => array_map(static fn($x) => (int)$x['id'], $preguntas_arr),
                'tabla' => $tabla_ejercicios,
                'historial' => $tabla_historial,
                'dificultad' => $dif_key,
                'created_at' => time(),
            ];
            
            if ($total_generadas == 0):
        ?>
            <div class="box-glass text-center py-5">
                <i class="fas fa-exclamation-triangle text-warning display-1 mb-4"></i>
                <h3 class="fw-bold">Base de datos vacía</h3>
                <p>No se encontraron preguntas [PARCIAL] para los temas de este nivel en el Módulo <?php echo $n_parcial; ?>.</p>
                <a href="parciales.php" class="btn btn-outline-info mt-3">Volver al Menú</a>
            </div>
        <?php else: ?>
            <div class="text-center mb-4">
                <span class="badge bg-info text-dark px-3 py-2 rounded-pill fw-bold">MODO EXAMEN ACTIVO</span>
            </div>
            <form method="POST" id="examForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="paso" value="finalizar">
                <input type="hidden" name="dif" value="<?php echo $dif_key; ?>">
                <input type="hidden" name="num_parcial" value="<?php echo $n_parcial; ?>">
                <?php foreach($preguntas_arr as $p): ?>
                    <div class="q-card">
                        <p class="small text-info text-uppercase mb-2 font-monospace"><i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($p['tema']); ?></p>
                        <h5 class="fw-bold mb-4 lh-base text-white"><?php echo htmlspecialchars($p['pregunta']); ?></h5>
                        <?php 
                            $op = explode(',', $p['metadata']); $op[] = $p['respuesta_correcta']; shuffle($op);
                            foreach($op as $o): if(trim($o)=="") continue;
                        ?>
                            <label class="w-100">
                                <input class="q-input" type="radio" name="respuestas[<?php echo $p['id']; ?>]" value="<?php echo htmlspecialchars(trim($o)); ?>" required onchange="updateProgress()">
                                <div class="opt-label"><?php echo htmlspecialchars(trim($o)); ?></div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
                <div class="text-center mt-5">
                    <button type="submit" class="btn-main shadow-lg">FINALIZAR Y ENVIAR REPORTE</button>
                </div>
            </form>
            <script>
                function updateProgress() {
                    const total = <?php echo $total_generadas; ?>;
                    const answered = document.querySelectorAll('.q-input:checked').length;
                    document.getElementById('pBar').style.width = (answered / total * 100) + '%';
                }
            </script>
        <?php endif; ?>

        <?php 
        // ==========================================
        // PASO 3: REPORTE FINAL
        // ==========================================
        elseif ($paso == 'finalizar'): ?>
            <div class="box-glass text-center py-5 mb-5">
                <div class="display-1 fw-bold <?php echo $puntaje >= 7 ? 'text-success' : 'text-danger'; ?>" style="font-size: 6rem; text-shadow: 0 0 30px rgba(255,255,255,0.1);"><?php echo number_format($puntaje, 1); ?></div>
                <h2 class="fw-bold <?php echo $puntaje >= 7 ? 'text-success' : 'text-danger'; ?>"><?php echo $puntaje >= 7 ? 'APROBADO' : 'DESAPROBADO'; ?></h2>
                <p class="text-white-50">Has completado el diagnóstico con <?php echo $aciertos; ?> aciertos de <?php echo $totales; ?> reactivos.</p>
            </div>
            
            <h4 class="text-white fw-bold mb-4"><i class="fas fa-microscope text-info me-2"></i>Reporte y Auditoría Forense</h4>
            
            <?php foreach($detalles_examen as $detalle): ?>
                <div class="<?php echo $detalle['es_correcta'] ? 'audit-pass' : 'audit-fail'; ?>">
                    <p class="fw-bold mb-3 fs-5"><?php echo htmlspecialchars($detalle['pregunta']); ?></p>
                    <div class="ps-3 border-start border-light border-opacity-25">
                        <p class="small mb-1 opacity-75">Tu respuesta: <span class="fw-bold"><?php echo htmlspecialchars($detalle['tu_respuesta']); ?></span></p>
                        <?php if(!$detalle['es_correcta']): ?>
                            <p class="small text-success fw-bold">Protocolo correcto: <?php echo htmlspecialchars($detalle['correcta']); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if($detalle['justificacion']): ?>
                        <div class="mt-3 p-3 bg-dark bg-opacity-50 rounded small border-start border-info border-4">
                            <strong class="text-info d-block mb-1 text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;"><i class="fas fa-info-circle me-1"></i>Análisis Académico:</strong>
                            <span class="text-white-50 lh-base"><?php echo htmlspecialchars($detalle['justificacion']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="d-flex justify-content-center gap-3 mt-5 flex-wrap">
                <a href="parciales.php" class="btn btn-outline-info rounded-pill px-4 py-3 fw-bold">
                    <i class="fas fa-layer-group me-2"></i>OTRO MÓDULO
                </a>
                <form method="POST" class="m-0">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="paso" value="seleccion">
                    <input type="hidden" name="num_parcial" value="<?php echo $n_parcial; ?>">
                    <button type="submit" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold">
                        <i class="fas fa-redo me-2"></i>REINTENTAR
                    </button>
                </form>
                <a href="../index.php" class="btn btn-primary rounded-pill px-4 py-3 fw-bold" style="background:var(--accent); border:none; color:#020617;">
                    <i class="fas fa-home me-2"></i>SALIR AL INICIO
                </a>
            </div>

        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>