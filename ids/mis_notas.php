<?php
include '../db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

$uid = $_SESSION['user_id'];

// --- LÓGICA INTELIGENTE DE RANKINGS (IDS) ---
$n_parcial = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$tabla_historial = 'parciales_historial_ids';

if ($n_parcial == 2) { $tabla_historial = 'parciales_historial_ids_p2'; }
elseif ($n_parcial == 3) { $tabla_historial = 'parciales_historial_ids_p3'; }
elseif ($n_parcial == 4) { $tabla_historial = 'parciales_historial_ids_p4'; }

// Configuración de visuales combinando los roles de IDS
$config = [
    'facil' => ['label' => 'Operador (Nivel 1)', 'color' => '#4ade80', 'glow' => 'rgba(74, 222, 128, 0.4)'],
    'medio' => ['label' => 'Analista (Nivel 2)', 'color' => '#38bdf8', 'glow' => 'rgba(56, 189, 248, 0.4)'],
    'dificil' => ['label' => 'Arquitecto (Nivel 3)', 'color' => '#fbbf24', 'glow' => 'rgba(251, 191, 36, 0.4)'],
    'extremo' => ['label' => 'Auditor Senior (Nivel 4)', 'color' => '#ef4444', 'glow' => 'rgba(239, 68, 68, 0.4)']
];

// Lógica de Competencia: Apunta a la tabla dinámica de IDS
$rankings = [];
foreach (array_keys($config) as $niv) {
    $q = "SELECT u.nombre, MAX(h.puntaje) as mejor_nota, COUNT(h.id) as intentos 
          FROM $tabla_historial h 
          JOIN usuarios u ON u.id = h.usuario_id 
          WHERE h.dificultad = '$niv' 
          GROUP BY u.id 
          ORDER BY mejor_nota DESC, intentos ASC LIMIT 10";
    $res = @mysqli_query($conn, $q);
    $rankings[$niv] = [];
    if($res){
        while($row = mysqli_fetch_assoc($res)) { $rankings[$niv][] = $row; }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">    
    <meta charset="UTF-8">
    <title>Elite CyberLab // SISTEMAS DE INFORMACIÓN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #020617; --accent: #a855f7; }
        body { background: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%); min-height: 100vh; padding: 30px; }
        
        .rank-col { background: rgba(255, 255, 255, 0.02); border-radius: 24px; border: 1px solid rgba(255,255,255,0.05); padding: 15px; height: 100%; }
        .leader-box { text-align: center; padding: 20px; border-radius: 18px; margin-bottom: 20px; border-bottom: 4px solid transparent; }
        .crown { font-size: 2.2rem; filter: drop-shadow(0 0 10px currentColor); }
        .score { font-size: 2.5rem; font-weight: 900; line-height: 1; margin: 10px 0; font-family: monospace; }
        .eff-tag { font-size: 0.6rem; font-weight: 800; background: rgba(56, 189, 248, 0.1); color: #38bdf8; padding: 4px 8px; border-radius: 4px; }
        .list-item { display: flex; justify-content: space-between; padding: 10px; margin-bottom: 5px; background: rgba(255,255,255,0.03); border-radius: 10px; font-size: 0.85rem; transition: 0.3s; }
        .list-item:hover { background: rgba(255,255,255,0.08); transform: translateX(5px); }

        /* Botones de Navegación */
        .nav-tabs-custom { display: flex; justify-content: center; flex-wrap: wrap; gap: 15px; margin-bottom: 40px; }
        .tab-btn { padding: 10px 30px; border-radius: 50px; font-weight: bold; border: 1px solid rgba(168, 85, 247, 0.3); color: var(--accent); text-decoration: none; transition: 0.3s; }
        .tab-btn:hover { background: rgba(168, 85, 247, 0.1); color: var(--accent); }
        .tab-btn.active { background: var(--accent); color: #020617; border-color: var(--accent); box-shadow: 0 0 15px rgba(168, 85, 247, 0.4); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="index.php" class="btn btn-outline-info rounded-pill px-4 fw-bold"><i class="fas fa-arrow-left me-2"></i>DASHBOARD</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0">SALÓN DE LA FAMA: IDS 2026</h2>
                <small class="text-info tracking-widest text-uppercase">CRITERIO: NOTA + EFICIENCIA (INTENTOS)</small>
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
                    <div class="leader-box" style="background: <?php echo $c['color']; ?>08; border-color: <?php echo $c['color']; ?>;">
                        <i class="fas fa-crown crown" style="color: <?php echo $c['color']; ?>;"></i>
                        <div class="mt-2 small fw-bold opacity-75 text-uppercase"><?php echo $c['label']; ?></div>
                        
                        <?php if($top): ?>
                            <div class="score" style="color: <?php echo $c['color']; ?>; text-shadow: 0 0 15px <?php echo $c['glow']; ?>;"><?php echo number_format($top['mejor_nota'], 1); ?></div>
                            <div class="fw-bold fs-5 text-truncate text-white mb-2"><?php echo htmlspecialchars($top['nombre']); ?></div>
                            <span class="eff-tag" style="background: <?php echo $c['color']; ?>20; color: <?php echo $c['color']; ?>;">
                                <i class="fas fa-bolt me-1"></i>EFICIENCIA: <?php echo $top['intentos']; ?> i
                            </span>
                        <?php else: ?>
                            <div class="score opacity-10">--</div><div class="opacity-25 font-monospace">VACANTE</div>
                        <?php endif; ?>
                    </div>

                    <?php for($i=1; $i<10; $i++): $fol = isset($rankings[$niv][$i]) ? $rankings[$niv][$i] : null; ?>
                    <div class="list-item">
                        <span class="opacity-50 fw-bold" style="width: 20px;"><?php echo ($i+1); ?>.</span>
                        <?php if($fol): ?>
                            <span class="flex-grow-1 ms-2 text-truncate fw-bold text-light"><?php echo htmlspecialchars($fol['nombre']); ?></span>
                            <span class="fw-bold mx-2" style="color: <?php echo $c['color']; ?>;"><?php echo number_format($fol['mejor_nota'], 1); ?></span>
                            <span class="opacity-50 font-monospace" style="font-size: 0.7rem;">(<?php echo $fol['intentos']; ?>i)</span>
                        <?php else: ?>
                            <span class="opacity-25 ms-2 font-monospace">Disponible...</span>
                        <?php endif; ?>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => {
            if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode)) || (e.ctrlKey && e.keyCode == 85)) return false;
        };
    </script>
</body>
</html>