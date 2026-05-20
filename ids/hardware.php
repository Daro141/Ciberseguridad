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
    <title>IDS // Infraestructura Técnica</title>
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
        
        /* Tabla Binaria Detallada */
        .bin-table { background: rgba(0,0,0,0.4); border-radius: 18px; overflow: hidden; font-family: 'Fira Code', monospace; border: 1px solid rgba(168, 85, 247, 0.2); }
        .bin-table td { border: 1px solid rgba(168, 85, 247, 0.1); padding: 12px; text-align: center; }
        
        /* Dato Clave con Máxima Visibilidad */
        .dato-clave-box { 
            background: linear-gradient(90deg, rgba(168, 85, 247, 0.2), rgba(168, 85, 247, 0.05));
            border: 2px solid var(--accent); 
            border-radius: 15px; padding: 20px; 
            box-shadow: 0 0 20px rgba(168, 85, 247, 0.2);
            color: white; font-weight: 800;
        }

        /* Tarjetas de Discos */
        .tech-card { 
            background: rgba(255,255,255,0.02); 
            border: 1px solid rgba(255,255,255,0.08); 
            border-radius: 20px; padding: 25px; 
            cursor: pointer; transition: 0.3s;
        }
        .tech-card:hover { border-color: var(--accent); background: rgba(168, 85, 247, 0.1); transform: translateY(-5px); }
        
        /* Modales Estilizados */
        .modal-content { background: #0f172a; color: white; border: 1px solid var(--accent); border-radius: 28px; overflow: hidden; }
        .modal-header { border-bottom: 1px solid rgba(255,255,255,0.1); padding: 20px 30px; }
        .img-tech { width: 100%; border-radius: 15px; border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="arquitectura.php" class="btn btn-outline-light rounded-pill px-4 fw-bold">VOLVER</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">Infraestructura Técnica</h2>
                <small class="opacity-50 text-uppercase tracking-widest">Unidad 2: Hardware & Binario</small>
            </div>
        </nav>

        <div class="box-glass">
            <h4 class="fw-bold mb-4 text-info"><i class="fas fa-microchip me-2"></i>El Sistema Binario</h4>
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <div class="bin-table mb-4">
                        <table class="w-100 text-white">
                            <tr class="bg-dark opacity-50 small"><td>2^7</td><td>2^6</td><td>2^5</td><td>2^4</td><td>2^3</td><td>2^2</td><td>2^1</td><td>2^0</td></tr>
                            <tr class="fw-bold fs-5"><td>128</td><td>64</td><td>32</td><td>16</td><td>8</td><td>4</td><td>2</td><td>1</td></tr>
                            <tr class="text-info small"><td>Bit 7</td><td>Bit 6</td><td>Bit 5</td><td>Bit 4</td><td>Bit 3</td><td>Bit 2</td><td>Bit 1</td><td>Bit 0</td></tr>
                        </table>
                    </div>
                    <div class="dato-clave-box d-flex align-items-center">
                        <i class="fas fa-bolt fa-2x me-3 text-warning"></i>
                        <span class="fs-5">DATO CLAVE: 8 bits conforman exactamente 1 Byte.</span>
                    </div>
                </div>
                <div class="col-lg-5">
                    <p class="text-secondary">El bit es la unidad mínima de información. Los computadores operan con impulsos eléctricos (0 y 1). La agrupación de 8 bits permite representar caracteres y datos que el hardware procesa mediante voltajes en la CPU.</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="box-glass h-100">
                    <h5 class="fw-bold mb-3 text-warning"><i class="fas fa-brain me-2"></i>CPU (Cerebro)</h5>
                    <p class="small text-secondary">La Unidad Central de Proceso ejecuta las instrucciones del software y coordina todos los periféricos. Se comunica directamente con la memoria de corto plazo.</p>
                    <hr class="opacity-10">
                    <h5 class="fw-bold mb-3 text-info"><i class="fas fa-memory me-2"></i>Memoria RAM</h5>
                    <p class="small text-secondary">Almacenamiento volátil de acceso rápido. Cuantos más programas se ejecutan, más RAM se requiere para evitar "cuellos de botella" en el sistema.</p>
                    <hr class="opacity-10 my-3">
                    <h5 class="fw-bold mb-3 text-danger"><i class="fas fa-microchip me-2"></i>Memoria ROM</h5>
                    <p class="small text-secondary mb-0">Memoria de solo lectura. Almacena el firmware esencial (como el BIOS/UEFI) que contiene las instrucciones iniciales para que el hardware pueda encender y cargar el sistema operativo. A diferencia de la RAM, es no volátil.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box-glass h-100">
                    <h5 class="fw-bold mb-4 text-success"><i class="fas fa-hdd me-2"></i>Almacenamiento (Persistencia)</h5>
                    <p class="small text-secondary mb-4">Hacé clic en los discos para comparar las tecnologías de almacenamiento interno:</p>
                    <div class="d-flex gap-3">
                        <div class="tech-card flex-fill text-center" onclick="showTech('HDD')">
                            <i class="fas fa-compact-disc fa-2x mb-2 text-secondary"></i><br>
                            <span class="fw-bold">HDD</span><br><small class="opacity-50">Magnético</small>
                        </div>
                        <div class="tech-card flex-fill text-center" onclick="showTech('SSD')">
                            <i class="fas fa-bolt fa-2x mb-2 text-warning"></i><br>
                            <span class="fw-bold" style="color: var(--accent);">SSD</span><br><small class="opacity-50">Sólido</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-glass mt-4">
            <h4 class="fw-bold mb-4" style="color: var(--accent);"><i class="fas fa-server me-2"></i>Hardware y Virtualización</h4>
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <p class="text-secondary">En ciberseguridad, la virtualización es clave. El **Hipervisor** permite que varios sistemas operativos compartan el mismo hardware físico. Esto optimiza recursos y permite crear entornos aislados para pruebas de malware o servidores seguros.</p>
                    <div class="d-flex gap-3 mt-3">
                        <span class="badge bg-dark p-2 px-3 border border-secondary border-opacity-25">VirtualBox</span>
                        <span class="badge bg-dark p-2 px-3 border border-secondary border-opacity-25">VMware</span>
                        <span class="badge bg-dark p-2 px-3 border border-secondary border-opacity-25">Hyper-V</span>
                    </div>
                </div>
                <div class="col-lg-4 text-center d-none d-lg-block">
                    <i class="fas fa-layer-group fa-6x opacity-10"></i>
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
                    <div id="modalVisual" class="mb-4 mt-3"></div> <p id="modalDesc" class="text-secondary fs-5 px-3"></p>
                </div>
            </div>
        </div>
    </div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const info = {
            'HDD': {
                title: 'HDD (Hard Disk Drive)',
                desc: 'Almacenamiento magnético tradicional. Utiliza platos giratorios y un cabezal físico. Es ideal para guardar grandes cantidades de datos a bajo costo, pero su velocidad es limitada por el movimiento mecánico.',
                visual: '<i class="fas fa-compact-disc fa-6x text-secondary opacity-75"></i>'
            },
            'SSD': {
                title: 'SSD (Solid State Drive)',
                desc: 'Almacenamiento de estado sólido basado en memoria flash (NAND). Sin partes móviles, ofrece velocidades de lectura/escritura hasta 10 veces superiores al HDD, menor consumo y alta resistencia a golpes.',
                visual: '<i class="fas fa-bolt fa-6x text-warning"></i>'
            }
        };

        let modalInstance;
        
        document.addEventListener("DOMContentLoaded", function() {
            modalInstance = new bootstrap.Modal(document.getElementById('techModal'));
        });

        function showTech(type) {
            document.getElementById('modalTitle').innerText = info[type].title;
            document.getElementById('modalDesc').innerText = info[type].desc;
            document.getElementById('modalVisual').innerHTML = info[type].visual; // Ahora sí encuentra dónde inyectar
            modalInstance.show();
        }

        // SEGURIDAD ANTI-INSPECCIÓN
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>