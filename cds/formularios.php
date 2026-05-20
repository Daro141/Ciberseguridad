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
    <title>CDS // Gestión de Formularios y HTTP</title>
    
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

        .cds-header {
            background: var(--bg-card);
            border-bottom: 4px solid var(--accent);
            padding: 25px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .tech-container {
            max-width: 1200px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            padding: 0 20px;
        }

        .tech-card {
            background: var(--bg-card);
            border: 2px solid var(--border-ui);
            border-radius: 15px;
            padding: 35px;
            transition: 0.3s ease-in-out;
            position: relative;
        }

        .tech-card:hover { border-color: var(--accent); }
        .full-width { grid-column: span 2; }
        .card-label { position: absolute; top: 15px; right: 20px; font-size: 0.7rem; font-weight: 800; color: var(--accent); text-transform: uppercase; letter-spacing: 2px; }
        .card-icon { font-size: 1.8rem; color: var(--accent); margin-bottom: 20px; }
        .card-title { font-weight: 800; font-size: 1.5rem; margin-bottom: 15px; color: #fff; }
        
        .code-box {
            background: #0f172a;
            border: 1px solid var(--accent);
            border-radius: 10px;
            padding: 20px;
            font-family: 'Fira Code', monospace;
            font-size: 0.9rem;
            color: #f8fafc;
            margin-top: 15px;
        }

        .btn-exit { background: var(--accent); color: #000; font-weight: 800; border-radius: 10px; padding: 10px 25px; text-decoration: none; transition: 0.3s; }
        .btn-exit:hover { background: #fff; color: #000; }
    </style>
</head>
<body>

    <header class="cds-header">
        <div>
            <h2 class="fw-bold mb-0">HTTP_<span style="color:var(--accent)">REQUEST</span></h2>
            <p class="small mb-0 opacity-50">GESTIÓN DE DATOS Y FORMULARIOS // CDS</p>
        </div>
        <a href="index.php" class="btn-exit"><i class="fas fa-chevron-left me-2"></i>VOLVER AL PANEL</a>
    </header>

    <div class="tech-container">
        
        <div class="tech-card full-width">
            <span class="card-label">PROTOCOL_CORE</span>
            <div class="card-icon"><i class="fas fa-exchange-alt"></i></div>
            <h4 class="card-title">Interacción Cliente-Servidor</h4>
            <p class="card-text">
                Los formularios son la herramienta principal para enviar datos desde el navegador (Cliente) hacia el intérprete de PHP (Servidor). Esta comunicación se rige por el protocolo **HTTP**, utilizando métodos específicos según la naturaleza de la información[cite: 24].
            </p>
        </div>

        <div class="tech-card">
            <span class="card-label">METHOD_GET</span>
            <div class="card-icon"><i class="fas fa-search"></i></div>
            <h4 class="card-title">Método GET</h4>
            <p class="card-text">
                Envía los datos a través de la URL. Es ideal para búsquedas o filtros que el usuario desee compartir o guardar en "Favoritos"[cite: 24].
            </p>
            <ul class="small mt-3 opacity-75">
                <li><strong>Visibilidad:</strong> Alta (datos expuestos en la barra de direcciones)[cite: 24].</li>
                <li><strong>Capacidad:</strong> Limitada (máximo 2048 caracteres aprox).</li>
                <li><strong>Seguridad:</strong> <span class="text-danger">Baja</span> (No apto para contraseñas o datos sensibles)[cite: 24].</li>
            </ul>
            <div class="code-box">
                url.php?id=10&user=dario
            </div>
        </div>

        <div class="tech-card">
            <span class="card-label">METHOD_POST</span>
            <div class="card-icon"><i class="fas fa-paper-plane"></i></div>
            <h4 class="card-title">Método POST</h4>
            <p class="card-text">
                Envía los datos de forma "invisible" dentro del cuerpo del mensaje HTTP. Es el estándar para el procesamiento de información sensible[cite: 24].
            </p>
            <ul class="small mt-3 opacity-75">
                <li><strong>Visibilidad:</strong> Nula para el usuario final[cite: 24].</li>
                <li><strong>Capacidad:</strong> Virtualmente ilimitada.</li>
                <li><strong>Seguridad:</strong> <span class="text-warning">Recomendado</span> por ciberseguridad para registros y login[cite: 24].</li>
            </ul>
            <div class="code-box">
                &lt;form method="POST"&gt;
            </div>
        </div>

        <div class="tech-card full-width">
            <span class="card-label">PHP_SUPERGLOBALS</span>
            <div class="card-icon"><i class="fas fa-database"></i></div>
            <h4 class="card-title">Captura de Datos en PHP</h4>
            <p class="card-text">
                PHP almacena automáticamente los datos recibidos en arreglos asociativos especiales llamados **Superglobales**. No es necesario declararlas, están disponibles en todo el script[cite: 24].
            </p>
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="code-box">
                        $id = $_GET['id'];
                    </div>
                    <p class="small opacity-50 mt-2">Extrae datos de la URL.</p>
                </div>
                <div class="col-md-6">
                    <div class="code-box">
                        $pass = $_POST['password'];
                    </div>
                    <p class="small opacity-50 mt-2">Extrae datos ocultos del formulario.</p>
                </div>
            </div>
        </div>

        <div class="tech-card full-width" style="border-color: rgba(239, 68, 68, 0.4);">
            <span class="card-label">SEC_ADVISORY</span>
            <div class="card-icon"><i class="fas fa-user-shield text-danger"></i></div>
            <h4 class="card-title">Directriz de Seguridad AGESIC</h4>
            <p class="card-text">
                Para garantizar la integridad y confidencialidad en la transmisión de formularios, se deben seguir los lineamientos de ciberseguridad[cite: 22]:
            </p>
            <ul class="audit-list small mt-3">
                <li>Utilizar siempre **HTTPS** (SSL/TLS) para cifrar el canal de comunicación.</li>
                <li>Validar y sanitizar las entradas del lado del servidor para prevenir ataques de **Inyección**[cite: 26].</li>
                <li>Nunca enviar credenciales de acceso a través del método GET[cite: 24].</li>
            </ul>
        </div>

    </div>

    <script>
        // SEGURIDAD ANTI-INSPECCIÓN
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>