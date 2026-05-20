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
    <title>CDS // Estructuras de Control</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Fira+Code:wght@500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-main: #020617;
            --bg-card: #000000;
            --accent: #facc15; /* Amarillo CDS */
            --border-ui: #334155;
            --text-white: #ffffff;
        }

        body { 
            background: var(--bg-main); 
            color: var(--text-white); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0; padding-bottom: 80px;
        }

        /* Header Técnico */
        .cds-header {
            background: var(--bg-card);
            border-bottom: 4px solid var(--accent);
            padding: 25px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Contenedor Organizado */
        .tech-container {
            max-width: 1200px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            padding: 0 20px;
        }

        /* Celdas de Información Sólidas */
        .tech-card {
            background: var(--bg-card);
            border: 2px solid var(--border-ui);
            border-radius: 15px;
            padding: 35px;
            transition: 0.3s ease-in-out;
            position: relative;
        }

        .tech-card:hover {
            border-color: var(--accent);
            box-shadow: 0 10px 30px rgba(250, 204, 21, 0.1);
        }

        .full-width { grid-column: span 2; }

        .card-label {
            position: absolute; top: 15px; right: 20px;
            font-size: 0.7rem; font-weight: 800; color: var(--accent);
            text-transform: uppercase; letter-spacing: 2px;
        }

        .card-icon {
            font-size: 1.8rem; color: var(--accent); margin-bottom: 20px;
        }

        .card-title { font-weight: 800; font-size: 1.5rem; margin-bottom: 15px; color: #fff; }
        .card-text { font-size: 1rem; line-height: 1.7; color: var(--text-white); font-weight: 500; }

        /* Bloques de Código */
        .code-box {
            background: #0f172a;
            border: 1px solid var(--accent);
            border-radius: 10px;
            padding: 20px;
            font-family: 'Fira Code', monospace;
            font-size: 0.95rem;
            color: #f8fafc;
            margin-top: 20px;
        }

        /* Botón de Salida */
        .btn-exit {
            background: var(--accent);
            color: #000;
            font-weight: 800;
            border-radius: 10px;
            padding: 10px 25px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-exit:hover { background: #fff; color: #000; }

        @media (max-width: 992px) { .tech-container { grid-template-columns: 1fr; } .full-width { grid-column: span 1; } }
    </style>
</head>
<body>

    <header class="cds-header">
        <div>
            <h2 class="fw-bold mb-0">CTRL_<span style="color:var(--accent)">FLOW</span></h2>
            <p class="small mb-0 opacity-50">LÓGICA CONDICIONAL E ITERATIVA // CDS</p>
        </div>
        <a href="index.php" class="btn-exit"><i class="fas fa-chevron-left me-2"></i>VOLVER AL PANEL</a>
    </header>

    <div class="tech-container">
        
        <div class="tech-card full-width">
            <span class="card-label">CLASE 04 // PDF</span>
            <div class="card-icon"><i class="fas fa-code-branch"></i></div>
            <h4 class="card-title">Estructura Condicional: If / Else</h4>
            <p class="card-text">
                Permite la ejecución de ciertos fragmentos de código si se cumple una condición, y otros diferentes si la condición no se cumple. Es la base de la toma de decisiones algorítmica.
            </p>
            <div class="row">
                <div class="col-md-6">
                    <div class="code-box">
                        <span style="color:var(--accent)">if</span> ($nota >= 7) {<br>
                        &nbsp;&nbsp;<span style="color:#38bdf8">echo</span> <span style="color:#4ade80">"¡Promocionaste!"</span>;<br>
                        } <span style="color:var(--accent)">else</span> {<br>
                        &nbsp;&nbsp;<span style="color:#38bdf8">echo</span> <span style="color:#4ade80">"A final"</span>;<br>
                        }
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-center">
                    <ul class="mt-3">
                        <li class="mb-2"><strong>Expresión:</strong> Se evalúa para obtener un valor Booleano.</li>
                        <li class="mb-2"><strong>Sentencias:</strong> Bloque de código a ejecutar.</li>
                        <li><strong>Else:</strong> Extensión para definir la ruta alternativa.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- NUEVA INFORMACIÓN: OPERADORES LÓGICOS -->
        <div class="tech-card">
            <span class="card-label">LOGIC_OPS</span>
            <div class="card-icon"><i class="fas fa-microchip"></i></div>
            <h4 class="card-title">Operadores Lógicos</h4>
            <p class="card-text">Permiten combinar múltiples expresiones dentro de una estructura de control:</p>
            <ul class="mt-3">
                <li class="mb-2"><strong>&& (AND):</strong> TRUE si ambas son ciertas.</li>
                <li class="mb-2"><strong>|| (OR):</strong> TRUE si al menos una es cierta.</li>
                <li><strong>! (NOT):</strong> Invierte el valor lógico.</li>
            </ul>
        </div>

        <!-- NUEVA INFORMACIÓN: SWITCH -->
        <div class="tech-card">
            <span class="card-label">MULTIPLE_CHOICE</span>
            <div class="card-icon"><i class="fas fa-list-ul"></i></div>
            <h4 class="card-title">Estructura Switch</h4>
            <p class="card-text">Ideal para comparar una misma variable contra muchos valores distintos de forma eficiente.</p>
            <div class="code-box">
                <span style="color:var(--accent)">switch</span> ($dia) {<br>
                &nbsp;&nbsp;<span style="color:var(--accent)">case</span> 1: echo "Lunes"; <span style="color:var(--accent)">break</span>;<br>
                &nbsp;&nbsp;<span style="color:var(--accent)">default</span>: echo "Otro día";<br>
                }
            </div>
        </div>

        <div class="tech-card">
            <span class="card-label">ITERATION_MODE</span>
            <div class="card-icon"><i class="fas fa-redo"></i></div>
            <h4 class="card-title">Bucle: While</h4>
            <p class="card-text">
                Ejecuta las sentencias contenidas de forma repetida, siempre y cuando la expresión de la condición sea evaluada como verdadera (TRUE).
            </p>
            <div class="code-box">
                $i = 1;<br>
                <span style="color:var(--accent)">while</span> ($i <= 5) {<br>
                &nbsp;&nbsp;<span style="color:#38bdf8">echo</span> <span style="color:#4ade80">"Iteración: "</span> . $i;<br>
                &nbsp;&nbsp;$i++;<br>
                }
            </div>
        </div>

        <div class="tech-card">
            <span class="card-label">ITERATION_MODE</span>
            <div class="card-icon"><i class="fas fa-sync-alt"></i></div>
            <h4 class="card-title">Bucle: For</h4>
            <p class="card-text">
                Es la estructura de bucle más compleja. Posee tres expresiones clave: inicialización, condición de control e incremento/decremento.
            </p>
            <div class="code-box">
                <span style="color:var(--accent)">for</span> ($i=1; $i <= 10; $i++) {<br>
                &nbsp;&nbsp;<span style="color:#38bdf8">echo</span> $i;<br>
                }
            </div>
        </div>

        <!-- NUEVA INFORMACIÓN: FOREACH -->
        <div class="tech-card full-width">
            <span class="card-label">COLLECTIONS</span>
            <div class="card-icon"><i class="fas fa-layer-group"></i></div>
            <h4 class="card-title">Bucle: Foreach</h4>
            <p class="card-text">Proporciona un modo fácil de iterar sobre <strong>Arrays</strong>. Es la herramienta principal para recorrer registros de bases de datos.</p>
            <div class="code-box">
                <span style="color:var(--accent)">foreach</span> ($usuarios <span style="color:var(--accent)">as</span> $nombre) {<br>
                &nbsp;&nbsp;<span style="color:#38bdf8">echo</span> "Usuario: " . $nombre;<br>
                }
            </div>
        </div>

        <div class="tech-card full-width">
            <span class="card-label">SYSTEM_LOGIC</span>
            <div class="card-icon"><i class="fas fa-project-diagram"></i></div>
            <h4 class="card-title">Flujo de Ejecución en Bucles</h4>
            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="p-3 border border-secondary rounded h-100">
                        <strong class="text-warning d-block mb-2">1. Inicialización</strong>
                        <span class="small">Se ejecuta una sola vez al comienzo del bucle (Ej: $i=1).</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border border-secondary rounded h-100">
                        <strong class="text-warning d-block mb-2">2. Condición</strong>
                        <span class="small">Se evalúa al principio de cada iteración. Si es FALSE, el bucle finaliza.</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 border border-secondary rounded h-100">
                        <strong class="text-warning d-block mb-2">3. Actualización</strong>
                        <span class="small">Se evalúa al final de cada iteración para modificar la variable de control (Ej: $i++).</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- NUEVA INFORMACIÓN: CONTROL DE VERSIONES (AGESIC) -->
        <div class="tech-card full-width">
            <span class="card-label">GOVERNANCE</span>
            <div class="card-icon"><i class="fas fa-code-commit"></i></div>
            <h4 class="card-title">Control de Cambios y Versiones</h4>
            <p class="card-text">Según la guía de implementación de AGESIC, es obligatorio el control de las vulnerabilidades técnicas y la trazabilidad de los cambios en el software para garantizar la seguridad en ambientes de producción[cite: 22].</p>
        </div>

    </div>

    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>