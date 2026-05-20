<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();

$uid = (int)$_SESSION['user_id'];
$materia_actual = basename(__DIR__); 

// --- LÓGICA INTELIGENTE DE RANKINGS ---
// Capturamos por URL qué ranking quieren ver (ej: mis_notas.php?p=2)
$n_parcial = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$tabla_historial = 'parciales_historial';

if ($n_parcial == 2) { $tabla_historial = 'parciales_historial_p2'; }
elseif ($n_parcial == 3) { $tabla_historial = 'parciales_historial_p3'; }
elseif ($n_parcial == 4) { $tabla_historial = 'parciales_historial_p4'; }

$config = [
    'facil' => ['label' => 'Cadete Operativo', 'color' => '#4ade80', 'glow' => 'rgba(74, 222, 128, 0.4)'],
    'medio' => ['label' => 'Analista Nivel 1', 'color' => '#38bdf8', 'glow' => 'rgba(56, 189, 248, 0.4)'],
    'dificil' => ['label' => 'Investigador Forense', 'color' => '#fbbf24', 'glow' => 'rgba(251, 191, 36, 0.4)'],
    'extremo' => ['label' => 'Root Auditor Senior', 'color' => '#ef4444', 'glow' => 'rgba(239, 68, 68, 0.4)']
];

// Lógica de Competencia: Mejor Nota y Menos Intentos (Apunta a la tabla dinámica)
$rankings = [];
foreach (array_keys($config) as $niv) {
    $rankings[$niv] = [];
    $sqlRank = "SELECT u.nombre, MAX(h.puntaje) as mejor_nota, COUNT(h.id) as intentos
                FROM $tabla_historial h
                JOIN usuarios u ON u.id = h.usuario_id
                WHERE h.materia = ? AND h.dificultad = ?
                GROUP BY u.id
                ORDER BY mejor_nota DESC, intentos ASC, MIN(h.fecha) ASC LIMIT 10";
    $stmtRank = @mysqli_prepare($conn, $sqlRank);
    if ($stmtRank) {
        mysqli_stmt_bind_param($stmtRank, 'ss', $materia_actual, $niv);
        mysqli_stmt_execute($stmtRank);
        $res = mysqli_stmt_get_result($stmtRank);
        while ($row = mysqli_fetch_assoc($res)) { $rankings[$niv][] = $row; }
        mysqli_stmt_close($stmtRank);
    }
}

// Historial personal del usuario para el módulo seleccionado
$historial = false;
$stmtHist = @mysqli_prepare($conn, "SELECT * FROM $tabla_historial WHERE usuario_id = ? AND materia = ? ORDER BY fecha DESC");
if ($stmtHist) {
    mysqli_stmt_bind_param($stmtHist, 'is', $uid, $materia_actual);
    mysqli_stmt_execute($stmtHist);
    $historial = mysqli_stmt_get_result($stmtHist);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">
    <meta charset="UTF-8">
    <title>Elite CyberLab // <?php echo strtoupper($materia_actual); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #020617; }
        body { background: var(--bg); color: #f8fafc; font-family: sans-serif; background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%); min-height: 100vh; padding: 30px; }
        .rank-col { background: rgba(255, 255, 255, 0.02); border-radius: 24px; border: 1px solid rgba(255,255,255,0.05); padding: 15px; height: 100%; }
        .leader-box { text-align: center; padding: 20px; border-radius: 18px; margin-bottom: 20px; border-bottom: 4px solid transparent; }
        .crown { font-size: 2.2rem; filter: drop-shadow(0 0 10px currentColor); }
        .score { font-size: 2.5rem; font-weight: 900; line-height: 1; margin: 10px 0; font-family: monospace; }
        .eff-tag { font-size: 0.6rem; font-weight: 800; background: rgba(56, 189, 248, 0.1); color: #38bdf8; padding: 2px 8px; border-radius: 4px; }
        .list-item { display: flex; justify-content: space-between; padding: 10px; margin-bottom: 5px; background: rgba(255,255,255,0.03); border-radius: 10px; font-size: 0.8rem; }
        .nav-tabs-custom { display: flex; justify-content: center; gap: 15px; margin-bottom: 30px; }
        .tab-btn { padding: 10px 30px; border-radius: 50px; font-weight: bold; border: 1px solid rgba(56, 189, 248, 0.3); color: #38bdf8; text-decoration: none; transition: 0.3s; }
        .tab-btn:hover { background: rgba(56, 189, 248, 0.1); color: #38bdf8; }
        .tab-btn.active { background: #38bdf8; color: #020617; border-color: #38bdf8; box-shadow: 0 0 15px rgba(56, 189, 248, 0.4); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="index.php" class="btn btn-outline-info rounded-pill px-4 fw-bold">TERMINAL</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0">SALÓN DE LA FAMA: <?php echo strtoupper($materia_actual); ?></h2>
                <small class="text-info">CRITERIO: NOTA + EFICIENCIA</small>
            </div>
        </div>

        <div class="nav-tabs-custom">
            <a href="?p=1" class="tab-btn <?php echo ($n_parcial == 1) ? 'active' : ''; ?>"><i class="fas fa-trophy me-2"></i>MÓDULO 1</a>
            <a href="?p=2" class="tab-btn <?php echo ($n_parcial == 2) ? 'active' : ''; ?>"><i class="fas fa-trophy me-2"></i>MÓDULO 2</a>
            <a href="?p=3" class="tab-btn <?php echo ($n_parcial == 3) ? 'active' : ''; ?>"><i class="fas fa-trophy me-2"></i>MÓDULO 3</a>
            <a href="?p=4" class="tab-btn <?php echo ($n_parcial == 4) ? 'active' : ''; ?>"><i class="fas fa-trophy me-2"></i>MÓDULO 4</a>
        </div>

        <div class="row g-3 mb-5">
            <?php foreach ($config as $niv => $c): ?>
            <div class="col-xl-3 col-md-6">
                <div class="rank-col">
                    <?php $top = isset($rankings[$niv][0]) ? $rankings[$niv][0] : null; ?>
                    <div class="leader-box" style="background: <?php echo $c['color']; ?>05; border-color: <?php echo $c['color']; ?>;">
                        <i class="fas fa-crown crown" style="color: <?php echo $c['color']; ?>;"></i>
                        <div class="mt-2 small fw-bold opacity-50"><?php echo strtoupper($c['label']); ?></div>
                        <?php if($top): ?>
                            <div class="score" style="color: <?php echo $c['color']; ?>; text-shadow: 0 0 15px <?php echo $c['glow']; ?>;"><?php echo number_format($top['mejor_nota'], 1); ?></div>
                            <div class="fw-bold text-truncate"><?php echo htmlspecialchars($top['nombre']); ?></div>
                            <span class="eff-tag">EFICIENCIA: <?php echo $top['intentos']; ?> i</span>
                        <?php else: ?>
                            <div class="score opacity-10">--</div><div class="opacity-25">VACANTE</div>
                        <?php endif; ?>
                    </div>

                    <?php for($i=1; $i<10; $i++): $fol = isset($rankings[$niv][$i]) ? $rankings[$niv][$i] : null; ?>
                    <div class="list-item">
                        <span class="opacity-25 fw-bold"><?php echo ($i+1); ?>.</span>
                        <?php if($fol): ?>
                            <span class="flex-grow-1 ms-2 text-truncate"><?php echo htmlspecialchars($fol['nombre']); ?></span>
                            <span class="fw-bold mx-2" style="color: <?php echo $c['color']; ?>;"><?php echo number_format($fol['mejor_nota'], 1); ?></span>
                            <span class="opacity-25" style="font-size: 0.6rem;">(<?php echo $fol['intentos']; ?>i)</span>
                        <?php else: ?>
                            <span class="opacity-10 ms-2">Disponible...</span>
                        <?php endif; ?>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script>
    // Blindaje de seguridad
    document.addEventListener('contextmenu', function(e) { e.preventDefault(); }, false);
    document.onkeydown = function(e) {
        if (e.keyCode == 123) return false;
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) return false;
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) return false;
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) return false;
        if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) return false;
    };
    </script>
</body>
</html>