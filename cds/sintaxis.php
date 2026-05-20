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
    <title>CDS // Sintaxis y Estructura PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Fira+Code:wght@500&display=swap" rel="stylesheet">
    <style>
        :root { --bg-main: #020617; --bg-card: #000000; --accent: #facc15; --border-ui: #334155; --text-white: #ffffff; }
        body { background: var(--bg-main); color: var(--text-white); font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; padding-bottom: 80px; }
        .cds-header { background: var(--bg-card); border-bottom: 4px solid var(--accent); padding: 25px 40px; display: flex; justify-content: space-between; align-items: center; }
        .tech-container { max-width: 1200px; margin: 40px auto; display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; padding: 0 20px; }
        .tech-card { background: var(--bg-card); border: 2px solid var(--border-ui); border-radius: 15px; padding: 35px; transition: 0.3s ease-in-out; position: relative; }
        .tech-card:hover { border-color: var(--accent); box-shadow: 0 10px 30px rgba(250, 204, 21, 0.1); }
        .full-width { grid-column: span 2; }
        .card-label { position: absolute; top: 15px; right: 20px; font-size: 0.7rem; font-weight: 800; color: var(--accent); text-transform: uppercase; letter-spacing: 2px; }
        .card-icon { font-size: 1.8rem; color: var(--accent); margin-bottom: 20px; }
        .card-title { font-weight: 800; font-size: 1.5rem; margin-bottom: 15px; color: #fff; }
        .card-text { font-size: 1rem; line-height: 1.7; color: var(--text-white); font-weight: 500; }
        .code-box { background: #0f172a; border: 1px solid var(--accent); border-radius: 10px; padding: 20px; font-family: 'Fira Code', monospace; font-size: 0.95rem; color: #f8fafc; margin-top: 20px; }
        .tech-table { width: 100%; margin-top: 20px; }
        .tech-table th { color: var(--accent); border-bottom: 2px solid var(--accent); padding-bottom: 10px; font-size: 0.8rem; text-transform: uppercase; }
        .tech-table td { padding: 15px 0; border-bottom: 1px solid var(--border-ui); font-weight: 600; font-size: 0.95rem; }
        .btn-exit { background: var(--accent); color: #000; font-weight: 800; border-radius: 10px; padding: 10px 25px; text-decoration: none; transition: 0.3s; }
        .btn-exit:hover { background: #fff; color: #000; }
    </style>
</head>
<body>

    <header class="cds-header">
        <div>
            <h2 class="fw-bold mb-0">SYNTX_<span style="color:var(--accent)">CORE</span></h2>
            <p class="small mb-0 opacity-50">DOCUMENTACIÓN TÉCNICA PHP // CDS</p>
        </div>
        <a href="index.php" class="btn-exit"><i class="fas fa-power-off me-2"></i>SALIR AL PANEL</a>
    </header>

    <div class="tech-container">
        
        <div class="tech-card">
            <span class="card-label">CLASE 03 // PPT</span>
            <div class="card-icon"><i class="fas fa-microchip"></i></div>
            <h4 class="card-title">Procesamiento Server-Side</h4>
            <p class="card-text">
                PHP es un lenguaje que se ejecuta del lado del servidor. El intérprete procesa el código y genera una salida (generalmente HTML) hacia el navegador del cliente.
            </p>
            <div class="code-box">
                <span style="color:var(--accent)">&lt;?php</span><br>
                &nbsp;&nbsp;<span style="color:#38bdf8">echo</span> <span style="color:#4ade80">"Operación exitosa"</span>;<br>
                <span style="color:var(--accent)">?&gt;</span>
            </div>
        </div>

        <!-- NUEVA INFORMACIÓN AGREGADA: ADQUISICIÓN DE SOFTWARE -->
        <div class="tech-card">
            <span class="card-label">AGESIC // GOV</span>
            <div class="card-icon"><i class="fas fa-shopping-cart"></i></div>
            <h4 class="card-title">Adquisición vs Desarrollo</h4>
            <p class="card-text">Al obtener software, se deben evaluar criterios de seguridad críticos antes de la integración:</p>
            <div class="mt-3">
                <p class="small mb-1"><i class="fas fa-check text-warning me-2"></i><strong>Adquisición:</strong> Evaluar soporte y actualizaciones del proveedor.</p>
                <p class="small"><i class="fas fa-check text-warning me-2"></i><strong>Desarrollo Propio:</strong> Control total del código y auditorías internas.</p>
            </div>
        </div>

        <div class="tech-card">
            <span class="card-label">CLASE 04 // PDF</span>
            <div class="card-icon"><i class="fas fa-memory"></i></div>
            <h4 class="card-title">Variables y Memoria RAM</h4>
            <p class="card-text">
                Una variable es un dato alojado en la memoria RAM. Su nombre de identificación está asociado a una dirección de memoria física.
            </p>
            <div class="mt-4">
                <p class="mb-2"><i class="fas fa-caret-right text-warning me-2"></i>Inician con el signo <strong>$</strong>.</p>
                <p class="mb-2"><i class="fas fa-caret-right text-warning me-2"></i>Son <strong>sensibles a mayúsculas</strong> (Case-Sensitive).</p>
                <p><i class="fas fa-caret-right text-warning me-2"></i>Poseen tipado dinámico según el valor asignado.</p>
            </div>
        </div>

        <div class="tech-card full-width">
            <span class="card-label">DATA_STRUCTURE</span>
            <div class="card-icon"><i class="fas fa-database"></i></div>
            <h4 class="card-title">Tipos de Datos Primitivos</h4>
            <div class="row g-3 mt-2">
                <div class="col-md-3">
                    <div class="p-3 border border-secondary rounded text-center">
                        <strong class="text-warning d-block mb-1">Integer / Double</strong>
                        <span class="small">Numéricos (Enteros / Decimales).</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 border border-secondary rounded text-center">
                        <strong class="text-warning d-block mb-1">String</strong>
                        <span class="small">Cadenas de caracteres alfanuméricos.</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 border border-secondary rounded text-center">
                        <strong class="text-warning d-block mb-1">Boolean</strong>
                        <span class="small">Valores lógicos: True o False.</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 border border-secondary rounded text-center">
                        <strong class="text-warning d-block mb-1">Array</strong>
                        <span class="small">Colección indexada de datos.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="tech-card">
            <span class="card-label">LOGIC_UNIT</span>
            <div class="card-icon"><i class="fas fa-calculator"></i></div>
            <h4 class="card-title">Operadores de Sistema</h4>
            <table class="tech-table">
                <thead><tr><th>CATEGORÍA</th><th>OPERADORES</th><th>ACCIÓN</th></tr></thead>
                <tbody>
                    <tr><td>Aritméticos</td><td class="text-warning fw-bold">+ - * / %</td><td>Cálculos y resto de división.</td></tr>
                    <tr><td>Asignación</td><td class="text-warning fw-bold">= += -=</td><td>Carga de datos en RAM.</td></tr>
                    <tr><td>Comparación</td><td class="text-warning fw-bold">== != < ></td><td>Evaluación booleana.</td></tr>
                </tbody>
            </table>
        </div>

        <div class="tech-card">
            <span class="card-label">PROTOCOLS</span>
            <div class="card-icon"><i class="fas fa-shield-alt"></i></div>
            <h4 class="card-title">GET vs POST</h4>
            <div class="d-flex flex-column gap-3 mt-4">
                <div class="p-3 rounded border border-info" style="background: rgba(56, 189, 248, 0.05);">
                    <strong style="color: #38bdf8;">MÉTODO GET:</strong>
                    <p class="small mb-0">Datos visibles en la URL. Inseguro para passwords.</p>
                </div>
                <div class="p-3 rounded border border-warning" style="background: rgba(250, 204, 21, 0.05);">
                    <strong class="text-warning">MÉTODO POST:</strong>
                    <p class="small mb-0">Datos ocultos al usuario. Recomendado por ciberseguridad.</p>
                </div>
            </div>
        </div>

        <div class="tech-card full-width">
            <span class="card-label">IMMUTABLE</span>
            <div class="row align-items-center">
                <div class="col-md-9">
                    <h4 class="card-title mb-2">Constantes de Aplicación</h4>
                    <p class="card-text">
                        Valores fijos definidos mediante la función <code class="text-warning">define()</code> que no pueden ser alterados durante la ejecución del programa.
                    </p>
                </div>
                <div class="col-md-3">
                    <div class="code-box" style="margin:0;">
                        <span style="color:#38bdf8">define</span>(<span style="color:#4ade80">'VER'</span>, <span style="color:#4ade80">'1.0'</span>);
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>