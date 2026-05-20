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
    <title>IDS // Deep Dive Personas</title>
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

        .role-card { 
            background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.08); 
            border-radius: 20px; padding: 25px; cursor: pointer; transition: 0.3s; height: 100%;
        }
        .role-card:hover { border-color: var(--accent); background: rgba(168, 85, 247, 0.1); transform: translateY(-5px); }
        
        .modal-content { background: #0f172a; color: white; border: 1px solid var(--accent); border-radius: 28px; overflow: hidden; }
        .modal-header { border-bottom: 1px solid rgba(255,255,255,0.1); padding: 20px 30px; }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="arquitectura.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">VOLVER</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">El Factor Humano</h2>
                <small class="opacity-50 text-uppercase tracking-widest">Unidad 5: Roles y Usuarios</small>
            </div>
        </nav>

        <div class="box-glass">
            <h4 class="fw-bold mb-4 text-info"><i class="fas fa-users-cog me-2"></i>Interacción Humano-Sistema</h4>
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <p class="text-secondary">Las personas son el componente más dinámico de cualquier Sistema de Información. Actúan como el recurso humano que recupera, procesa y difunde la información para la toma de decisiones exitosas en la operación de un negocio.</p>
                    <p class="text-secondary">Dentro del <strong>Ciclo de Vida (SDLC)</strong>, el personal técnico y los usuarios colaboran desde la planificación hasta el mantenimiento constante, asegurando que los objetivos de la organización se cumplan de forma eficiente.</p>
                </div>
                <div class="col-lg-5">
                    <div class="dato-clave-box">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-shield-alt fa-2x me-3 text-warning"></i>
                            <span class="fs-6">DATO CLAVE: Seguridad</span>
                        </div>
                        <p class="small mb-0 opacity-75 font-monospace">En ciberseguridad, el usuario es el eslabón crítico. Comprender que el software incluye componentes diseñados para proteger los datos (como antivirus) es vital frente a amenazas como el malware.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-glass">
            <h4 class="fw-bold mb-4 text-success"><i class="fas fa-id-badge me-2"></i>Clasificación de Roles</h4>
            <p class="small text-secondary mb-4">Hacé clic en los perfiles para entender sus responsabilidades dentro del ciclo de vida del sistema:</p>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="role-card text-center d-flex flex-column justify-content-center" onclick="showRole('USUARIO')">
                        <i class="fas fa-user fa-3x mb-3 text-secondary opacity-75"></i>
                        <h5 class="fw-bold">Usuario Final</h5>
                        <small class="opacity-50">Operación y Carga</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="role-card text-center d-flex flex-column justify-content-center" onclick="showRole('DESARROLLADOR')">
                        <i class="fas fa-laptop-code fa-3x mb-3" style="color: #38bdf8;"></i>
                        <h5 class="fw-bold" style="color: #38bdf8;">Equipo Técnico</h5>
                        <small class="opacity-50">Creación y Mantenimiento</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="role-card text-center d-flex flex-column justify-content-center" onclick="showRole('ADMINISTRADOR')">
                        <i class="fas fa-user-shield fa-3x mb-3 text-warning"></i>
                        <h5 class="fw-bold text-warning">Administrador</h5>
                        <small class="opacity-50">Gestión y Privilegios</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="roleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle"></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <div id="modalVisual" class="mb-4 mt-3"></div>
                    <p id="modalDesc" class="text-secondary fs-5 px-3 mb-4"></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const rolesInfo = {
            'USUARIO': {
                title: 'Usuario Final (End-User)',
                desc: 'Persona que utiliza los servicios online y aplicaciones para socializar, estudiar o trabajar. Determina sus necesidades específicas de información durante el diseño y ajusta el sistema durante el mantenimiento para aumentar su rendimiento.',
                visual: '<i class="fas fa-user-edit fa-6x text-secondary opacity-75"></i>'
            },
            'DESARROLLADOR': {
                title: 'Equipo Técnico (Desarrolladores y Analistas)',
                desc: 'Especialistas que emplean software de programación para crear aplicaciones. En el SDLC, traducen requerimientos en código lógico, diseñan la estructura de tablas (filas/columnas) y aseguran la integración libre de errores mediante pruebas de calidad.',
                visual: '<i class="fas fa-laptop-code fa-6x" style="color: #38bdf8;"></i>'
            },
            'ADMINISTRADOR': {
                title: 'Administrador (SysAdmin / DBA)',
                desc: 'Responsable de la gestión de la capacidad y seguridad. Controla el acceso simultáneo de múltiples usuarios a las bases de datos, gestiona la infraestructura de red (IP/Sockets) y asegura que el sistema esté activo y escuchando solicitudes en los puertos correctos.',
                visual: '<i class="fas fa-user-shield fa-6x text-warning"></i>'
            }
        };

        let modalInstance;
        
        document.addEventListener("DOMContentLoaded", function() {
            modalInstance = new bootstrap.Modal(document.getElementById('roleModal'));
        });

        function showRole(type) {
            document.getElementById('modalTitle').innerText = rolesInfo[type].title;
            document.getElementById('modalDesc').innerText = rolesInfo[type].desc;
            document.getElementById('modalVisual').innerHTML = rolesInfo[type].visual;
            modalInstance.show();
        }

        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>