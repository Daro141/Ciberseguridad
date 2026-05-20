<?php
include '../db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

// Separamos las consultas usando "LIKE" para no tener que crear columnas nuevas en la BD
$query_leyes = "SELECT * FROM leyes_ids WHERE nombre_norma LIKE '%Ley%' ORDER BY nombre_norma ASC";
$res_leyes = mysqli_query($conn, $query_leyes);

$query_iso = "SELECT * FROM leyes_ids WHERE nombre_norma LIKE '%ISO%' ORDER BY nombre_norma ASC";
$res_iso = mysqli_query($conn, $query_iso);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">    
    <meta charset="UTF-8">
    <title>IDS // Marco Normativo y Estándares</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #020617; --glass: rgba(15, 23, 42, 0.7); --accent: #a855f7; }
        body { 
            background: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; 
            background-image: radial-gradient(at 0% 0%, rgba(168, 85, 247, 0.08) 0px, transparent 50%); 
            min-height: 100vh; padding-bottom: 50px;
        }
        .box-glass { background: var(--glass); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 28px; padding: 35px; margin-bottom: 30px; backdrop-filter: blur(15px); }
        .law-card { 
            background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); 
            border-radius: 22px; padding: 25px; height: 100%; transition: 0.3s;
        }
        .law-card:hover { border-color: var(--accent); background: rgba(168, 85, 247, 0.05); transform: translateY(-3px); }
        .icon-ley { color: var(--accent); font-size: 1.5rem; }
        .icon-iso { color: #38bdf8; font-size: 1.5rem; }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="index.php" class="btn btn-outline-light rounded-pill px-4 fw-bold shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>VOLVER
            </a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">Gobernanza y Compliance</h2>
                <small class="opacity-50 text-uppercase tracking-widest">Marco Normativo IDS</small>
            </div>
        </nav>

        <div class="box-glass">
            <h4 class="fw-bold mb-4" style="color: var(--accent);">
                <i class="fas fa-balance-scale me-2"></i>Marco Legal Nacional
            </h4>
            <div class="row g-4">
                <?php while($row = mysqli_fetch_assoc($res_leyes)): ?>
                <div class="col-md-6">
                    <div class="law-card">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-gavel icon-ley me-3"></i>
                            <h5 class="fw-bold mb-0" style="color: var(--accent);"><?php echo htmlspecialchars($row['nombre_norma']); ?></h5>
                        </div>
                        <p class="small text-secondary mb-0"><?php echo nl2br(htmlspecialchars($row['descripcion'])); ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="box-glass">
            <h4 class="fw-bold mb-4 text-info">
                <i class="fas fa-globe me-2"></i>Estándares Internacionales (ISO)
            </h4>
            <div class="row g-4">
                <?php while($row = mysqli_fetch_assoc($res_iso)): ?>
                <div class="col-md-4">
                    <div class="law-card" style="border-color: rgba(56, 189, 248, 0.1);">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-shield-alt icon-iso me-3"></i>
                            <h5 class="fw-bold mb-0 text-info"><?php echo htmlspecialchars($row['nombre_norma']); ?></h5>
                        </div>
                        <p class="small text-secondary mb-0"><?php echo nl2br(htmlspecialchars($row['descripcion'])); ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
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