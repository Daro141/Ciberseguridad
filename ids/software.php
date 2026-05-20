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
    <title>CyberLab // Portal de Cátedra</title>
    
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="site.webmanifest">
    <meta name="theme-color" content="#020617">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <meta charset="UTF-8">
    <title>IDS // Deep Dive Software</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #020617; --glass: rgba(15, 23, 42, 0.7); --accent: #a855f7; }
        body { 
            background: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif;
            background-image: radial-gradient(at 0% 0%, rgba(168, 85, 247, 0.12) 0px, transparent 50%);
            min-height: 100vh; padding-bottom: 80px;
        }
        .box-glass { background: var(--glass); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 28px; padding: 35px; backdrop-filter: blur(15px); margin-bottom: 25px; }
        
        /* Dato Clave */
        .dato-clave-box { 
            background: linear-gradient(90deg, rgba(168, 85, 247, 0.2), rgba(168, 85, 247, 0.05));
            border: 2px solid var(--accent); border-radius: 15px; padding: 20px; 
            box-shadow: 0 0 20px rgba(168, 85, 247, 0.2); color: white; font-weight: 800;
        }

        /* Tarjetas Interactivas */
        .tech-card { 
            background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08); 
            border-radius: 20px; padding: 25px; cursor: pointer; transition: 0.3s; height: 100%;
        }
        .tech-card:hover { border-color: var(--accent); background: rgba(168, 85, 247, 0.1); transform: translateY(-5px); }
        
        /* Modales */
        .modal-content { background: #0f172a; color: white; border: 1px solid var(--accent); border-radius: 28px; overflow: hidden; }
        .modal-header { border-bottom: 1px solid rgba(255,255,255,0.1); padding: 20px 30px; }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="arquitectura.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">VOLVER</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">Componente Lógico</h2>
                <small class="opacity-50 text-uppercase tracking-widest">Unidad 3: Software & Licencias</small>
            </div>
        </nav>

        <div class="box-glass">
            <h4 class="fw-bold mb-4 text-info"><i class="fas fa-code me-2"></i>Clasificación del Software</h4>
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <p class="text-secondary">El software es el conjunto de instrucciones y reglas lógicas que permiten al hardware realizar tareas específicas. Actúa como el puente entre el usuario y la máquina.</p>
                    <ul class="list-unstyled text-secondary mt-3">
                        <li class="mb-2"><i class="fas fa-cogs text-accent me-2"></i><strong>Software de Sistema:</strong> Interactúa directamente con el hardware (Ej. Windows, Linux, Drivers).</li>
                        <li class="mb-2"><i class="fas fa-layer-group text-accent me-2"></i><strong>Software de Aplicación:</strong> Diseñado para resolver tareas específicas del usuario (Ej. Word, Chrome, Sistemas de Gestión).</li>
                        <li><i class="fas fa-terminal text-accent me-2"></i><strong>Software de Programación:</strong> Herramientas para crear nuevos programas (Ej. Compiladores, Editores de código).</li>
                    </ul>
                </div>
                <div class="col-lg-5">
                    <div class="dato-clave-box d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3 text-warning"></i>
                        <span class="fs-6">DATO CLAVE: El Sistema Operativo es el software base más importante; sin él, el hardware es inoperable.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-glass">
            <h4 class="fw-bold mb-4 text-success"><i class="fas fa-file-signature me-2"></i>Tipos de Distribución y Licencias</h4>
            <p class="small text-secondary mb-4">Hacé clic en los modelos de licenciamiento para entender cómo se distribuye el software en el mercado actual:</p>
            
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="tech-card text-center d-flex flex-column justify-content-center" onclick="showTech('PROPIETARIO')">
                        <i class="fas fa-lock fa-3x mb-3 text-secondary opacity-75"></i>
                        <h5 class="fw-bold">Software Propietario</h5>
                        <small class="opacity-50">Código Cerrado / Comercial</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="tech-card text-center d-flex flex-column justify-content-center" onclick="showTech('OPENSOURCE')">
                        <i class="fab fa-osi fa-3x mb-3" style="color: #38bdf8;"></i>
                        <h5 class="fw-bold" style="color: var(--accent);">Código Abierto</h5>
                        <small class="opacity-50">Open Source / Libre</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="techModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle"></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <div id="modalVisual" class="mb-4 mt-3"></div>
                    <p id="modalDesc" class="text-secondary fs-5 px-3"></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const info = {
            'PROPIETARIO': {
                title: 'Software Propietario (Código Cerrado)',
                desc: 'El creador conserva los derechos de propiedad y prohíbe explícitamente su redistribución o modificación. El usuario solo adquiere una licencia de uso, no el código fuente (Ejemplo: Microsoft Office, Windows).',
                visual: '<i class="fas fa-file-contract fa-6x text-secondary opacity-75"></i>'
            },
            'OPENSOURCE': {
                title: 'Software de Código Abierto (Open Source)',
                desc: 'El código fuente está disponible públicamente. Las licencias (como GNU GPL) permiten a los usuarios estudiar, modificar y distribuir el software libremente, fomentando la colaboración comunitaria (Ejemplo: Linux, VLC).',
                visual: '<i class="fas fa-code-branch fa-6x" style="color: #38bdf8;"></i>'
            }
        };

        let modalInstance;
        
        document.addEventListener("DOMContentLoaded", function() {
            modalInstance = new bootstrap.Modal(document.getElementById('techModal'));
        });

        function showTech(type) {
            document.getElementById('modalTitle').innerText = info[type].title;
            document.getElementById('modalDesc').innerText = info[type].desc;
            document.getElementById('modalVisual').innerHTML = info[type].visual;
            modalInstance.show();
        }

        // SEGURIDAD ANTI-INSPECCIÓN
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>