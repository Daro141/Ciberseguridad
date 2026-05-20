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
    <title>IDS // Deep Dive Procesos</title>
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
        
        .dato-clave-box { 
            background: linear-gradient(90deg, rgba(168, 85, 247, 0.2), rgba(168, 85, 247, 0.05));
            border: 2px solid var(--accent); border-radius: 15px; padding: 20px; 
            box-shadow: 0 0 20px rgba(168, 85, 247, 0.2); color: white; font-weight: 800;
        }

        .process-card { 
            background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08); 
            border-radius: 20px; padding: 25px; cursor: pointer; transition: 0.3s; height: 100%;
        }
        .process-card:hover { border-color: var(--accent); background: rgba(168, 85, 247, 0.1); transform: translateY(-5px); }
        
        .modal-content { background: #0f172a; color: white; border: 1px solid var(--accent); border-radius: 28px; overflow: hidden; }
        .modal-header { border-bottom: 1px solid rgba(255,255,255,0.1); padding: 20px 30px; }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="arquitectura.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">VOLVER</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">Lógica de Procesos</h2>
                <small class="opacity-50 text-uppercase tracking-widest">Unidad 6: Procedimientos y Reglas</small>
            </div>
        </nav>

        <div class="box-glass">
            <h4 class="fw-bold mb-4 text-info"><i class="fas fa-project-diagram me-2"></i>¿Qué es un Proceso en un SI?</h4>
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <p class="text-secondary">Un proceso es una serie de pasos o instrucciones lógicas que transforman los <strong>Datos</strong> en <strong>Información</strong> útil. Los procesos definen el "quién", "cuándo" y "cómo" de cada acción dentro del sistema.</p>
                    <p class="text-secondary">En el desarrollo de software, estos se documentan mediante diagramas de flujo o manuales de procedimientos para asegurar que el sistema sea escalable y seguro.</p>
                </div>
                <div class="col-lg-5">
                    <div class="dato-clave-box">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-cog fa-spin fa-2x me-3 text-warning"></i>
                            <span class="fs-6">DATO CLAVE: Eficiencia</span>
                        </div>
                        <p class="small mb-0 opacity-75 font-monospace">Un proceso mal definido genera <strong>"Entropía"</strong> (desorden). En ciberseguridad, un proceso claro de "Respuesta ante Incidentes" es lo que separa una brecha controlada de un desastre total.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-glass">
            <h4 class="fw-bold mb-4 text-success"><i class="fas fa-tasks me-2"></i>Tipos de Procedimientos</h4>
            <p class="small text-secondary mb-4">Hacé clic en cada categoría para ver cómo se aplican las reglas en tu laboratorio:</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="process-card text-center d-flex flex-column justify-content-center" onclick="showProcess('ALGORITMO')">
                        <i class="fas fa-stream fa-3x mb-3 text-secondary opacity-75"></i>
                        <h5 class="fw-bold">Algoritmos</h5>
                        <small class="opacity-50">Lógica de Software</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="process-card text-center d-flex flex-column justify-content-center" onclick="showProcess('NEGOCIO')">
                        <i class="fas fa-briefcase fa-3x mb-3" style="color: #38bdf8;"></i>
                        <h5 class="fw-bold" style="color: #38bdf8;">Reglas de Negocio</h5>
                        <small class="opacity-50">Políticas de la Cátedra</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="process-card text-center d-flex flex-column justify-content-center" onclick="showProcess('CONTROL')">
                        <i class="fas fa-check-double fa-3x mb-3 text-warning"></i>
                        <h5 class="fw-bold text-warning">Controles y Auditoría</h5>
                        <small class="opacity-50">Validación y Seguridad</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="processModal" tabindex="-1" aria-hidden="true">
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
            'ALGORITMO': {
                title: 'Algoritmos y Lógica de Programación',
                desc: 'Son secuencias finitas de instrucciones para resolver un problema. En CyberLab, el proceso de "Calcular Nota Final" es un algoritmo que toma los aciertos, los divide por el total y los multiplica por 10.',
                visual: '<i class="fas fa-laptop-code fa-6x text-secondary opacity-75"></i>'
            },
            'NEGOCIO': {
                title: 'Reglas de Negocio (Políticas)',
                desc: 'Definen qué se permite y qué no. Ejemplo: "Un alumno solo puede promocionar si su puntaje es igual o mayor a 7.0". Estas reglas dictan el comportamiento del sistema fuera del código técnico.',
                visual: '<i class="fas fa-balance-scale fa-6x" style="color: #38bdf8;"></i>'
            },
            'CONTROL': {
                title: 'Procesos de Control y Auditoría',
                desc: 'Son pasos diseñados para verificar que todo funcione bien. Incluyen validaciones de entrada de datos, auditorías de logs y protocolos de seguridad para evitar que los alumnos manipulen sus notas.',
                visual: '<i class="fas fa-user-check fa-6x text-warning"></i>'
            }
        };

        let modalInstance;
        document.addEventListener("DOMContentLoaded", function() {
            modalInstance = new bootstrap.Modal(document.getElementById('processModal'));
        });

        function showProcess(type) {
            document.getElementById('modalTitle').innerText = info[type].title;
            document.getElementById('modalDesc').innerText = info[type].desc;
            document.getElementById('modalVisual').innerHTML = info[type].visual;
            modalInstance.show();
        }

        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>