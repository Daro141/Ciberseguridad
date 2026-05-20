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
    <title>IDS // Deep Dive Datos</title>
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

        /* Estilo para código SQL */
        .sql-code { background: rgba(0,0,0,0.5); padding: 10px 15px; border-radius: 10px; font-family: 'Fira Code', monospace; color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.2); }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="arquitectura.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">VOLVER</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">Gestión de Datos</h2>
                <small class="opacity-50 text-uppercase tracking-widest">Unidad 4: Bases de Datos y SQL</small>
            </div>
        </nav>

        <div class="box-glass">
            <h4 class="fw-bold mb-4 text-info"><i class="fas fa-project-diagram me-2"></i>El Ciclo de la Información</h4>
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <p class="text-secondary">En Sistemas, es crucial diferenciar la materia prima del producto final. El hardware y el software se combinan para ejecutar el procesamiento lógico que transforma lo abstracto en algo útil para la toma de decisiones.</p>
                    
                    <div class="d-flex justify-content-between align-items-center mt-4 px-3">
                        <div class="text-center"><i class="fas fa-cube fa-2x text-secondary mb-2"></i><br><small class="fw-bold">DATOS</small><br><span class="opacity-50" style="font-size: 0.7rem;">(Entrada)</span></div>
                        <i class="fas fa-arrow-right text-accent"></i>
                        <div class="text-center"><i class="fas fa-cogs fa-2x text-warning mb-2"></i><br><small class="fw-bold">PROCESO</small><br><span class="opacity-50" style="font-size: 0.7rem;">(Software)</span></div>
                        <i class="fas fa-arrow-right text-accent"></i>
                        <div class="text-center"><i class="fas fa-chart-pie fa-2x text-success mb-2"></i><br><small class="fw-bold">INFORMACIÓN</small><br><span class="opacity-50" style="font-size: 0.7rem;">(Salida)</span></div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="dato-clave-box">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-exclamation-circle fa-2x me-3 text-warning"></i>
                            <span class="fs-6">DATO CLAVE: Diferencia Conceptual</span>
                        </div>
                        <p class="small mb-0 opacity-75 font-monospace">Los <strong>DATOS</strong> por sí solos carecen de significado (Ej: "45"). La <strong>INFORMACIÓN</strong> es el dato procesado y contextualizado (Ej: "45 grados centígrados de temperatura en el servidor").</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-glass">
            <h4 class="fw-bold mb-4 text-success"><i class="fas fa-database me-2"></i>Estructura de Bases de Datos Relacionales</h4>
            <p class="small text-secondary mb-4">Hacé clic en los conceptos fundamentales para ver su definición y su aplicación en el lenguaje SQL:</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="tech-card text-center d-flex flex-column justify-content-center" onclick="showTech('TABLA')">
                        <i class="fas fa-table fa-3x mb-3 text-secondary opacity-75"></i>
                        <h5 class="fw-bold">Tablas (Entidades)</h5>
                        <small class="opacity-50">Estructura Principal</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tech-card text-center d-flex flex-column justify-content-center" onclick="showTech('REGISTRO')">
                        <i class="fas fa-list fa-3x mb-3" style="color: #38bdf8;"></i>
                        <h5 class="fw-bold" style="color: #38bdf8;">Registros (Filas)</h5>
                        <small class="opacity-50">Instancias de Datos</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tech-card text-center d-flex flex-column justify-content-center" onclick="showTech('SQL')">
                        <i class="fas fa-terminal fa-3x mb-3 text-warning"></i>
                        <h5 class="fw-bold text-warning">Lenguaje SQL</h5>
                        <small class="opacity-50">Manipulación (DML)</small>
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
                    <p id="modalDesc" class="text-secondary fs-5 px-3 mb-4"></p>
                    <div id="modalCode" class="sql-code text-start d-none"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const info = {
            'TABLA': {
                title: 'Tablas (Entidades Relacionales)',
                desc: 'Una tabla es una colección de datos organizados en filas y columnas. Representa un objeto o concepto del mundo real, como "Usuarios", "Ejercicios" o "Leyes".',
                visual: '<i class="fas fa-table fa-6x text-secondary opacity-75"></i>',
                code: 'CREATE TABLE usuarios (\n  id INT PRIMARY KEY,\n  nombre VARCHAR(50)\n);'
            },
            'REGISTRO': {
                title: 'Registros y Campos',
                desc: 'Un REGISTRO (Fila) es un conjunto único de datos relacionados dentro de una tabla. Un CAMPO (Columna) define el tipo de dato específico (como un número, texto o fecha).',
                visual: '<i class="fas fa-list fa-6x" style="color: #38bdf8;"></i>',
                code: 'INSERT INTO usuarios (id, nombre)\nVALUES (1, \'Dario Correa\');'
            },
            'SQL': {
                title: 'Lenguaje de Consultas (SQL)',
                desc: 'SQL (Structured Query Language) se utiliza para interactuar con la base de datos. Los comandos principales (CRUD) son: SELECT (Leer), INSERT (Crear), UPDATE (Actualizar) y DELETE (Borrar).',
                visual: '<i class="fas fa-database fa-6x text-warning"></i>',
                code: '-- Reactivo de examen IDS:\n-- Para eliminar registros se usa:\nDELETE FROM ejercicios_ids WHERE id = 5;'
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
            
            const codeBlock = document.getElementById('modalCode');
            if(info[type].code) {
                codeBlock.innerText = info[type].code;
                codeBlock.classList.remove('d-none');
            } else {
                codeBlock.classList.add('d-none');
            }
            
            modalInstance.show();
        }

        // SEGURIDAD ANTI-INSPECCIÓN
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>