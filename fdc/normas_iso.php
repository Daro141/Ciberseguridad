<?php
include '../db.php'; 

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

// Consulta para traer las normas organizadas
$query = "SELECT * FROM normas_iso ORDER BY categoria, codigo ASC";
$res = mysqli_query($conn, $query);
$normas = [];
if($res) { while($row = mysqli_fetch_assoc($res)) { $normas[] = $row; } }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Repositorio ISO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #020617; --glass: rgba(15, 23, 42, 0.6); --border: rgba(255, 255, 255, 0.05); --cyan: #38bdf8; }
        body { background: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%); min-height: 100vh; }
        .navbar-main { padding: 1rem 2.5rem; border-bottom: 1px solid var(--border); background: rgba(2, 6, 23, 0.7); backdrop-filter: blur(15px); }
        .box-glass { background: var(--glass); border: 1px solid var(--border); border-radius: 20px; padding: 25px; backdrop-filter: blur(12px); transition: 0.3s; margin-bottom: 20px; }
        .box-glass:hover { border-color: rgba(56, 189, 248, 0.2); transform: translateY(-3px); }
        .iso-tag { font-family: 'Fira Code', monospace; color: var(--cyan); font-size: 0.8rem; background: rgba(56, 189, 248, 0.1); padding: 4px 12px; border-radius: 6px; }
        .search-cli { background: rgba(0, 0, 0, 0.3); border: 1px solid var(--border); border-radius: 14px; padding: 12px 20px; display: flex; align-items: center; margin-bottom: 30px; }
        .search-cli input { background: transparent; border: none; color: white; width: 100%; outline: none; }
    </style>
</head>
<body>
    <nav class="navbar navbar-main mb-4">
        <div class="container-fluid">
            <a href="index.php" class="text-decoration-none text-white fw-bold d-flex align-items-center"><i class="fas fa-arrow-left me-3 text-info"></i> Volver</a>
            <span class="text-info small fw-bold">REPOSITORIO ISO/IEC</span>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="search-cli">
            <span class="me-3 opacity-50">>></span>
            <input type="text" id="isoSearch" onkeyup="filterISO()" placeholder="Buscar norma (ej: 27035 o nube)...">
            <i class="fas fa-search text-info"></i>
        </div>

        <div class="row" id="isoGrid">
            <?php foreach($normas as $n): ?>
            <div class="col-md-6 iso-card" data-content="<?php echo strtolower($n['codigo'].' '.$n['titulo'].' '.$n['descripcion']); ?>">
                <div class="box-glass h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="iso-tag"><?php echo $n['codigo']; ?></span>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 small"><?php echo $n['categoria']; ?></span>
                    </div>
                    <h5 class="fw-bold mb-2"><?php echo $n['titulo']; ?></h5>
                    <p class="small text-secondary mb-0"><?php echo $n['descripcion']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        function filterISO() {
            let input = document.getElementById('isoSearch').value.toLowerCase();
            document.querySelectorAll('.iso-card').forEach(card => {
                card.style.display = card.dataset.content.includes(input) ? 'block' : 'none';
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