<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/db.php';

// 1. Verificación básica de sesión
require_login();

// 🛡️ PROTECCIÓN SQLi: Casteo estricto a entero y uso de Prepared Statements
$uid = (int)$_SESSION['user_id'];
$stmt_seg = mysqli_prepare($conn, "SELECT pregunta_secreta FROM usuarios WHERE id = ?");
mysqli_stmt_bind_param($stmt_seg, "i", $uid);
mysqli_stmt_execute($stmt_seg);
$res_seg = mysqli_stmt_get_result($stmt_seg);
$user_seg = mysqli_fetch_assoc($res_seg);
mysqli_stmt_close($stmt_seg);

if (empty($user_seg['pregunta_secreta'])) {
    header("Location: perfil.php?atencion=configurar_seguridad");
    exit();
}

// 🛡️ PROTECCIÓN XSS: Sanitizamos el nombre en sesión antes de imprimirlo en el HTML
$nombre_seguro = e($_SESSION['nombre'] ?? '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Portal de Cátedra</title>
    
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="site.webmanifest">
    <meta name="theme-color" content="#020617">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-deep: #020617; 
            --glass-base: rgba(15, 23, 42, 0.6); 
            --glass-border: rgba(255, 255, 255, 0.05);
            --accent-cyan: #38bdf8;
            --accent-purple: #a855f7;
            --accent-gold: #fbbf24;
            --text-main: #f8fafc;
        }

        body { 
            background-color: var(--bg-deep); 
            color: var(--text-main); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background-image: 
                radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.05) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(168, 85, 247, 0.05) 0px, transparent 50%);
            display: flex;
            flex-direction: column;
        }

        .navbar-main {
            padding: 1rem 2.5rem;
            border-bottom: 1px solid var(--glass-border);
            background: rgba(2, 6, 23, 0.7);
            backdrop-filter: blur(15px);
        }

        .portal-header {
            padding: 60px 0 40px;
            text-align: center;
        }

        .subjects-grid {
            display: grid;
            /* Configuración para mostrar 4 columnas alineadas */
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .subject-card {
            background: var(--glass-base);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            padding: 40px 25px;
            text-decoration: none;
            color: white;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            height: 100%;
        }

        .subject-card:hover {
            transform: translateY(-10px);
            border-color: rgba(255,255,255,0.2);
            background: rgba(15, 23, 42, 0.8);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .subject-icon {
            width: 80px; height: 80px;
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 25px;
        }

        /* Estilos de Cátedra */
        .ciber { border-bottom: 4px solid var(--accent-cyan); }
        .ciber .subject-icon { background: rgba(56, 189, 248, 0.1); color: var(--accent-cyan); }
        
        .sistemas { border-bottom: 4px solid var(--accent-purple); }
        .sistemas .subject-icon { background: rgba(168, 85, 247, 0.1); color: var(--accent-purple); }
        
        .software { border-bottom: 4px solid var(--accent-gold); }
        .software .subject-icon { background: rgba(251, 191, 36, 0.1); color: var(--accent-gold); }

        /* Estilo Arena PvP */
        .pvp-arena { 
            border-bottom: 4px solid #ff4757; 
            background: rgba(255, 71, 87, 0.05) !important; 
        }
        .pvp-arena .subject-icon { 
            background: rgba(255, 71, 87, 0.1); 
            color: #ff4757; 
            box-shadow: 0 0 15px rgba(255, 71, 87, 0.3);
        }

        .subject-title { font-weight: 800; font-size: 1.2rem; margin-bottom: 10px; }
        .subject-desc { font-size: 0.85rem; color: #94a3b8; line-height: 1.5; }

        .status-footer {
            margin-top: auto;
            padding: 20px;
            text-align: center;
            border-top: 1px solid var(--glass-border);
            background: rgba(0,0,0,0.2);
            font-family: 'Fira Code', monospace;
            font-size: 0.75rem;
            color: #64748b;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-main">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold text-white d-flex align-items-center">
                <i class="fas fa-cubes me-3 text-info"></i>CyberLab <span class="fw-light opacity-50 ms-2">Control de Acceso</span>
            </span>
            <div class="d-flex">
                <a href="perfil.php" class="btn btn-outline-info btn-sm rounded-pill px-3 me-2">
                    <i class="fas fa-user-shield me-1"></i> Perfil
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="fas fa-power-off"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="portal-header">
        <div class="container">
            <h6 class="text-info fw-bold text-uppercase mb-2" style="letter-spacing: 4px;">Aprender no ocupa lugar</h6>
            <h1 class="display-5 fw-extrabold text-white">Centro de Acceso de Cátedras</h1>
            <p class="text-secondary mx-auto" style="max-width: 600px;">
                Bienvenido, <strong><?php echo $nombre_seguro; ?></strong>. Seleccione el entorno para iniciar.
            </p>
        </div>
    </div>

    <div class="subjects-grid">
        
        <a href="ids/index.php" class="subject-card sistemas">
            <div class="subject-icon"><i class="fas fa-project-diagram"></i></div>
            <div class="subject-title">Introducción al desarrollo de sistemas</div>
            <div class="subject-desc">Arquitectura, metodologías de desarrollo y ciclo de vida.</div>
            <div class="mt-auto fw-bold text-uppercase" style="color: var(--accent-purple); font-size: 0.75rem;">Acceder al Nodo <i class="fas fa-chevron-right ms-2"></i></div>
        </a>

        <a href="fdc/index.php" class="subject-card ciber">
            <div class="subject-icon"><i class="fas fa-fingerprint"></i></div>
            <div class="subject-title">CyberLab: Cibercrimen</div>
            <div class="subject-desc">Análisis de delitos, legislación y simulacros de examen.</div>
            <div class="mt-auto fw-bold text-info text-uppercase" style="font-size: 0.75rem;">Acceder al Nodo <i class="fas fa-chevron-right ms-2"></i></div>
        </a>

        <a href="cds/index.php" class="subject-card software">
            <div class="subject-icon"><i class="fas fa-code"></i></div>
            <div class="subject-title">Conceptos de desarrollo de software</div>
            <div class="subject-desc">Programación, lógica y paradigmas de desarrollo actuales.</div>
            <div class="mt-auto fw-bold text-warning text-uppercase" style="font-size: 0.75rem;">Acceder al Nodo <i class="fas fa-chevron-right ms-2"></i></div>
        </a>

        <a href="pvp/index.php" class="subject-card pvp-arena">
            <div class="subject-icon"><i class="fas fa-bolt"></i></div>
            <div class="subject-title">Arena de Duelos PvP</div>
            <div class="subject-desc">Compite 1 vs 1 y escala en el ranking global.</div>
            <div class="mt-auto fw-bold text-uppercase" style="color: #ff4757; font-size: 0.75rem;">Entrar en Combate <i class="fas fa-skull-crossbones ms-2"></i></div>
        </a>

    </div>

    <footer class="status-footer">
        <div class="container">
            <i class="fas fa-shield-alt me-2"></i> Todos los derechos reservados © Correa Dario bajo normas de la Ley 11.723 // SYSTEM_V: 4.0.1
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Seguridad: Bloqueo de inspección
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = function(e) {
            if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 67 || e.keyCode == 74)) || (e.ctrlKey && (e.keyCode == 85 || e.keyCode == 83))) {
                return false;
            }
        };
    </script>
    <?php
    // 🛡️ PROTECCIÓN SQLi: Prepared Statement para consultar si alguien me retó
    $stmt_retos = mysqli_prepare($conn, "
        SELECT r.id_reto, u.nombre as retador, r.materia 
        FROM pvp_retos r 
        JOIN usuarios u ON r.id_retador = u.id 
        WHERE r.id_desafiado = ? AND r.estado = 'pendiente' 
        LIMIT 1
    ");
    mysqli_stmt_bind_param($stmt_retos, "i", $uid);
    mysqli_stmt_execute($stmt_retos);
    $res_retos = mysqli_stmt_get_result($stmt_retos);

    if (mysqli_num_rows($res_retos) > 0):
        $reto = mysqli_fetch_assoc($res_retos);
        
        // 🛡️ PROTECCIÓN XSS: Sanitización de los datos del atacante antes de pasarlos a JavaScript
        $retador_seguro = htmlspecialchars($reto['retador'], ENT_QUOTES, 'UTF-8');
        $materia_segura = htmlspecialchars($reto['materia'], ENT_QUOTES, 'UTF-8');
        $id_reto_seguro = (int)$reto['id_reto'];
        $materia_url = urlencode($reto['materia']); // Codificado seguro para la redirección URL
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            title: '<span style="color:#ff4757">¡TE HAN RETADO A DUELO!</span>',
            // El retador seguro se inyecta aquí. Si puso un <script> en su nombre, no funcionará.
            html: '<b style="color:white; font-size: 1.2rem;"><?php echo $retador_seguro; ?></b> te ha desafiado en la categoría <b style="color:#fbbf24"><?php echo strtoupper($materia_segura); ?></b>.',
            background: '#020617',
            icon: 'warning',
            iconColor: '#ff4757',
            showCancelButton: true,
            confirmButtonColor: '#ff4757',
            cancelButtonColor: '#334155',
            confirmButtonText: '<i class="fas fa-crosshairs"></i> ACEPTAR DUELO',
            cancelButtonText: 'Rechazar',
            allowOutsideClick: false // Obliga al usuario a responder
        }).then((result) => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'pvp/gestionar_reto.php';
            const fields = {
                csrf_token: <?php echo json_encode(csrf_token()); ?>,
                id_reto: <?php echo (int)$id_reto_seguro; ?>,
                materia: <?php echo json_encode((string)$reto['materia']); ?>,
                accion: result.isConfirmed ? 'aceptar' : 'rechazar'
            };
            for (const [name, value] of Object.entries(fields)) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                form.appendChild(input);
            }
            document.body.appendChild(form);
            form.submit();
        });
    </script>
    <?php 
    endif; 
    mysqli_stmt_close($stmt_retos);
    ?>
</body>
</html>