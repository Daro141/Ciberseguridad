<?php
include '../db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CDS // Lógica y Algoritmos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@500&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #020617; --accent: #facc15; --glass: rgba(15, 23, 42, 0.7); }
        body { background: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; background-image: radial-gradient(at 0% 0%, rgba(250, 204, 21, 0.08) 0px, transparent 50%); min-height: 100vh; }
        .navbar-cds { border-bottom: 1px solid rgba(250, 204, 21, 0.2); background: rgba(2, 6, 23, 0.8); backdrop-filter: blur(15px); padding: 1rem 2rem; }
        .box-glass { background: var(--glass); border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 35px; box-shadow: 0 20px 50px rgba(0,0,0,0.3); }
        .code-block { background: rgba(0,0,0,0.4); border-left: 4px solid var(--accent); padding: 20px; border-radius: 12px; font-family: 'Fira Code', monospace; font-size: 0.9rem; }
        .step-pill { background: rgba(250, 204, 21, 0.1); border: 1px solid var(--accent); color: var(--accent); border-radius: 50px; padding: 5px 15px; font-weight: 800; font-size: 0.75rem; }
        .abstract-card { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); border-radius: 20px; padding: 20px; transition: 0.3s; }
        .abstract-card:hover { border-color: var(--accent); background: rgba(250, 204, 21, 0.05); }
    </style>
</head>
<body class="pb-5">

    <nav class="navbar navbar-cds mb-5">
        <div class="container-fluid">
            <a href="index.php" class="btn btn-outline-warning rounded-pill px-4 fw-bold"><i class="fas fa-arrow-left me-2"></i>DASHBOARD CDS</a>
            <div class="text-end">
                <span class="small fw-bold text-uppercase tracking-widest opacity-50">Módulo 01</span>
                <h4 class="fw-bold mb-0 text-white">LÓGICA Y <span style="color: var(--accent);">ALGORITMOS</span></h4>
            </div>
        </div>
    </nav>

    <div class="container" style="max-width: 1000px;">
        
        <div class="box-glass mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold mb-3"><i class="fas fa-terminal me-3 text-warning"></i>¿Qué es Programar?</h3>
                    <p class="text-white-50 lh-lg">
                        Programar es transmitir órdenes a un dispositivo electrónico a través de un lenguaje específico. 
                        Este proceso no es directo, sino que requiere una estructura lógica previa que llamamos <strong>Algoritmo</strong>.
                    </p>
                </div>
                <div class="col-md-4 text-center">
                    <i class="fas fa-microchip fa-5x opacity-25 text-warning"></i>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="box-glass h-100 border-start border-warning border-4 rounded-start-0">
                    <h4 class="fw-bold mb-4 text-warning">El Algoritmo</h4>
                    <p class="small text-white-50">Definición técnica:</p>
                    <div class="code-block mb-3">
                        "Conjunto ORDENADO y FINITO de operaciones que permite hallar la solución a un PROBLEMA."
                    </div>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><i class="fas fa-check-circle text-warning me-2"></i><strong>FINITO:</strong> Debe tener un inicio y un fin.</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-warning me-2"></i><strong>ORDENADO:</strong> Secuencia lógica obligatoria.</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-warning me-2"></i><strong>PRECISO:</strong> Sin ambigüedades en los pasos.</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box-glass h-100">
                    <h4 class="fw-bold mb-4">Ejemplo: Lavado de Manos</h4>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center"><span class="step-pill me-3">01</span> Abrir la canilla de agua.</div>
                        <div class="d-flex align-items-center"><span class="step-pill me-3">02</span> Mojarse las manos.</div>
                        <div class="d-flex align-items-center"><span class="step-pill me-3">03</span> Aplicarse jabón.</div>
                        <div class="d-flex align-items-center"><span class="step-pill me-3">04</span> Enjuagarse las manos.</div>
                        <div class="d-flex align-items-center"><span class="step-pill me-3">05</span> Cerrar la canilla.</div>
                        <div class="d-flex align-items-center"><span class="step-pill me-3">06</span> Secarse con papel o toalla.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- NUEVA INFORMACIÓN AGREGADA: CICLO DE VIDA (SDLC) -->
        <div class="box-glass mb-4">
            <h4 class="fw-bold mb-4 text-warning"><i class="fas fa-sync-alt me-3"></i>Ciclo de Vida del Desarrollo (SDLC)</h4>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="abstract-card h-100">
                        <h6 class="fw-bold text-white mb-2">1. Planificación y Análisis</h6>
                        <p class="small text-white-50">Definición de requisitos y factibilidad técnica.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="abstract-card h-100">
                        <h6 class="fw-bold text-white mb-2">2. Diseño y Codificación</h6>
                        <p class="small text-white-50">Traducción de lógica a código fuente funcional.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="abstract-card h-100">
                        <h6 class="fw-bold text-white mb-2">3. Pruebas y Despliegue</h6>
                        <p class="small text-white-50">Validación de errores y puesta en producción.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- NUEVA INFORMACIÓN AGREGADA: METODOLOGÍAS -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="box-glass h-100">
                    <h5 class="fw-bold text-warning">Metodología en Cascada (Waterfall)</h5>
                    <p class="small text-white-50">Proceso lineal y secuencial. Cada fase debe terminarse para empezar la siguiente. Rigidez en el cambio de requisitos.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box-glass h-100">
                    <h5 class="fw-bold text-warning">Metodologías Ágiles (Scrum/Kanban)</h5>
                    <p class="small text-white-50">Desarrollo iterativo e incremental. Entrega continua de valor y alta adaptabilidad a cambios durante el proceso.</p>
                </div>
            </div>
        </div>

        <div class="box-glass mb-4">
            <h4 class="fw-bold mb-4 text-center">Clasificación por Nivel de Abstracción</h4>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="abstract-card h-100">
                        <h6 class="fw-bold text-warning mb-3">BAJO NIVEL</h6>
                        <p class="small text-white-50">Lenguajes de Máquina (binario 0 y 1) y Lenguaje Ensamblador. Ejecución directa en el procesador.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="abstract-card h-100">
                        <h6 class="fw-bold text-warning mb-3">NIVEL MEDIO</h6>
                        <p class="small text-white-50">Características de bajo nivel pero mayor abstracción. Requieren un <strong>COMPILADOR</strong> (Ej: Lenguaje C).</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="abstract-card h-100">
                        <h6 class="fw-bold text-warning mb-3">ALTO NIVEL</h6>
                        <p class="small text-white-50">Cercanos al lenguaje humano. Portables y fáciles de escribir (Ej: PHP, Python).</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-glass border border-danger border-opacity-25" style="background: rgba(239, 68, 68, 0.05);">
            <h4 class="fw-bold text-danger mb-3"><i class="fas fa-shield-virus me-3"></i>Perspectiva de Ciberseguridad</h4>
            <p class="lh-lg">
                Ya no es suficiente con que el software funcione; debe ser <strong>seguro</strong>. 
                La mayoría de las vulnerabilidades nacen en la etapa de codificación porque el desarrollador no es consciente de los riesgos de seguridad. 
                Es urgente adoptar directrices y guías para generar código robusto desde el diseño lógico.
            </p>
        </div>

    </div>

    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>