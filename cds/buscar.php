<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';

require_login();

$query = clean_text((string)($_GET['query'] ?? ''), 100);
$search = '%' . $query . '%';

$stmt = mysqli_prepare($conn, 'SELECT id, tema, pregunta, respuesta_correcta FROM ejercicios_cds WHERE pregunta LIKE ? OR tema LIKE ? OR respuesta_correcta LIKE ? ORDER BY id DESC LIMIT 100');
if (!$stmt) {
    http_response_code(500);
    exit('Error interno del servidor.');
}
mysqli_stmt_bind_param($stmt, 'sss', $search, $search, $search);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

function highlight_safe(string $text, string $needle): string {
    $safeText = e($text);
    $needle = trim($needle);
    if ($needle === '') {
        return $safeText;
    }
    $safeNeedle = e($needle);
    return str_ireplace($safeNeedle, "<span class='highlight'>" . $safeNeedle . "</span>", $safeText);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">
<meta charset="UTF-8">
<title>CDS // Motor de Inteligencia Arquitectónica</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
<style>
:root { --bg: #020617; --accent: #facc15; --card: #000000; --border: #1e293b; }
body { background: var(--bg); color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; padding-bottom: 50px; }
.terminal-header { background: var(--card); border-bottom: 4px solid var(--accent); padding: 30px; }
.search-stats { font-family: 'Fira Code', monospace; color: var(--accent); font-size: 0.8rem; opacity: 0.8; }
.result-card { background: var(--card); border: 1px solid var(--border); border-radius: 15px; padding: 25px; margin-bottom: 20px; transition: 0.3s; position: relative; overflow: hidden; }
.result-card:hover { border-color: var(--accent); transform: translateX(10px); }
.result-card::before { content: ""; position: absolute; left: 0; top: 0; height: 100%; width: 4px; background: var(--accent); opacity: 0; transition: 0.3s; }
.result-card:hover::before { opacity: 1; }
.tag-tema { font-family: 'Fira Code', monospace; font-size: 0.7rem; color: var(--accent); border: 1px solid var(--accent); padding: 2px 8px; border-radius: 5px; text-transform: uppercase; }
.code-snippet { background: #0f172a; border-radius: 8px; padding: 15px; font-family: 'Fira Code', monospace; font-size: 0.9rem; color: #94a3b8; margin-top: 10px; border-left: 3px solid #334155; }
.empty-state { text-align: center; padding: 100px 20px; opacity: 0.5; }
.highlight { color: var(--accent); font-weight: 800; }
</style>
</head>
<body>
<header class="terminal-header d-flex justify-content-between align-items-center">
    <div>
        <h2 class="fw-bold mb-0">INTEL_<span style="color:var(--accent)">ENGINE</span></h2>
        <div class="search-stats">SCANNING_DATABASE: "<?php echo e($query); ?>" // STATUS: SUCCESS</div>
    </div>
    <a href="index.php" class="btn btn-outline-warning fw-bold rounded-pill px-4">REINTENTAR CONSULTA</a>
</header>
<div class="container mt-5">
    <?php if (mysqli_num_rows($resultado) > 0): ?>
        <div class="mb-4 opacity-50 small fw-bold text-uppercase tracking-widest">Resultados de la Arquitectura de Conocimiento</div>
        <?php while($row = mysqli_fetch_assoc($resultado)): ?>
            <div class="result-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="tag-tema"><?php echo e($row['tema'] ?? ''); ?></span>
                    <small class="opacity-25 font-monospace">UUID_<?php echo (int)($row['id'] ?? 0); ?></small>
                </div>
                <h5 class="fw-bold mb-3"><?php echo highlight_safe((string)($row['pregunta'] ?? ''), $query); ?></h5>
                <div class="code-snippet"><i class="fas fa-terminal me-2 opacity-50"></i><?php echo e($row['respuesta_correcta'] ?? ''); ?></div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-search-minus display-1 mb-4"></i>
            <h3 class="fw-bold">SIN COINCIDENCIAS ARQUITECTÓNICAS</h3>
            <p>El término buscado no se encuentra en los módulos de Algoritmos, Sintaxis o DevSecOps.</p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
