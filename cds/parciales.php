<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador de Parciales // CyberLab CDS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg-deep: #020617; --glass-base: rgba(15, 23, 42, 0.65); --accent-yellow: #facc15; --text-main: #f8fafc; }
        body { background-color: var(--bg-deep); color: var(--text-main); font-family: 'Plus Jakarta Sans', sans-serif; }
        .box-glass { background: var(--glass-base); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px; padding: 30px; backdrop-filter: blur(16px); }
        .option-btn { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; padding: 15px 20px; width: 100%; text-align: left; color: white; transition: 0.3s; margin-bottom: 10px; cursor: pointer; }
        .option-btn:hover { background: rgba(250, 204, 21, 0.1); border-color: var(--accent-yellow); }
        .option-btn.selected { background: var(--accent-yellow); color: #000; font-weight: bold; }
        .dread-badge { font-size: 0.75rem; padding: 5px 10px; border-radius: 50px; letter-spacing: 1px; text-transform: uppercase; font-weight: 800; }
        .bg-rojo { background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; }
    </style>
</head>
<body>
    <div class="container py-5 max-w-4xl">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary border-opacity-25 pb-3">
            <div>
                <h2 class="fw-bold mb-0"><i class="fas fa-vial-circle-check text-warning me-3"></i>Auditoría Técnica SDLC</h2>
                <span class="text-white-50 small">Evaluación de Conceptos de Desarrollo y Ciberseguridad</span>
            </div>
            <a href="index.php" class="btn btn-sm btn-outline-light rounded-pill px-4"><i class="fas fa-times me-2"></i>Cerrar Simulación</a>
        </div>

        <div class="box-glass mb-4">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <span class="dread-badge bg-rojo"><i class="fas fa-fire me-1"></i> CRÍTICO (DREAD: 9.5)</span>
                <span class="text-white-50 fw-bold">Pregunta 1 de 10</span>
            </div>
            
            <h4 class="fw-bold mb-4">¿Por qué la instrucción <code>password_hash()</code> en PHP nativo mitiga los ataques masivos de descifrado en comparación con algoritmos tradicionales (md5, sha1)?</h4>
            
            <div class="options-container">
                <button class="option-btn">A) Porque cifra los datos de forma simétrica bidireccional.</button>
                <button class="option-btn">B) Porque bloquea el puerto 3306 de la base de datos automáticamente.</button>
                <button class="option-btn">C) Porque impide que el navegador interprete código inyectado XSS.</button>
                <button class="option-btn border-warning text-warning" style="background: rgba(250, 204, 21, 0.05);">
                    <i class="fas fa-check-circle me-2"></i>D) Porque utiliza por defecto el algoritmo robusto Blowfish e integra una sal (Salt) aleatoria única por cada registro.
                </button>
            </div>

            <div class="mt-4 p-4 rounded-3 border border-success border-opacity-25 bg-success bg-opacity-10">
                <h6 class="fw-bold text-success"><i class="fas fa-info-circle me-2"></i>Justificación de Seguridad:</h6>
                <p class="small text-white-75 mb-0">La sal (Salt) incorporada asegura que contraseñas idénticas generen hashes completamente diferentes en la base de datos, neutralizando el uso de tablas precalculadas (Rainbow Tables). Esto obliga a un atacante a realizar ataques de fuerza bruta individuales por cada usuario.</p>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button class="btn btn-warning fw-bold px-5 py-2 rounded-pill text-dark shadow">SIGUIENTE AUDITORÍA <i class="fas fa-arrow-right ms-2"></i></button>
        </div>
    </div>
    <script>
    // 1. Bloquear el clic derecho (menú contextual)
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    }, false);

    // 2. Bloquear atajos de teclado para herramientas de desarrollador
    document.onkeydown = function(e) {
        // Bloquear F12
        if (e.keyCode == 123) { 
            return false; 
        }
        // Bloquear Ctrl + Shift + I (Inspector), C (Consola), J (Descargas/Consola)
        if (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode)) { 
            return false; 
        }
        // Bloquear Ctrl + U (Ver código fuente)
        if (e.ctrlKey && e.keyCode == 85) { 
            return false; 
        }
    };
</script>
</body>
</html>