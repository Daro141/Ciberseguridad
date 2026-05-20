<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();

// 🛡️ CASTEO ESTRICTO: Aseguramos que sea un número.
$uid = (int)$_SESSION['user_id'];

// Función de Rangos Dinámicos
function obtenerRango($xp) {
    if ($xp < 500) return "<span style='color: #888;'>Novato</span>";
    if ($xp >= 500 && $xp < 1500) return "<span style='color: #fff;'>Analista</span>";
    if ($xp >= 1500 && $xp < 3000) return "<span style='color: #fbbf24; font-weight: bold;'>Especialista</span>"; 
    return "<span style='color: #000; background: #fbbf24; padding: 2px 8px; border-radius: 4px; font-weight: 800;'>CIBER-MASTER</span>"; 
}

// 1. Ranking (Seguro porque no usa variables de usuario)
$query_ranking = "SELECT u.nombre, s.duelos_ganados, s.puntos_victoria, s.medallas_zeroday FROM pvp_stats s JOIN usuarios u ON s.id_usuario = u.id ORDER BY s.puntos_victoria DESC LIMIT 10";
$res_ranking = mysqli_query($conn, $query_ranking);

// 🛡️ PROTECCIÓN SQLi: Historial con Prepared Statement
$stmt_hist = mysqli_prepare($conn, "SELECT materia, puntaje_retador, fecha_duelo FROM pvp_historial WHERE id_retador = ? ORDER BY fecha_duelo DESC LIMIT 5");
mysqli_stmt_bind_param($stmt_hist, "i", $uid);
mysqli_stmt_execute($stmt_hist);
$res_historial = mysqli_stmt_get_result($stmt_hist);

// 🛡️ PROTECCIÓN SQLi: Retos Pendientes con Prepared Statement
$stmt_retos = mysqli_prepare($conn, "SELECT r.id_reto, u.nombre as retador, r.materia, r.modo FROM pvp_retos r JOIN usuarios u ON r.id_retador = u.id WHERE r.id_desafiado = ? AND r.estado = 'pendiente' LIMIT 1");
mysqli_stmt_bind_param($stmt_retos, "i", $uid);
mysqli_stmt_execute($stmt_retos);
$check_retos = mysqli_stmt_get_result($stmt_retos);

// Logs (Seguro, pero la salida se sanitizará abajo)
$query_logs = "SELECT * FROM pvp_logs ORDER BY fecha DESC LIMIT 6";
$res_logs = mysqli_query($conn, $query_logs);

// --- DETECTOR TEMPORAL ZERO-DAY ---
date_default_timezone_set('America/Argentina/Buenos_Aires');
$es_viernes = (date('w') == 5);
$hora_actual = (int)date('H');
$evento_activo = ($es_viernes && $hora_actual >= 20 && $hora_actual <= 23);

// DESCOMENTÁ LA LÍNEA DE ABAJO PARA FORZAR EL EVENTO AHORA MISMO Y PROBARLO:
// $evento_activo = true; 
// ----------------------------------

// 🛡️ PROTECCIÓN XSS: Sanitizamos el nombre de sesión
$nombre_seguro = htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Arena PvP</title>
    
    <link rel="icon" type="image/x-icon" href="../favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    
    <style>
        :root { --bg-deep: #020617; --glass-base: rgba(15, 23, 42, 0.6); --glass-border: rgba(255, 255, 255, 0.05); --accent-gold: #fbbf24; --text-main: #f8fafc; }
        body { background-color: var(--bg-deep); color: var(--text-main); font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; background-image: radial-gradient(at 0% 0%, rgba(255, 71, 87, 0.08) 0px, transparent 50%); display: flex; flex-direction: column; }
        .ranking-glass { background: var(--glass-base); border: 1px solid var(--glass-border); border-radius: 20px; overflow: hidden; font-family: 'Fira Code', monospace; backdrop-filter: blur(10px); }
        .ranking-header { background: rgba(255, 71, 87, 0.2); color: #ff4757; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; border-bottom: 1px solid rgba(255, 71, 87, 0.3); }
        .btn-battle { background: #ff4757; border: none; color: white; font-weight: 800; transition: all 0.3s ease; }
        .btn-battle:hover { background: #ff6b81; box-shadow: 0 0 20px rgba(255, 71, 87, 0.4); transform: scale(1.02); }
        .top-1 { color: var(--accent-gold); text-shadow: 0 0 10px rgba(251, 191, 36, 0.5); }
        .navbar-pvp { padding: 1rem 1.5rem; background: rgba(2, 6, 23, 0.95); border-bottom: 1px solid var(--accent-gold); }
        .blink { animation: blinker 1s linear infinite; }
        @keyframes blinker { 50% { opacity: 0; } }
        .blackhat-switch { position: relative; display: inline-block; width: 46px; height: 24px; flex-shrink: 0; }
        .blackhat-switch input { opacity: 0; width: 0; height: 0; }
        .bh-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #1e293b; transition: .3s; border-radius: 34px; border: 1px solid #fbbf24; }
        .bh-slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 3px; bottom: 3px; background-color: #94a3b8; transition: .3s; border-radius: 50%; }
        .blackhat-switch input:checked + .bh-slider { background-color: #fbbf24; }
        .blackhat-switch input:checked + .bh-slider:before { transform: translateX(22px); background-color: #000; }
        .btn-panel-admin { background-color: #fbbf24; color: #000; font-weight: bold; font-family: 'Fira Code', monospace; transition: 0.3s; }
        .btn-panel-admin:hover { background-color: #eab308; color: #000; box-shadow: 0 0 10px rgba(251, 191, 36, 0.5); }
        .zero-day-panel { border: 2px solid #ff4757; background: rgba(255, 71, 87, 0.1); box-shadow: 0 0 25px rgba(255, 71, 87, 0.3); }
        .zero-day-btn { background-color: #ff4757; color: white; border: none; font-weight: 900; font-family: 'Fira Code', monospace; letter-spacing: 1px; transition: 0.3s; }
        .zero-day-btn:hover { background-color: #fff; color: #ff4757; box-shadow: 0 0 20px rgba(255, 255, 255, 0.5); }
    </style>
</head>
<body>
    <nav class="navbar navbar-pvp">
        <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap gap-2">
            <a href="../index.php" class="btn btn-sm btn-outline-secondary text-white border-secondary">
                <i class="fas fa-arrow-left me-1"></i> Volver al Portal
            </a>
            <span class="text-white fw-bold fs-5 d-none d-md-block">CyberLab // <span class="text-danger">ARENA</span></span>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-warning font-monospace text-warning" data-bs-toggle="modal" data-bs-target="#modalDonar">
                    <i class="fas fa-coffee me-1"></i> Donar
                </button>
                <a href="admin_preguntas.php" class="btn btn-sm btn-panel-admin">
                    <i class="fas fa-terminal me-1"></i> Admin_Panel
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="text-center mb-5">
            <?php if($evento_activo): ?>
                <h6 class="text-danger fw-bold text-uppercase mb-2 blink" style="letter-spacing: 4px;">ALERTA DE SISTEMA</h6>
                <h1 class="display-4 fw-extrabold text-white">PROTOCOLO <span class="text-danger">ZERO-DAY</span></h1>
            <?php else: ?>
                <h6 class="text-danger fw-bold text-uppercase mb-2" style="letter-spacing: 4px;">Demuestra tu conocimiento</h6>
                <h1 class="display-4 fw-extrabold text-white">ARENA <span class="text-danger">PVP</span></h1>
            <?php endif; ?>
            <p class="text-secondary">Bienvenido, <strong><?php echo $nombre_seguro; ?></strong>.</p>
        </div>

        <div class="row g-4">
            
            <div class="col-md-4">
                <?php if ($evento_activo): ?>
                    <div class="ranking-glass zero-day-panel p-4 mb-4 text-center">
                        <i class="fas fa-biohazard text-danger mb-3" style="font-size: 3rem;"></i>
                        <h5 class="mb-3 text-white fw-bold">BRECHA CRÍTICA</h5>
                        <p class="text-white-50 small mb-4">El servidor está bajo ataque. Tienes 1 intento para resolver 10 desafíos consecutivos de todas las materias combinadas.</p>
                        <div class="p-2 mb-4 rounded" style="background: rgba(0,0,0,0.5); border: 1px dashed #ff4757;">
                            <span class="text-danger fw-bold small"><i class="fas fa-skull me-2"></i>MUERTE SÚBITA ACTIVADA</span><br>
                            <span class="text-secondary" style="font-size: 0.7rem;">(Un error = Expulsión automática)</span>
                        </div>
                        <a href="zeroday.php" class="btn zero-day-btn w-100 py-3 rounded-pill">
                            INFILTRARSE <i class="fas fa-skull-crossbones ms-2"></i>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="ranking-glass p-4 mb-4">
                        <h5 class="mb-4 text-white"><i class="fas fa-crosshairs me-2 text-danger"></i> Iniciar Duelo</h5>
                        <form action="crear_reto.php" method="POST">
                            <?php echo csrf_field(); ?>
                            <label class="small text-secondary mb-2">Seleccionar Categoría:</label>
                            <select name="materia" class="form-select bg-dark text-white border-secondary mb-3" required>
                                <option value="global">Ciber-Desafío (Global)</option>
                                <option value="ids">Sistemas</option>
                                <option value="fdc">Cibercrimen</option>
                                <option value="cds">Software</option>
                            </select>

                            <label class="small text-secondary mb-2">Seleccionar Oponente:</label>
                            <select name="oponente" class="form-select bg-dark text-white border-secondary mb-4" required>
                                <option value="aleatorio">⚡ Oponente Aleatorio</option>
                                <?php 
                                // 🛡️ PROTECCIÓN SQLi: Buscamos oponentes de forma segura
                                $stmt_compas = mysqli_prepare($conn, "SELECT id, nombre FROM usuarios WHERE id != ? ORDER BY nombre ASC");
                                mysqli_stmt_bind_param($stmt_compas, "i", $uid);
                                mysqli_stmt_execute($stmt_compas);
                                $compas = mysqli_stmt_get_result($stmt_compas);
                                
                                while($c = mysqli_fetch_assoc($compas)): 
                                ?>
                                    <option value="<?php echo (int)$c['id']; ?>">🎯 <?php echo htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8'); ?></option>
                                <?php 
                                endwhile; 
                                mysqli_stmt_close($stmt_compas);
                                ?>
                            </select>

                            <div class="mb-4 p-3 rounded d-flex align-items-center" style="background: #000; border: 1px solid #fbbf24; box-shadow: inset 0 0 10px rgba(251, 191, 36, 0.1);">
                                <label class="blackhat-switch me-3">
                                    <input type="checkbox" name="modo_blackhat" value="1">
                                    <span class="bh-slider"></span>
                                </label>
                                <div>
                                    <div class="fw-bold" style="color: #fbbf24; letter-spacing: 1px;">
                                        <i class="fas fa-skull-crossbones me-2"></i> MODO BLACKHAT
                                    </div>
                                    <div class="small mt-1" style="color: #94a3b8; line-height: 1.2;">
                                        El daño es proporcional. Quien gana, roba la misma cantidad de XP que logró anotar.
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-battle w-100 py-3 rounded-pill">
                                LANZAR RETO <i class="fas fa-bolt ms-2"></i>
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <div class="ranking-glass">
                    <div class="ranking-header p-3"><span><i class="fas fa-trophy me-2"></i> Top Especialistas</span></div>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0">
                            <thead><tr class="text-secondary small"><th class="ps-4">POS</th><th>USUARIO / RANGO</th><th class="text-center">VICTORIAS</th><th class="text-center">XP PUNTOS</th></tr></thead>
                            <tbody>
                                <?php $pos = 1; if(mysqli_num_rows($res_ranking) > 0): while($row = mysqli_fetch_assoc($res_ranking)): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold <?php echo ($pos == 1) ? 'top-1' : ''; ?>"><?php echo str_pad($pos, 2, "0", STR_PAD_LEFT); ?></td>
                                        <td>
                                            <div class="fw-bold">
                                                <?php echo htmlspecialchars($row['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                                                <?php 
                                                // Mostramos las medallas ZeroDay
                                                if(isset($row['medallas_zeroday']) && $row['medallas_zeroday'] > 0) {
                                                    echo '<span class="ms-2" title="Superviviente Zero-Day">';
                                                    for($i=0; $i<$row['medallas_zeroday']; $i++) {
                                                        echo '<i class="fas fa-skull text-danger me-1" style="font-size:0.8rem; filter: drop-shadow(0 0 2px red);"></i>';
                                                    }
                                                    echo '</span>';
                                                }
                                                ?>
                                            </div>
                                            <div style="font-size: 0.75rem; margin-top: 2px;"><?php echo obtenerRango($row['puntos_victoria']); ?></div>
                                        </td>
                                        <td class="text-center text-info align-middle"><?php echo (int)$row['duelos_ganados']; ?></td>
                                        <td class="text-center fw-bold text-danger align-middle"><?php echo (int)$row['puntos_victoria']; ?></td>
                                    </tr>
                                <?php $pos++; endwhile; else: ?>
                                    <tr><td colspan="4" class="text-center py-4 text-secondary italic">No hay datos.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="ranking-glass">
                    <div class="ranking-header p-3"><span><i class="fas fa-history me-2"></i> Mis Últimos Desafíos</span></div>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0">
                            <thead><tr class="text-secondary small"><th class="ps-4">FECHA</th><th>MATERIA</th><th class="text-center">XP OBTENIDO</th></tr></thead>
                            <tbody>
                                <?php if(mysqli_num_rows($res_historial) > 0): while($h = mysqli_fetch_assoc($res_historial)): ?>
                                    <tr>
                                        <td class="ps-4 small text-secondary"><?php echo date('d/m/Y H:i', strtotime($h['fecha_duelo'])); ?></td>
                                        <td>
                                            <?php if($h['materia'] == 'zeroday'): ?>
                                                <span class="badge bg-dark border border-danger text-danger"><i class="fas fa-biohazard me-1"></i> ZERO-DAY</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><?php echo strtoupper(htmlspecialchars($h['materia'], ENT_QUOTES, 'UTF-8')); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center fw-bold text-warning">+<?php echo (int)$h['puntaje_retador']; ?> XP</td>
                                    </tr>
                                <?php endwhile; else: ?>
                                    <tr><td colspan="3" class="text-center py-4 text-secondary italic">Aún no has participado en duelos.</td></tr>
                                <?php endif; 
                                mysqli_stmt_close($stmt_hist);
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="ranking-glass" style="border-color: #fbbf24;">
                    <div class="p-2 d-flex justify-content-between align-items-center" style="background: #fbbf24; color: #000; font-weight: 800; font-family: 'Fira Code', monospace;">
                        <span><i class="fas fa-terminal me-2"></i> SYSTEM_LOG // BRECHAS DETECTADAS</span>
                        <span class="spinner-grow spinner-grow-sm text-danger" role="status" aria-hidden="true"></span>
                    </div>
                    <div class="p-3" style="background: #000; font-family: 'Fira Code', monospace; font-size: 0.85rem; height: 200px; overflow-y: auto;">
                        <?php if(mysqli_num_rows($res_logs) > 0): while($log = mysqli_fetch_assoc($res_logs)): 
                            $color = '#38bdf8'; if($log['tipo'] == 'warning') $color = '#fbbf24'; if($log['tipo'] == 'critical') $color = '#ff4757'; if($log['tipo'] == 'success') $color = '#22c55e';
                        ?>
                            <div class="mb-1"><span class="text-secondary">[<?php echo date('H:i:s', strtotime($log['fecha'])); ?>]</span> <span style="color: <?php echo $color; ?>;">> <?php echo htmlspecialchars($log['mensaje'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                        <?php endwhile; else: ?>
                            <div class="text-secondary">>_ Esperando eventos de seguridad...</div>
                        <?php endif; ?>
                        <div class="text-secondary mt-2" style="color: #fbbf24 !important;">>_ <span class="blink">█</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDonar" tabindex="-1" aria-labelledby="modalDonarLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: rgba(2, 6, 23, 0.95); border: 1px solid #fbbf24; backdrop-filter: blur(20px); border-radius: 24px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white" id="modalDonarLabel"><i class="fas fa-rocket text-warning me-2"></i>Apoyar al Proyecto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-5 pt-4">
                    <p class="text-white-50 small mb-4 px-3">Si el CyberLab te ayudó a estudiar o te salvó las papas en un parcial, podés invitarnos un café para mantener los servidores activos. ¡Todo suma!</p>
                    <div class="bg-white p-3 rounded-4 d-inline-block mb-3" style="border: 4px solid #fbbf24; box-shadow: 0 10px 25px rgba(251, 191, 36, 0.2);">
                        <img src="../img/qr_donacion.png" alt="QR Mercado Pago" width="180" height="180">
                    </div>
                    <div class="text-white mt-2">
                        <span class="opacity-50 small text-uppercase tracking-widest">O transferí al Alias:</span><br>
                        <span class="fw-bold fs-4 text-warning user-select-all" style="font-family: 'Fira Code', monospace;">cyberlab.mp</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php if (mysqli_num_rows($check_retos) > 0 && !$evento_activo): 
        $reto = mysqli_fetch_assoc($check_retos);
        $es_blackhat = ($reto['modo'] === 'blackhat');
        $color_alerta = $es_blackhat ? '#fbbf24' : '#ff4757';
        $titulo = $es_blackhat ? '¡ATAQUE BLACKHAT INMINENTE!' : '¡TE HAN RETADO A DUELO!';
        
        // 🛡️ PROTECCIÓN XSS: Sanitizamos antes de usar en JS
        $retador_seguro = htmlspecialchars($reto['retador'], ENT_QUOTES, 'UTF-8');
        $materia_segura = htmlspecialchars($reto['materia'], ENT_QUOTES, 'UTF-8');
        $id_reto_seguro = (int)$reto['id_reto'];
        $materia_url = urlencode($reto['materia']);
    ?>
    <script>
        Swal.fire({
            title: '<span style="color:<?php echo $color_alerta; ?>"><?php echo $titulo; ?></span>',
            html: '<b style="color:white; font-size: 1.2rem;"><?php echo $retador_seguro; ?></b> te ha desafiado en <b style="color:#fbbf24"><?php echo strtoupper($materia_segura); ?></b>.<br><br><?php echo $es_blackhat ? '<span style="color:#ff4757; font-weight:bold;">EL GANADOR ROBARÁ UNA CANTIDAD EXACTA A SU PUNTAJE. ¡TUS PUNTOS ESTÁN EN RIESGO!</span>' : ''; ?>',
            background: '#020617',
            icon: '<?php echo $es_blackhat ? "error" : "warning"; ?>',
            iconColor: '<?php echo $color_alerta; ?>',
            showCancelButton: true,
            confirmButtonColor: '<?php echo $color_alerta; ?>',
            cancelButtonColor: '#334155',
            confirmButtonText: '<i class="fas fa-crosshairs"></i> ACEPTAR',
            cancelButtonText: 'Evadir',
            allowOutsideClick: false
        }).then((result) => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'gestionar_reto.php';
            const fields = {
                csrf_token: <?php echo json_encode(csrf_token()); ?>,
                accion: result.isConfirmed ? 'aceptar' : 'rechazar',
                id_reto: '<?php echo $id_reto_seguro; ?>',
                materia: '<?php echo $materia_url; ?>'
            };
            Object.keys(fields).forEach((name) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = fields[name];
                form.appendChild(input);
            });
            document.body.appendChild(form);
            form.submit();
        });
    </script>
    <?php 
    mysqli_stmt_close($stmt_retos);
    endif; 
    ?>

    <?php if(isset($_GET['msg'])): ?>
        <script>
            // Las comparaciones directas en PHP bloquean la ejecución de código.
            <?php if($_GET['msg'] == 'duelo_completado'): ?>
            Swal.fire({ title: '<span style="color:#ff4757">¡FIN DEL DUELO!</span>', html: '<b style="color:white">Has sumado <?php echo (int)$_GET['puntos']; ?> XP.</b>', background: '#020617', confirmButtonColor: '#ff4757', icon: 'success' });
            <?php elseif($_GET['msg'] == 'trampa_detectada'): ?>
            Swal.fire({ title: '<span style="color:#ff4757">¡ANOMALÍA DETECTADA!</span>', html: '<b style="color:white">Duelo inválido por tiempo anómalo.</b>', background: '#020617', confirmButtonColor: '#ff4757', icon: 'error' });
            <?php elseif($_GET['msg'] == 'fondos_insuficientes'): ?>
            Swal.fire({ title: '<span style="color:#fbbf24">FONDOS INSUFICIENTES</span>', html: '<b style="color:white">Necesitas al menos 100 XP para participar en duelos BlackHat.</b>', background: '#020617', confirmButtonColor: '#fbbf24', icon: 'warning' });
            <?php elseif($_GET['msg'] == 'reto_rechazado'): ?>
            Swal.fire({ title: '<span style="color:#ff4757">RETO DECLINADO</span>', html: '<b style="color:white">Has esquivado el enfrentamiento.</b>', background: '#020617', confirmButtonColor: '#ff4757', icon: 'info' });
            
            /* ALERTAS ZERO-DAY */
            <?php elseif($_GET['msg'] == 'zeroday_victoria'): ?>
            Swal.fire({ title: '<span style="color:#fbbf24">¡INFILTRACIÓN EXITOSA!</span>', html: '<b style="color:white">Sobreviviste al Protocolo Zero-Day.<br>Ganaste <span style="color:#ff4757;">+2000 XP</span> y la Medalla de Élite.</b>', background: '#020617', confirmButtonColor: '#ff4757', icon: 'success' });
            <?php elseif($_GET['msg'] == 'zeroday_muerte'): ?>
            Swal.fire({ title: '<span style="color:#ff4757">¡SISTEMA COMPROMETIDO!</span>', html: '<b style="color:white">Respuesta incorrecta. Fuiste expulsado del servidor. Vuelve a intentarlo el próximo viernes.</b>', background: '#020617', confirmButtonColor: '#ff4757', icon: 'error' });
            <?php elseif($_GET['msg'] == 'zeroday_jugado'): ?>
            Swal.fire({ title: '<span style="color:#fbbf24">ACCESO DENEGADO</span>', html: '<b style="color:white">Ya agotaste tu intento de hoy. El evento Zero-Day es de vida o muerte (1 intento).</b>', background: '#020617', confirmButtonColor: '#fbbf24', icon: 'warning' });
            <?php endif; ?>
        </script>
    <?php endif; ?>

    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = function(e) { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 67 || e.keyCode == 74)) || (e.ctrlKey && (e.keyCode == 85 || e.keyCode == 83))) { return false; } };
    </script>
</body>
</html>