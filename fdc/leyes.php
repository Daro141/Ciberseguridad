<?php
include '../db.php'; 

// Verificación de seguridad
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

// Traemos todas las leyes de la base de datos
$leyes = [];
$check = mysqli_query($conn, "SHOW TABLES LIKE 'marco_legal'");
if ($check && mysqli_num_rows($check) > 0) {
    $res = mysqli_query($conn, "SELECT * FROM marco_legal ORDER BY nombre_norma ASC");
    if($res) {
        while($row = mysqli_fetch_assoc($res)) {
            $leyes[] = $row;
        }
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Plexo Jurídico</title>
    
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

        .navbar-main { padding: 1rem 2.5rem; border-bottom: 1px solid var(--glass-border); background: rgba(2, 6, 23, 0.7); backdrop-filter: blur(15px); z-index: 1000; }

        .search-hero { background: var(--glass-base); border: 1px solid var(--glass-border); border-radius: 20px; padding: 25px; backdrop-filter: blur(12px); margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .search-cli { background: rgba(0, 0, 0, 0.3); border: 1px solid var(--glass-border); border-radius: 14px; padding: 15px 25px; display: flex; align-items: center; }
        .search-cli input { background: transparent; border: none; color: white; width: 100%; outline: none; font-size: 1.1rem; }
        .search-cli:focus-within { border-color: var(--accent-cyan); }

        .box-glass { background: var(--glass-base); border: 1px solid var(--glass-border); border-radius: 20px; padding: 25px; backdrop-filter: blur(12px); margin-bottom: 25px; transition: 0.3s; }
        .box-glass:hover { border-color: rgba(56, 189, 248, 0.2); transform: translateY(-3px); }

        .ley-title { font-family: 'Fira Code', monospace; color: var(--accent-cyan); font-size: 1.1rem; }
        .ley-art { font-size: 1.3rem; font-weight: 800; color: white; margin-bottom: 20px; }

        .nav-pills .nav-link { color: #94a3b8; border-radius: 10px; padding: 8px 20px; font-weight: 600; font-size: 0.9rem; transition: 0.3s; }
        .nav-pills .nav-link:hover { color: white; background: rgba(255,255,255,0.05); }
        .nav-pills .nav-link.active { background: rgba(56, 189, 248, 0.1); color: var(--accent-cyan); border: 1px solid rgba(56, 189, 248, 0.3); }
        
        .tab-content { background: rgba(0,0,0,0.2); border: 1px solid var(--glass-border); border-radius: 14px; padding: 20px; margin-top: 15px; }
        .ley-texto { color: #cbd5e1; font-size: 0.95rem; line-height: 1.7; }

        .resumen-box { border-left: 4px solid var(--accent-cyan); padding-left: 15px; }

        @media (max-width: 992px) { .navbar-main { padding: 1rem; } .nav-pills { flex-direction: column; gap: 10px; } }
    </style>
</head>
<body>

    <nav class="navbar navbar-main mb-4">
        <div class="container-fluid">
            <a href="index.php" class="text-decoration-none text-white fw-bold d-flex align-items-center">
                <i class="fas fa-arrow-left me-3 text-info"></i> Volver a Terminal
            </a>
            <div class="text-end">
                <div class="small fw-bold text-info">PLEXO JURÍDICO</div>
                <div class="text-white-50" style="font-size: 0.65rem;">Base de Datos Legal</div>
            </div>
        </div>
    </nav>

    <div class="container max-w-5xl pb-5">
        
        <div class="search-hero">
            <h6 class="fw-bold text-uppercase small text-secondary mb-3" style="letter-spacing: 2px;"><i class="fas fa-filter me-2"></i>Filtro Forense Local</h6>
            <div class="search-cli">
                <span class="me-3 opacity-50" style="font-family: 'Fira Code';">>></span>
                <input type="text" id="filtroLeyes" onkeyup="filtrarLeyes()" placeholder="Filtrar por Ley, Artículo o palabra clave..." autocomplete="off">
                <i class="fas fa-search fs-5 text-info"></i>
            </div>
        </div>

        <div id="contenedorLeyes">
            <?php if(empty($leyes)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-folder-open display-1 opacity-25 mb-3"></i>
                    <h5 class="text-white fw-bold">Repositorio Vacío</h5>
                    <p class="text-secondary">Aún no se ha inyectado normativa desde la consola Root.</p>
                </div>
            <?php else: ?>
                <?php foreach($leyes as $ley): ?>
                    <div class="box-glass ley-card">
                        <div class="ley-title"><i class="fas fa-book me-2"></i><?php echo htmlspecialchars($ley['nombre_norma']); ?></div>
                        <div class="ley-art"><?php echo htmlspecialchars($ley['articulo']); ?></div>

                        <ul class="nav nav-pills" id="pills-tab-<?php echo $ley['id']; ?>" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#texto-<?php echo $ley['id']; ?>">
                                    <i class="fas fa-align-left me-2"></i>Texto Completo
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="pill" data-bs-target="#resumen-<?php echo $ley['id']; ?>">
                                    <i class="fas fa-brain me-2"></i>Análisis / Resumen
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active ley-texto" id="texto-<?php echo $ley['id']; ?>">
                                <?php echo nl2br(htmlspecialchars($ley['contenido'])); ?>
                            </div>
                            
                            <div class="tab-pane fade ley-texto" id="resumen-<?php echo $ley['id']; ?>">
                                <?php if(!empty($ley['resumen'])): ?>
                                    <div class="resumen-box">
                                        <div class="text-info small fw-bold mb-2 text-uppercase">Notas del Administrador:</div>
                                        <?php echo nl2br(htmlspecialchars($ley['resumen'])); ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-secondary text-center py-3">
                                        <i class="fas fa-info-circle mb-2"></i><br>
                                        No hay un resumen disponible para esta normativa.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filtrarLeyes() {
            let input = document.getElementById("filtroLeyes").value.toLowerCase();
            let tarjetas = document.querySelectorAll(".ley-card");
            
            tarjetas.forEach(t => {
                let texto = t.innerText.toLowerCase();
                if(texto.includes(input)) { t.style.display = "block"; } 
                else { t.style.display = "none"; }
            });
        }
    </script>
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