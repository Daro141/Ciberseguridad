<?php
include '../db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Seguridad de sesión
if (!isset($_SESSION['user_id'])) { 
    header("Location: ../login.php"); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IDS // Arquitectura de Sistemas</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --bg: #020617; 
            --glass: rgba(15, 23, 42, 0.7); 
            --accent: #a855f7;
            --text: #f8fafc;
        }

        body { 
            background-color: var(--bg); 
            color: var(--text); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image: radial-gradient(at 0% 0%, rgba(168, 85, 247, 0.1) 0px, transparent 50%);
            min-height: 100vh;
            padding-bottom: 50px;
        }

        .box-glass { 
            background: var(--glass); 
            border: 1px solid rgba(255, 255, 255, 0.05); 
            border-radius: 24px; 
            padding: 30px; 
            backdrop-filter: blur(15px);
            margin-bottom: 25px;
        }

        .component-card {
            background: rgba(255,255,255,0.02);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 20px;
            height: 100%;
            transition: 0.3s;
        }
        .component-card:hover { border-color: var(--accent); background: rgba(168, 85, 247, 0.05); }
        .comp-icon { font-size: 2rem; color: var(--accent); margin-bottom: 15px; }
        
        .hardware-spec { border-left: 3px solid var(--accent); padding-left: 20px; margin-bottom: 30px; }
    </style>
</head>
<body>

    <div class="container py-5">
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="index.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">
                <i class="fas fa-arrow-left me-2"></i>DASHBOARD
            </a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">Arquitectura de los SI</h2>
                <small class="opacity-50 text-uppercase">Introducción al Desarrollo de Sistemas</small>
            </div>
        </nav>

        <div class="box-glass">
            <h4 class="fw-bold mb-4"><i class="fas fa-cube me-2 text-info"></i>Los 5 Componentes del Sistema</h4>
            <p class="text-secondary mb-5">Un Sistema de Información (SI) es un conjunto organizado de recursos que interactúan para procesar datos y distribuirlos.</p>
            
            <div class="row g-4">
    <div class="col-md-4">
        <div class="component-card">
            <i class="fas fa-microchip comp-icon"></i>
            <h5>Hardware</h5>
            <p class="small text-secondary">Dispositivos físicos: computadoras, servidores, móviles y redes.</p>
            <div class="text-end mt-2">
                <a href="hardware.php" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                    Detalles técnicos <i class="fas fa-chevron-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

   <div class="col-md-4">
        <div class="component-card">
            <i class="fas fa-code comp-icon"></i>
            <h5>Software</h5>
            <p class="small text-secondary">Instrucciones y programas: Sistemas Operativos y aplicaciones de gestión.</p>
            <div class="text-end mt-2">
                <a href="software.php" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                    Detalles lógicos <i class="fas fa-chevron-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

   <div class="col-md-4">
        <div class="component-card">
            <i class="fas fa-database comp-icon"></i>
            <h5>Datos</h5>
            <p class="small text-secondary">Materia prima: hechos, registros y transacciones que el sistema procesa.</p>
            <div class="text-end mt-2">
                <a href="datos.php" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                    Estructuras lógicas <i class="fas fa-chevron-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="component-card">
            <i class="fas fa-users comp-icon"></i>
            <h5>Personas</h5>
            <p class="small text-secondary">Individuos que interactúan con el sistema: administradores, desarrolladores y usuarios.</p>
            <div class="text-end mt-2">
                <a href="personas.php" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                    Perfiles y Roles <i class="fas fa-chevron-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="component-card">
            <i class="fas fa-project-diagram comp-icon"></i>
            <h5>Procesos</h5>
            <p class="small text-secondary">Pasos, reglas y procedimientos para transformar los datos en información útil.</p>
            <div class="text-end mt-2">
                <a href="procesos.php" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                    Reglas y Flujos <i class="fas fa-chevron-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>

        <div class="box-glass">
            <h4 class="fw-bold mb-5"><i class="fas fa-memory me-2 text-warning"></i>Infraestructura y Hardware</h4>
            
            <div class="hardware-spec">
                <h5 class="text-warning">CPU (Unidad Central de Proceso)</h5>
                <p class="text-secondary">Es el "cerebro" del computador. Se encarga de procesar las instrucciones del software y coordinar los componentes.</p>
            </div>

            <div class="hardware-spec">
                <h5 class="text-warning">Memoria RAM</h5>
                <p class="text-secondary">Almacenamiento de datos a corto plazo. Es de acceso aleatorio y rápido, almacenando lo que la PC usa activamente.</p>
            </div>

            <div class="hardware-spec">
                <h5 class="text-warning">Almacenamiento Secundario</h5>
                <p class="text-secondary">Dispositivos donde se guarda la información de forma permanente, como Discos Rígidos (HDD) o Unidades de Estado Sólido (SSD).</p>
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