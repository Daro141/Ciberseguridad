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
    <title>IDS // Infraestructura de Redes</title>
    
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

        .layer-item {
            border-left: 3px solid var(--accent);
            background: rgba(168, 85, 247, 0.03);
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 0 12px 12px 0;
            transition: 0.3s;
            cursor: pointer;
            width: 100%;
            text-align: left;
            border-top: none;
            border-right: none;
            border-bottom: none;
            display: block;
            text-decoration: none;
        }
        .layer-item:hover { background: rgba(168, 85, 247, 0.08); transform: translateX(5px); }
        
        .layer-detail {
            background: rgba(255, 255, 255, 0.02);
            border-left: 2px solid rgba(168, 85, 247, 0.2);
            margin: -5px 0 15px 15px;
            padding: 15px;
            border-radius: 0 0 12px 12px;
            font-size: 0.85rem;
            color: #cbd5e1;
        }

        .ip-box {
            background: #000;
            padding: 15px;
            border-radius: 12px;
            font-family: 'Fira Code', monospace;
            border: 1px solid rgba(168, 85, 247, 0.3);
        }

        .accordion-item { background: transparent; border: none; }
    </style>
</head>
<body>

    <div class="container py-5">
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="index.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">
                <i class="fas fa-arrow-left me-2"></i>DASHBOARD
            </a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">Nodos y Redes</h2>
                <small class="opacity-50 text-uppercase">Conectividad de Sistemas</small>
            </div>
        </nav>

        <div class="row">
            <div class="col-lg-6">
                <div class="box-glass h-100">
                    <h4 class="fw-bold mb-4 text-info"><i class="fas fa-layer-group me-2"></i>Modelo de Referencia OSI</h4>
                    <p class="small text-secondary mb-4">El modelo OSI divide la comunicación de red en 7 capas. Haz clic en cada una para explorar.</p>
                    
                    <div class="accordion" id="osiAccordion">
                        <div class="accordion-item">
                            <div class="layer-item" data-bs-toggle="collapse" data-bs-target="#c7">
                                <span class="fw-bold text-white">7. Aplicación:</span> Interfaz del usuario (HTTP, FTP).
                            </div>
                            <div id="c7" class="collapse" data-bs-parent="#osiAccordion">
                                <div class="layer-detail">
                                    Suministra servicios de red a las aplicaciones del usuario. Es donde interactúas con el navegador o el cliente de correo.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="layer-item" data-bs-toggle="collapse" data-bs-target="#c6">
                                <span class="fw-bold text-white">6. Presentación:</span> Formato y cifrado de datos.
                            </div>
                            <div id="c6" class="collapse" data-bs-parent="#osiAccordion">
                                <div class="layer-detail">
                                    Se encarga de la traducción, el cifrado y la compresión de los datos para que el receptor pueda entenderlos.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="layer-item" data-bs-toggle="collapse" data-bs-target="#c5">
                                <span class="fw-bold text-white">5. Sesión:</span> Mantenimiento de la conexión.
                            </div>
                            <div id="c5" class="collapse" data-bs-parent="#osiAccordion">
                                <div class="layer-detail">
                                    Maneja el establecimiento, la gestión y el cierre de las sesiones entre aplicaciones.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="layer-item" data-bs-toggle="collapse" data-bs-target="#c4">
                                <span class="fw-bold text-white">4. Transporte:</span> Segmentación y control (TCP/UDP).
                            </div>
                            <div id="c4" class="collapse" data-bs-parent="#osiAccordion">
                                <div class="layer-detail">
                                    Garantiza que los mensajes se entreguen sin errores y en secuencia. Aquí funcionan TCP y UDP.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="layer-item" data-bs-toggle="collapse" data-bs-target="#c3" style="border-left-color: #38bdf8;">
                                <span class="fw-bold text-white">3. Red:</span> Direccionamiento lógico e IP.
                            </div>
                            <div id="c3" class="collapse" data-bs-parent="#osiAccordion">
                                <div class="layer-detail">
                                    Se encarga del enrutamiento de paquetes a través de diferentes redes. Utiliza direcciones IP.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="layer-item" data-bs-toggle="collapse" data-bs-target="#c2">
                                <span class="fw-bold text-white">2. Enlace de Datos:</span> Direccionamiento físico (MAC).
                            </div>
                            <div id="c2" class="collapse" data-bs-parent="#osiAccordion">
                                <div class="layer-detail">
                                    Transfiere datos entre nodos adyacentes y detecta errores en la capa física. Usa direcciones MAC.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <div class="layer-item" data-bs-toggle="collapse" data-bs-target="#c1">
                                <span class="fw-bold text-white">1. Física:</span> Transmisión de bits (Cables, WiFi).
                            </div>
                            <div id="c1" class="collapse" data-bs-parent="#osiAccordion">
                                <div class="layer-detail">
                                    Se refiere a los medios físicos (cables, conectores, voltajes) que transportan la señal eléctrica o lumínica.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="box-glass h-100">
                    <h4 class="fw-bold mb-4 text-warning"><i class="fas fa-network-wired me-2"></i>Protocolo de Internet (IP)</h4>
                    
                    <div class="mb-4">
                        <h6>IPv4 (32 bits)</h6>
                        <p class="small text-secondary">Formada por 4 grupos de 8 bits (0-255). El agotamiento de estas direcciones impulsó el cambio a IPv6.</p>
                        <div class="ip-box text-info">Ejemplo: 192.168.1.45</div>
                    </div>

                    <div class="mb-4">
                        <h6>IPv6 (128 bits)</h6>
                        <p class="small text-secondary">Provee un espacio de direcciones casi ilimitado. Utiliza notación hexadecimal.</p>
                        <div class="ip-box text-info">Ejemplo: 2001:0db8:85a3:0000...</div>
                    </div>

                    <div class="alert alert-dark border-0 bg-opacity-25 small">
                        <i class="fas fa-info-circle me-2 text-accent"></i>
                        <strong>IP Privadas:</strong> Rangos reservados para redes locales, como 10.x.x.x o 192.168.x.x.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => {
            if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode)) || (e.ctrlKey && e.keyCode == 85)) return false;
        };
    </script>
</body>
</html>