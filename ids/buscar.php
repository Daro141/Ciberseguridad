<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();

// 🛡️ LIMPIEZA DE BÚSQUEDA Y SQLi PROTECTION
$query = clean_text((string)($_GET['query'] ?? ''), 100);
$materia_local = basename(dirname(__FILE__)); // Detecta 'ids'
$search_term = "%" . $query . "%";

// BÚSQUEDA INTEGRADA EN 3 TABLAS CON PREPARED STATEMENTS
$stmt_ej = mysqli_prepare($conn, "SELECT * FROM ejercicios WHERE materia = ? AND (pregunta LIKE ? OR tema LIKE ?)");
mysqli_stmt_bind_param($stmt_ej, "sss", $materia_local, $search_term, $search_term);
mysqli_stmt_execute($stmt_ej);
$res_ejercicios = mysqli_stmt_get_result($stmt_ej);

$stmt_ley = mysqli_prepare($conn, "SELECT * FROM marco_legal WHERE materia = ? AND (nombre_norma LIKE ? OR descripcion LIKE ?)");
mysqli_stmt_bind_param($stmt_ley, "sss", $materia_local, $search_term, $search_term);
mysqli_stmt_execute($stmt_ley);
$res_leyes = mysqli_stmt_get_result($stmt_ley);

$stmt_bib = mysqli_prepare($conn, "SELECT * FROM biblioteca WHERE materia = ? AND titulo LIKE ?");
mysqli_stmt_bind_param($stmt_bib, "ss", $materia_local, $search_term);
mysqli_stmt_execute($stmt_bib);
$res_biblioteca = mysqli_stmt_get_result($stmt_bib);

// 🛡️ SANITIZACIÓN PARA HTML
$query_seguro = htmlspecialchars($query, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">
    <meta charset="UTF-8">
    <title>IDS // Resultados de Búsqueda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #020617; --accent: #a855f7; }
        body { background: var(--bg); color: #f8fafc; font-family: sans-serif; background-image: radial-gradient(at 0% 0%, rgba(168, 85, 247, 0.08) 0px, transparent 50%); min-height: 100vh; }
        .box-glass { background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 24px; padding: 25px; backdrop-filter: blur(15px); }
        .result-card { background: rgba(255, 255, 255, 0.02); border-left: 3px solid var(--accent); padding: 15px; margin-bottom: 15px; border-radius: 0 12px 12px 0; transition: 0.3s; }
        .result-card:hover { background: rgba(168, 85, 247, 0.05); transform: translateX(5px); }
        .tag-cat { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; color: var(--accent); font-weight: 800; }
    </style>
</head>
<body class="py-4">
    <div class="container">
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="index.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">VOLVER</a>
            <h4 class="fw-bold mb-0">Resultados para: <span style="color: var(--accent);"><?php echo $query_seguro; ?></span></h4>
        </nav>

        <?php if(mysqli_num_rows($res_ejercicios) == 0 && mysqli_num_rows($res_leyes) == 0 && mysqli_num_rows($res_biblioteca) == 0): ?>
            <div class="box-glass text-center py-5">
                <i class="fas fa-search-minus mb-3 opacity-25" style="font-size: 3rem;"></i>
                <h5>No se encontraron nodos de información con ese criterio.</h5>
                <p class="small text-secondary">Probá buscando "Binario", "OSI", "SDLC" o "Ley 25.326".</p>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-12">
                <?php while($l = mysqli_fetch_assoc($res_leyes)): ?>
                    <div class="box-glass mb-3">
                        <div class="tag-cat"><i class="fas fa-gavel me-1"></i> Marco Legal</div>
                        <h5 class="fw-bold mt-2"><?php echo htmlspecialchars($l['nombre_norma'], ENT_QUOTES, 'UTF-8'); ?></h5>
                        <p class="small text-secondary mb-0"><?php echo htmlspecialchars($l['descripcion'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <a href="leyes.php" class="btn btn-sm btn-link text-decoration-none p-0 mt-2" style="color: var(--accent);">Ver en módulo leyes</a>
                    </div>
                <?php endwhile; ?>

                <?php while($e = mysqli_fetch_assoc($res_ejercicios)): ?>
                    <div class="box-glass mb-3">
                        <div class="tag-cat"><i class="fas fa-microchip me-1"></i> Ejercicio / Simulador</div>
                        <h6 class="fw-bold mt-2"><?php echo htmlspecialchars($e['pregunta'], ENT_QUOTES, 'UTF-8'); ?></h6>
                        <span class="badge bg-dark text-secondary"><?php echo htmlspecialchars($e['tema'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                <?php endwhile; ?>

                <?php while($b = mysqli_fetch_assoc($res_biblioteca)): ?>
                    <div class="box-glass mb-3">
                        <div class="tag-cat"><i class="fas fa-file-pdf me-1"></i> Biblioteca Técnica</div>
                        <h6 class="fw-bold mt-2"><?php echo htmlspecialchars($b['titulo'], ENT_QUOTES, 'UTF-8'); ?></h6>
                        <?php $safeArchivo = safe_public_file_url('../uploads', (string)($b['archivo'] ?? ''), ['pdf','doc','docx','ppt','pptx','xls','xlsx','txt']); ?>
                        <?php if ($safeArchivo !== ''): ?><a href="<?php echo e($safeArchivo); ?>" target="_blank" class="btn btn-sm btn-outline-light rounded-pill mt-2" rel="noopener">Descargar</a><?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>