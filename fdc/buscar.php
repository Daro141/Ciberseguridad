<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();

$busqueda = "";
$resultados = [];

if (isset($_GET['query']) && trim((string)$_GET['query']) !== '') {
    $busqueda = clean_text((string)$_GET['query'], 100);
    $like = '%' . $busqueda . '%';
    $stmt = mysqli_prepare($conn, "SELECT * FROM marco_legal WHERE nombre_norma LIKE ? OR articulo LIKE ? OR contenido LIKE ? ORDER BY nombre_norma ASC LIMIT 100");
    mysqli_stmt_bind_param($stmt, 'sss', $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $resultados[] = $row;
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Búsqueda Forense</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-deep: #020617; 
            --glass-base: rgba(15, 23, 42, 0.6); 
            --glass-border: rgba(255, 255, 255, 0.05);
            --accent-cyan: #38bdf8;
            --text-main: #f8fafc;
        }

        body { 
            background-color: var(--bg-deep); 
            color: var(--text-main); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%);
        }

        .navbar-main {
            padding: 1rem 2.5rem;
            border-bottom: 1px solid var(--glass-border);
            background: rgba(2, 6, 23, 0.7);
            backdrop-filter: blur(15px);
        }

        .search-hero {
            background: var(--glass-base);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            padding: 30px;
            backdrop-filter: blur(12px);
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .search-cli {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid var(--glass-border);
            border-radius: 14px;
            padding: 15px 25px;
            display: flex; align-items: center;
        }
        .search-cli input { background: transparent; border: none; color: white; width: 100%; outline: none; font-size: 1.1rem; }
        .search-cli:focus-within { border-color: var(--accent-cyan); box-shadow: 0 0 15px rgba(56, 189, 248, 0.1); }

        .result-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--glass-border);
            border-left: 4px solid var(--accent-cyan);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        .result-card:hover {
            background: rgba(56, 189, 248, 0.05);
            transform: translateX(5px);
        }

        .norm-title { font-family: 'Fira Code', monospace; color: var(--accent-cyan); font-size: 0.9rem; margin-bottom: 10px; }
        .norm-content { color: #cbd5e1; font-size: 0.95rem; line-height: 1.6; }
        
        .highlight { background-color: rgba(56, 189, 248, 0.3); color: white; padding: 0 3px; border-radius: 3px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-main">
        <div class="container-fluid">
            <a href="index.php" class="text-decoration-none text-white fw-bold d-flex align-items-center">
                <i class="fas fa-arrow-left me-3 text-info"></i> Volver a la Terminal
            </a>
            <div class="text-end">
                <div class="small fw-bold text-info">MÓDULO DE CONSULTA</div>
                <div class="text-white-50" style="font-size: 0.65rem; text-transform: uppercase;">Base de Datos Legal</div>
            </div>
        </div>
    </nav>

    <div class="container max-w-4xl">
        
        <div class="search-hero shadow-lg">
            <form action="buscar.php" method="GET">
                <h6 class="fw-bold text-uppercase small text-secondary mb-3" style="letter-spacing: 2px;">
                    <i class="fas fa-search me-2"></i>Parámetro de Búsqueda
                </h6>
                <div class="search-cli">
                    <span class="me-3 opacity-50" style="font-family: 'Fira Code';">>></span>
                    <input type="text" name="query" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Ej: Ley 26.388, Phishing, Art. 153..." required autocomplete="off">
                    <button type="submit" class="btn btn-link text-info p-0"><i class="fas fa-arrow-right fs-5"></i></button>
                </div>
            </form>
        </div>

        <?php if ($busqueda !== ""): ?>
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h5 class="fw-bold text-white mb-0">Resultados para: <span class="text-info">"<?php echo htmlspecialchars($busqueda); ?>"</span></h5>
                <span class="badge bg-secondary bg-opacity-25 border border-secondary text-white px-3 py-2">
                    <?php echo count($resultados); ?> coincidencias
                </span>
            </div>

            <?php if (count($resultados) > 0): ?>
                <?php foreach ($resultados as $res): 
                    // Función simple para resaltar la palabra buscada
                    $contenido = htmlspecialchars($res['contenido']);
                    $contenido_resaltado = preg_replace("/(" . preg_quote($busqueda, '/') . ")/i", "<span class='highlight'>$1</span>", $contenido);
                ?>
                    <div class="result-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="norm-title">
                                <i class="fas fa-file-contract me-2"></i><?php echo htmlspecialchars($res['nombre_norma']); ?> // <span class="text-white"><?php echo htmlspecialchars($res['articulo']); ?></span>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 small"><i class="fas fa-check-circle me-1"></i>Vigente</span>
                        </div>
                        <div class="norm-content">
                            <?php echo nl2br($contenido_resaltado); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="display-1 text-secondary opacity-25 mb-3"><i class="fas fa-folder-open"></i></div>
                    <h5 class="fw-bold text-white">No se encontraron registros</h5>
                    <p class="text-secondary">La consulta "<?php echo htmlspecialchars($busqueda); ?>" no arrojó resultados en la base de datos de la cátedra.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>
<script>
    // Bloquear el menú contextual (click derecho)
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    }, false);

    // Bloquear atajos de teclado para inspeccionar código
    document.onkeydown = function(e) {
        // F12
        if (event.keyCode == 123) {
            return false;
        }
        // Ctrl+Shift+I (Inspeccionar)
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
            return false;
        }
        // Ctrl+Shift+C (Inspeccionar elemento)
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
            return false;
        }
        // Ctrl+Shift+J (Consola)
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
            return false;
        }
        // Ctrl+U (Ver código fuente)
        if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
            return false;
        }
    };
</script>
</body>
</html>