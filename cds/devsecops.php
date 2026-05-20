<?php
include '../db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CDS // Desarrollo Seguro de Software</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Fira+Code:wght@500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-main: #020617;
            --bg-card: #000000;
            --accent: #facc15; 
            --border-ui: #334155;
            --text-white: #ffffff;
        }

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
        .audit-list { list-style: none; padding: 0; margin-top: 20px; }
        .audit-list li { margin-bottom: 12px; padding-left: 30px; position: relative; }
        .audit-list li::before { content: "\f3ed"; font-family: "Font Awesome 6 Free"; font-weight: 900; position: absolute; left: 0; color: var(--accent); }
        .tool-badge { background: rgba(250, 204, 21, 0.1); color: var(--accent); border: 1px solid var(--accent); padding: 4px 12px; border-radius: 6px; font-size: 0.85rem; font-family: 'Fira Code', monospace; margin: 5px; display: inline-block; }
        .btn-exit { background: var(--accent); color: #000; font-weight: 800; border-radius: 10px; padding: 10px 25px; text-decoration: none; transition: 0.3s; }
        .btn-exit:hover { background: #fff; color: #000; }
    </style>
</head>
<body>

    <header class="cds-header">
        <div>
            <h2 class="fw-bold mb-0">DEVSEC_<span style="color:var(--accent)">OPS</span></h2>
            <p class="small mb-0 opacity-50">CICLO DE DESARROLLO SEGURO // CDS</p>
        </div>
        <a href="index.php" class="btn-exit"><i class="fas fa-chevron-left me-2"></i>VOLVER AL PANEL</a>
    </header>

    <div class="tech-container">
        
        <div class="tech-card full-width">
            <span class="card-label">CLASE 01 // INTRO</span>
            <div class="card-icon"><i class="fas fa-bug"></i></div>
            <h4 class="card-title">Génesis de las Vulnerabilidades</h4>
            <p class="card-text">
                Gran parte de las fallas de seguridad tienen su origen en la instancia de <strong>codificación</strong>. Esto ocurre principalmente porque el desarrollador no es consciente de todos los riesgos de seguridad a los que puede estar expuesta una aplicación. No es suficiente con certificar la calidad; es urgente avanzar hacia procesos de mejora que integren directrices de programación segura desde la raíz.
            </p>
        </div>

        <!-- NUEVA INFORMACIÓN AGREGADA: SEPARACIÓN DE AMBIENTES -->
        <div class="tech-card">
            <span class="card-label">AGESIC // GOV</span>
            <div class="card-icon"><i class="fas fa-server"></i></div>
            <h4 class="card-title">Separación de Ambientes</h4>
            <p class="card-text">Es obligatorio el uso de entornos diferenciados para mitigar riesgos de cambios no autorizados:</p>
            <ul class="audit-list">
                <li><strong>Desarrollo:</strong> Codificación inicial y prototipado.</li>
                <li><strong>Prueba (Testing):</strong> Validación funcional y de seguridad.</li>
                <li><strong>Producción:</strong> Ambiente final de cara al usuario.</li>
            </ul>
        </div>

        <!-- NUEVA INFORMACIÓN AGREGADA: SEGURIDAD EN DATOS -->
        <div class="tech-card">
            <span class="card-label">AGESIC // DATA</span>
            <div class="card-icon"><i class="fas fa-user-lock"></i></div>
            <h4 class="card-title">Protección de Datos</h4>
            <p class="card-text">Directrices clave para el manejo de información sensible en el ciclo de vida:</p>
            <ul class="audit-list">
                <li>Prohibido el uso de datos reales de personas en ambientes de desarrollo.</li>
                <li>Uso de técnicas de enmascaramiento o anonimización para pruebas.</li>
                <li>Control estricto de acceso al código fuente.</li>
            </ul>
        </div>

        <div class="tech-card">
            <span class="card-label">CLASE 03 // PPT</span>
            <div class="card-icon"><i class="fas fa-shield-halved"></i></div>
            <h4 class="card-title">¿Qué es DevSecOps?</h4>
            <p class="card-text">
                Es un proceso <strong>cíclico</strong> que debe repetirse y aplicarse continuamente en cada nueva implementación de código. Implica transformar los procesos y adoptar nuevas herramientas para ser más cuidadosos con la seguridad, ya que los atacantes no paran de evolucionar.
            </p>
        </div>

        <div class="tech-card">
            <span class="card-label">LIFECYCLE</span>
            <div class="card-icon"><i class="fas fa-sync"></i></div>
            <h4 class="card-title">Etapas Críticas del Ciclo</h4>
            <ul class="audit-list">
                <li><strong>Planificación:</strong> Definición de requisitos de seguridad.</li>
                <li><strong>Codificación:</strong> Aplicación de guías de programación segura.</li>
                <li><strong>Construcción:</strong> Integración del código en el ambiente.</li>
                <li><strong>Pruebas:</strong> Identificación rápida de errores.</li>
            </ul>
        </div>

        <div class="tech-card full-width">
            <span class="card-label">AUDIT_TOOLS</span>
            <div class="card-icon"><i class="fas fa-search-plus"></i></div>
            <h4 class="card-title">Auditoría Dinámica (DAST)</h4>
            <p class="card-text">
                La fase de pruebas utiliza herramientas de pruebas dinámicas de seguridad de las aplicaciones (DAST) para detectar flujos en tiempo real, como <strong>SQL Injection</strong> y fallos en puntos de conexión de API. Se analizan contra listas de problemas conocidos, como el <strong>Top 10 de OWASP</strong>.
            </p>
            <div class="mt-4">
                <span class="tool-badge">OWASP ZAP</span>
                <span class="tool-badge">Arachni</span>
                <span class="tool-badge">IBM AppScan</span>
                <span class="tool-badge">JBroFuzz</span>
                <span class="tool-badge">Boofuzz</span>
                <span class="tool-badge">GAUNTLT</span>
                <span class="tool-badge">SECApps Suite</span>
            </div>
        </div>

        <div class="tech-card full-width">
            <span class="card-label">GUIDELINES</span>
            <div class="card-icon"><i class="fas fa-list-check"></i></div>
            <h4 class="card-title">La Seguridad como Proceso General</h4>
            <div class="row">
                <div class="col-md-6">
                    <p class="card-text">
                        La seguridad debe ser vista como un proceso transversal en todo el ciclo de desarrollo. Esto incluye:
                    </p>
                    <ul class="audit-list">
                        <li>Criterios mínimos para adquisición de software.</li>
                        <li>Cultura organizacional y capacitación.</li>
                        <li>Definición clara de responsabilidades.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <p class="card-text">
                        Directrices fundamentales para la ciberseguridad:
                    </p>
                    <ul class="audit-list">
                        <li>Lineamientos para seguridad en el desarrollo.</li>
                        <li>Estándar de verificación de seguridad.</li>
                        <li>Gestión de costos de la seguridad.</li>
                    </ul>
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