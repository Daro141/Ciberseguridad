<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/upload.php';
require_once __DIR__ . '/../db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    rate_limit_or_fail('admin_panel_' . basename(__DIR__) . '_' . (int)$_SESSION['user_id'], 40, 600);
}

$blocked_get_actions = ['del_ley','del_bib','del_pregunta','del_recurso','mod_rol','purge_uid','del_ej_adv'];
foreach ($blocked_get_actions as $blocked_get_action) {
    if (isset($_GET[$blocked_get_action])) {
        http_response_code(405);
        exit('Acción bloqueada: las operaciones administrativas sensibles deben ejecutarse por POST con token CSRF.');
    }
}

$mensaje = "";

// Acciones administrativas sensibles: solo POST + CSRF.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action'])) {
    $action = (string)$_POST['admin_action'];
    if ($action === 'del_pregunta') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = mysqli_prepare($conn, 'DELETE FROM ejercicios_cds WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        audit_log('cds_admin_del_pregunta', ['id' => $id]);
        header('Location: admin.php'); exit;
    }
    if ($action === 'del_recurso') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = mysqli_prepare($conn, 'DELETE FROM biblioteca_cds WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'i', $id); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
        audit_log('cds_admin_del_recurso', ['id' => $id]);
        header('Location: admin.php'); exit;
    }
    if ($action === 'mod_rol') {
        $uid = (int)($_POST['uid'] ?? 0);
        $to = ($_POST['to'] ?? '') === 'admin' ? 'admin' : 'alumno';
        if ($uid > 0 && $uid !== (int)$_SESSION['user_id']) {
            $stmt = mysqli_prepare($conn, 'UPDATE usuarios SET rol = ? WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'si', $to, $uid); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log('cds_admin_mod_rol', ['uid' => $uid, 'to' => $to]);
        }
        header('Location: admin.php'); exit;
    }
    if ($action === 'purge_uid') {
        $uid = (int)($_POST['uid'] ?? 0);
        if ($uid > 0 && $uid !== (int)$_SESSION['user_id']) {
            $stmt = mysqli_prepare($conn, 'DELETE FROM usuarios WHERE id = ?');
            mysqli_stmt_bind_param($stmt, 'i', $uid); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log('cds_admin_purge_uid', ['uid' => $uid]);
        }
        header('Location: admin.php'); exit;
    }
    if ($action === 'del_ej_adv') {
        $eid = (int)($_POST['id'] ?? 0); $mod = (int)($_POST['mod'] ?? 0);
        $tablas_mod_post = [1 => 'ejercicios_cds', 2 => 'ejercicios_cds_p2', 3 => 'ejercicios_cds_p3', 4 => 'ejercicios_cds_p4'];
        if ($eid > 0 && isset($tablas_mod_post[$mod])) {
            $tabla = $tablas_mod_post[$mod];
            $stmt = mysqli_prepare($conn, "DELETE FROM $tabla WHERE id = ?");
            mysqli_stmt_bind_param($stmt, 'i', $eid); mysqli_stmt_execute($stmt); mysqli_stmt_close($stmt);
            audit_log('cds_admin_del_ej_adv', ['id' => $eid, 'mod' => $mod]);
        }
        header('Location: admin.php'); exit;
    }
}

// ==========================================================
// 1. LÓGICA DE GESTIÓN LEGACY (INTACTA DEL ORIGINAL)
// ==========================================================

if (isset($_POST['add_pregunta'])) {
    $tema = mysqli_real_escape_string($conn, $_POST['tema']);
    $preg = mysqli_real_escape_string($conn, $_POST['pregunta']);
    $meta = mysqli_real_escape_string($conn, $_POST['metadata']);
    $corr = mysqli_real_escape_string($conn, $_POST['respuesta_correcta']);
    try {
        mysqli_query($conn, "INSERT INTO ejercicios_cds (tema, pregunta, metadata, respuesta_correcta, justificacion) VALUES ('$tema', '$preg', '$meta', '$corr', '')");
        $mensaje = "DB_UPDATE: REACTIVO LEGACY INYECTADO";
    } catch (Exception $e) { $mensaje = "Error al insertar: " . $e->getMessage(); }
}

// Acción legacy por GET eliminada: usar el handler POST + CSRF superior.

if (isset($_POST['add_recurso'])) {
    $tit = mysqli_real_escape_string($conn, $_POST['titulo']);
    $desc = mysqli_real_escape_string($conn, $_POST['descripcion']);
    $archivo = mysqli_real_escape_string($conn, $_POST['archivo']); 
    $cat = mysqli_real_escape_string($conn, $_POST['categoria']);
    $tipo = mysqli_real_escape_string($conn, $_POST['tipo'] ?? 'PDF');

    try {
        mysqli_query($conn, "INSERT INTO biblioteca_cds (titulo, descripcion, file_url, categoria, tipo) VALUES ('$tit', '$desc', '$archivo', '$cat', '$tipo')");
        $mensaje = "STORAGE_SYNC: RECURSO PUBLICADO EN BIBLIOTECA";
    } catch(Exception $e){}
}

// Acción legacy por GET eliminada: usar el handler POST + CSRF superior.

// ==========================================================
// 2. NUEVA LÓGICA DE GESTIÓN (USUARIOS, CHAT Y MÓDULOS M1-M4)
// ==========================================================

// Acción legacy por GET eliminada: usar el handler POST + CSRF superior.

// Acción legacy por GET eliminada: usar el handler POST + CSRF superior.

if (isset($_POST['wipe_intel'])) {
    try { mysqli_query($conn, "TRUNCATE TABLE chat_cds"); $mensaje = "SISTEMA: HISTORIAL DE CHAT PURGADO."; } catch(Exception $e){}
}

// Acción legacy por GET eliminada: usar el handler POST + CSRF superior.

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar_ejercicio_adv'])) {
    $id = (int)$_POST['edit_id'];
    $mod = (int)$_POST['edit_mod'];
    $tipo = mysqli_real_escape_string($conn, $_POST['tipo']);
    $tema = mysqli_real_escape_string($conn, $_POST['tema']);
    $pregunta = mysqli_real_escape_string($conn, $_POST['pregunta']);
    $metadata = mysqli_real_escape_string($conn, $_POST['metadata']);
    $respuesta = mysqli_real_escape_string($conn, $_POST['respuesta']);
    $justificacion = mysqli_real_escape_string($conn, $_POST['justificacion']);
    
    $tablas_mod = [1 => 'ejercicios_cds', 2 => 'ejercicios_cds_p2', 3 => 'ejercicios_cds_p3', 4 => 'ejercicios_cds_p4'];
    if(array_key_exists($mod, $tablas_mod)) {
        $tabla = $tablas_mod[$mod];
        try {
            mysqli_query($conn, "UPDATE $tabla SET tipo='$tipo', tema='$tema', pregunta='$pregunta', metadata='$metadata', respuesta_correcta='$respuesta', justificacion='$justificacion' WHERE id=$id");
            $mensaje = "REGISTRO (MÓDULO $mod) ACTUALIZADO CON ÉXITO.";
        } catch (Exception $e) { $mensaje = "Error DB: Faltan columnas en la tabla $tabla."; }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nuevo_ejercicio_avanzado'])) {
    $mod = (int)$_POST['modulo'];
    $tipo = mysqli_real_escape_string($conn, $_POST['tipo']); 
    $origen = mysqli_real_escape_string($conn, $_POST['origen']); 
    
    $tema_base = mysqli_real_escape_string($conn, $_POST['tema']);
    $tema = ($origen == 'parcial') ? "[PARCIAL] " . $tema_base : $tema_base;
    
    $pregunta = mysqli_real_escape_string($conn, $_POST['pregunta']);
    $metadata = mysqli_real_escape_string($conn, $_POST['metadata']);
    $respuesta = mysqli_real_escape_string($conn, $_POST['respuesta']);
    $justificacion = mysqli_real_escape_string($conn, $_POST['justificacion']);
    
    $tablas_mod = [1 => 'ejercicios_cds', 2 => 'ejercicios_cds_p2', 3 => 'ejercicios_cds_p3', 4 => 'ejercicios_cds_p4'];
    if(array_key_exists($mod, $tablas_mod)) {
        $tabla = $tablas_mod[$mod];
        try {
            mysqli_query($conn, "INSERT INTO $tabla (tipo, tema, pregunta, metadata, respuesta_correcta, justificacion) VALUES ('$tipo', '$tema', '$pregunta', '$metadata', '$respuesta', '$justificacion')");
            $msg_origen = ($origen == 'parcial') ? "Simulador de Parciales" : "Laboratorio de Práctica";
            $mensaje = "CARGADO CORRECTAMENTE EN EL $msg_origen (MÓDULO $mod).";
        } catch (Exception $e) { $mensaje = "Error DB: Asegurate de haber creado las columnas 'tipo' y 'justificacion' en $tabla."; }
    }
}

// ==========================================================
// 3. RECOPILACIÓN DE DATOS BLINDADA CON TRY/CATCH
// ==========================================================
function contar($conn, $tabla) { 
    try {
        $res = mysqli_query($conn, "SELECT id FROM $tabla"); 
        return $res ? mysqli_num_rows($res) : 0; 
    } catch (Exception $e) { return 0; }
}

$count_u = contar($conn, 'usuarios');
$count_d = contar($conn, 'biblioteca_cds');
$count_q = contar($conn, 'ejercicios_cds') + contar($conn, 'ejercicios_cds_p2') + contar($conn, 'ejercicios_cds_p3') + contar($conn, 'ejercicios_cds_p4');

$avg_p = 0;
try {
    $res_avg = mysqli_query($conn, "SELECT AVG(puntaje) as t FROM parciales_historial_cds");
    if ($res_avg) {
        $row_avg = mysqli_fetch_assoc($res_avg);
        $avg_p = $row_avg['t'] ?? 0;
    }
} catch(Exception $e) {}

$users = false;
try { $users = mysqli_query($conn, "SELECT * FROM usuarios ORDER BY rol ASC, nombre ASC"); } catch(Exception $e){}

$docs = false;
try { $docs = mysqli_query($conn, "SELECT * FROM biblioteca_cds ORDER BY id DESC"); } catch(Exception $e){}

$preguntas_legacy = false;
try { $preguntas_legacy = mysqli_query($conn, "SELECT * FROM ejercicios_cds ORDER BY id DESC"); } catch(Exception $e){}

$todos_ejercicios_cds = [];
$tablas_mod = [1 => 'ejercicios_cds', 2 => 'ejercicios_cds_p2', 3 => 'ejercicios_cds_p3', 4 => 'ejercicios_cds_p4'];
foreach($tablas_mod as $mod_num => $tabla_nombre) {
    try {
        $ej_res = mysqli_query($conn, "SELECT id, tema, pregunta, tipo, metadata, respuesta_correcta, justificacion FROM $tabla_nombre ORDER BY id DESC");
        if($ej_res) {
            while($e = mysqli_fetch_assoc($ej_res)) {
                $e['modulo'] = $mod_num;
                $todos_ejercicios_cds[] = $e;
            }
        }
    } catch (Exception $e) {
        // Si falta la tabla o la columna, lo ignora y no rompe la pagina
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">    
    <meta charset="UTF-8">
    <title>ADMIN_CORE // CyberLab CDS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #020617; --accent: #facc15; --card: rgba(15, 23, 42, 0.7); --border: rgba(255, 255, 255, 0.1); }
        body { background: var(--bg); color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; background-image: radial-gradient(circle at 50% 0%, rgba(250, 204, 21, 0.05) 0%, transparent 75%); min-height: 100vh; }
        
        .header-admin { background: rgba(0,0,0,0.8); backdrop-filter: blur(10px); border-bottom: 2px solid var(--accent); padding: 20px 40px; position: sticky; top: 0; z-index: 1000; }
        .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 20px; display: flex; align-items: center; gap: 20px; }
        .stat-icon { width: 50px; height: 50px; background: rgba(250, 204, 21, 0.1); color: var(--accent); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
        
        .admin-box { background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 30px; backdrop-filter: blur(10px); height: 100%; }
        
        .form-control, .form-select { background: rgba(0,0,0,0.3); border: 1px solid var(--border); color: #fff; border-radius: 12px; padding: 12px; font-size: 0.9rem; }
        .form-control:focus, .form-select:focus { border-color: var(--accent); color: #fff; background: rgba(0,0,0,0.8); box-shadow: none; }
        option { background-color: #0f172a; color: #ffffff; font-weight: 600; padding: 10px; }

        .btn-glow { background: var(--accent); color: #000; font-weight: 800; border-radius: 12px; border: none; transition: 0.3s; padding: 12px; text-transform: uppercase; }
        .btn-glow:hover { transform: scale(1.02); background: #fff; }

        .table-custom { width: 100%; border-collapse: separate; border-spacing: 0 5px; font-size: 0.85rem; }
        .table-custom td { padding: 12px; background: rgba(255,255,255,0.02); vertical-align: middle; }
        .table-custom tr:hover td { background: rgba(250, 204, 21, 0.05); }
        .td-truncate { max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .scroll-area { max-height: 400px; overflow-y: auto; padding-right: 5px; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 10px; }
        ::-webkit-scrollbar-track { background: rgba(0,0,0,0.2); }
    </style>
</head>
<body class="pb-5">

    <header class="header-admin d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-0">ADMIN_<span style="color:var(--accent)">COMMAND</span></h2>
            <p class="small mb-0 opacity-50 font-monospace">SISTEMA DE GESTIÓN TÉCNICA // CDS</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="index.php" class="btn btn-outline-warning rounded-pill px-4 fw-bold">DASHBOARD</a>
        </div>
    </header>

    <div class="container-fluid px-lg-5">
        <?php if($mensaje): ?>
            <div class="alert alert-warning border-0 bg-warning bg-opacity-25 text-white fw-bold mb-4 py-3"><i class="fas fa-terminal me-2 text-warning"></i><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <div class="row g-4 mb-5">
            <div class="col-md-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-users"></i></div><div><div class="small opacity-50 fw-bold">USUARIOS</div><div class="fs-4 fw-bold"><?php echo $count_u; ?></div></div></div></div>
            <div class="col-md-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-database"></i></div><div><div class="small opacity-50 fw-bold">REACTIVOS (GLOBAL)</div><div class="fs-4 fw-bold"><?php echo $count_q; ?></div></div></div></div>
            <div class="col-md-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-folder-open"></i></div><div><div class="small opacity-50 fw-bold">BIBLIOTECA</div><div class="fs-4 fw-bold"><?php echo $count_d; ?></div></div></div></div>
            <div class="col-md-3"><div class="stat-card"><div class="stat-icon"><i class="fas fa-chart-line"></i></div><div><div class="small opacity-50 fw-bold">PROM. HISTÓRICO</div><div class="fs-4 fw-bold text-success"><?php echo number_format($avg_p, 1); ?></div></div></div></div>
        </div>

        <h5 class="fw-bold mb-4 text-white"><i class="fas fa-archive text-secondary me-2"></i>Módulos Legacy y Recursos de Biblioteca</h5>
        <div class="row g-4 mb-5">
            
            <div class="col-xl-4">
                <div class="admin-box">
                    <h6 class="fw-bold text-warning mb-4">CARGAR RECURSO</h6>
                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="small fw-bold opacity-50 mb-1">TIPO DE RECURSO</label>
                            <select class="form-select bg-dark text-white" id="selectorTipo" onchange="toggleForm(this.value)">
                                <option value="archivo">Archivo Local (uploads_cds)</option>
                                <option value="youtube">Video YouTube (Link)</option>
                            </select>
                        </div>
                        <div class="mb-3"><input type="text" name="titulo" class="form-control" placeholder="TÍTULO" required></div>
                        <div class="mb-3" id="campoArchivo">
                            <input type="text" name="archivo" id="inputArchivo" class="form-control" placeholder="NOMBRE ARCHIVO (ej: clase1.pdf)">
                        </div>
                        <div class="mb-3 d-none" id="campoYoutube">
                            <input type="text" id="inputYoutube" class="form-control" placeholder="URL: https://www.youtube.com/...">
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6"><input type="text" name="categoria" class="form-control" placeholder="CATEGORÍA" required></div>
                            <div class="col-6" id="campoExt">
                                <select name="tipo" class="form-select bg-dark text-white">
                                    <option value="PDF">PDF</option><option value="PPTX">PPTX</option><option value="ZIP">ZIP</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-4"><textarea name="descripcion" class="form-control" rows="2" placeholder="DESCRIPCIÓN BREVE..."></textarea></div>
                        <button type="submit" name="add_recurso" class="btn btn-glow w-100">SINCRONIZAR RECURSO</button>
                    </form>
                    <hr class="border-secondary opacity-25 my-4">
                    <h6 class="fw-bold text-white mb-3">LISTADO DE BIBLIOTECA</h6>
                    <div class="scroll-area" style="max-height: 200px;">
                        <table class="table-custom">
                            <tbody>
                                <?php if($docs): while($d = mysqli_fetch_assoc($docs)): ?>
                                <tr>
                                    <td class="fw-bold text-white"><?php echo htmlspecialchars($d['titulo']); ?></td>
                                    <td class="td-truncate opacity-50"><?php echo htmlspecialchars($d['file_url']); ?></td>
                                    <td class="text-end"><form method="POST" class="d-inline" onsubmit="return confirm('¿Borrar?')"><?php echo csrf_field(); ?><input type="hidden" name="admin_action" value="del_recurso"><input type="hidden" name="id" value="<?php echo (int)$d['id']; ?>"><button type="submit" class="btn btn-link text-danger p-0"><i class="fas fa-trash-alt"></i></button></form></td>
                                </tr>
                                <?php endwhile; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="admin-box">
                    <h6 class="fw-bold text-warning mb-4">NUEVO REACTIVO (Módulo 1 Estándar)</h6>
                    <form method="POST" class="mb-4">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <select name="tema" class="form-select bg-dark text-white"><option>Lógica</option><option>Sintaxis</option><option>Memoria</option><option>Control</option><option>Seguridad</option></select>
                        </div>
                        <div class="mb-3"><textarea name="pregunta" class="form-control" rows="3" placeholder="PREGUNTA O CÓDIGO..." required></textarea></div>
                        <div class="mb-3"><input type="text" name="metadata" class="form-control" placeholder="OPCIONES FALSAS (Por coma)"></div>
                        <div class="mb-4"><input type="text" name="respuesta_correcta" class="form-control" placeholder="RESPUESTA CORRECTA" required></div>
                        <button type="submit" name="add_pregunta" class="btn btn-glow w-100">INYECTAR CÓDIGO</button>
                    </form>
                    <hr class="border-secondary opacity-25 my-4">
                    <h6 class="fw-bold text-white mb-3">BASE DE CONOCIMIENTO (Legacy)</h6>
                    <div class="scroll-area" style="max-height: 200px;">
                        <table class="table-custom">
                            <tbody>
                                <?php if($preguntas_legacy): while($p = mysqli_fetch_assoc($preguntas_legacy)): ?>
                                <tr>
                                    <td><span class="badge border border-warning text-warning"><?php echo strtoupper($p['tema']); ?></span></td>
                                    <td class="td-truncate" title="<?php echo htmlspecialchars($p['pregunta']); ?>"><?php echo htmlspecialchars($p['pregunta']); ?></td>
                                    <td class="text-end"><form method="POST" class="d-inline" onsubmit="return confirm('¿Borrar?')"><?php echo csrf_field(); ?><input type="hidden" name="admin_action" value="del_pregunta"><input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>"><button type="submit" class="btn btn-link text-danger p-0"><i class="fas fa-trash-alt"></i></button></form></td>
                                </tr>
                                <?php endwhile; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="admin-box">
                    <div class="d-flex justify-content-between mb-4">
                        <h6 class="fw-bold text-info">CONTROL DE PERSONAL</h6>
                        <form method="POST">
                        <?php echo csrf_field(); ?><button type="submit" name="wipe_intel" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('¿Borrar historial de chat global?')">PURGAR CHAT</button></form>
                    </div>
                    <input type="text" id="uIn" onkeyup="filtrar('uIn','uTab')" class="form-control mb-3" placeholder="Buscar analista...">
                    <div class="scroll-area" style="max-height: 550px;">
                        <table class="table-custom" id="uTab">
                            <tbody>
                                <?php if($users): while($u = mysqli_fetch_assoc($users)): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo htmlspecialchars($u['nombre']); ?></td>
                                    <td><span class="badge <?php echo $u['rol']=='admin'?'bg-info text-dark':'bg-secondary'; ?>"><?php echo strtoupper($u['rol']); ?></span></td>
                                    <td class="text-end">
                                        <form method="POST" class="d-inline"><?php echo csrf_field(); ?><input type="hidden" name="admin_action" value="mod_rol"><input type="hidden" name="uid" value="<?php echo (int)$u['id']; ?>"><input type="hidden" name="to" value="<?php echo $u['rol']=='admin'?'alumno':'admin'; ?>"><button type="submit" class="btn btn-link text-warning p-0 me-2" title="Cambiar Rol"><i class="fas fa-sync"></i></button></form>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('¿Revocar acceso al usuario?')"><?php echo csrf_field(); ?><input type="hidden" name="admin_action" value="purge_uid"><input type="hidden" name="uid" value="<?php echo (int)$u['id']; ?>"><button type="submit" class="btn btn-link text-danger p-0"><i class="fas fa-user-slash"></i></button></form>
                                    </td>
                                </tr>
                                <?php endwhile; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <h5 class="fw-bold mb-4 text-white"><i class="fas fa-network-wired text-warning me-2"></i>Motor Central de Evaluaciones (Cuatrimestral)</h5>
        
        <div class="row g-4 mb-5">
            <div class="col-lg-5">
                <div class="admin-box" style="border-color: #3b82f6;">
                    <h6 class="fw-bold mb-4" style="color: #3b82f6;"><i class="fas fa-flask me-2"></i>Cargar Laboratorio Lógico (Prácticas)</h6>
                    <form method="POST" class="row g-3">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="origen" value="practica">
                        <div class="col-6"><select name="modulo" class="form-select bg-dark text-white" required><option value="1">Módulo 1</option><option value="2">Módulo 2</option><option value="3">Módulo 3</option><option value="4">Módulo 4</option></select></div>
                        <div class="col-6"><select name="tipo" class="form-select bg-dark text-white" required><option value="choice">M. Choice</option><option value="trampa">Preg. Trampa</option></select></div>
                        <div class="col-12"><input type="text" name="tema" class="form-control" placeholder="TEMA (Ej: Estructuras de Control)" required></div>
                        <div class="col-12"><textarea name="pregunta" class="form-control" rows="2" placeholder="PREGUNTA O FRAGMENTO DE CÓDIGO..." required></textarea></div>
                        <div class="col-12"><textarea name="metadata" class="form-control" rows="2" placeholder="OPCIONES INCORRECTAS (Por coma)..." required></textarea></div>
                        <div class="col-12"><input type="text" name="respuesta" class="form-control" placeholder="RESPUESTA CORRECTA EXACTA" required></div>
                        <div class="col-12"><textarea name="justificacion" class="form-control" rows="2" placeholder="[NUEVO] JUSTIFICACIÓN ACADÉMICA DE LA RESPUESTA..."></textarea></div>
                        <div class="col-12"><button type="submit" name="nuevo_ejercicio_avanzado" class="btn w-100 rounded-pill fw-bold text-white" style="background: #3b82f6;">GUARDAR EN PRÁCTICA</button></div>
                    </form>
                </div>

                <div class="admin-box mt-4" style="border-color: #f43f5e;">
                    <h6 class="fw-bold mb-4" style="color: #f43f5e;"><i class="fas fa-gavel me-2"></i>Cargar Simulador (Examen Parcial)</h6>
                    <form method="POST" class="row g-3">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="origen" value="parcial">
                        <div class="col-6"><select name="modulo" class="form-select bg-dark text-white" required><option value="1">Parcial Nº 1</option><option value="2">Parcial Nº 2</option><option value="3">Parcial Nº 3</option><option value="4">Parcial Nº 4</option></select></div>
                        <div class="col-6"><select name="tipo" class="form-select bg-dark text-white" required><option value="choice">M. Choice</option></select></div>
                        <div class="col-12"><input type="text" name="tema" class="form-control" placeholder="CATEGORÍA (Ej: Funciones PHP)..." required></div>
                        <div class="col-12"><textarea name="pregunta" class="form-control" rows="2" placeholder="Describa el Escenario a evaluar..." required></textarea></div>
                        <div class="col-12"><textarea name="metadata" class="form-control" rows="2" placeholder="Respuestas erróneas (trampas para el alumno)..." required></textarea></div>
                        <div class="col-12"><input type="text" name="respuesta" class="form-control" placeholder="VEREDICTO CORRECTO..." required></div>
                        <div class="col-12"><textarea name="justificacion" class="form-control" rows="2" placeholder="[NUEVO] JUSTIFICACIÓN O EXPLICACIÓN DEL ERROR COMÚN..."></textarea></div>
                        <div class="col-12"><button type="submit" name="nuevo_ejercicio_avanzado" class="btn w-100 rounded-pill fw-bold text-white" style="background: #f43f5e;">GUARDAR EN PARCIAL</button></div>
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="admin-box" style="border-color: var(--accent);">
                    <h6 class="fw-bold text-warning mb-4"><i class="fas fa-globe me-2"></i>Repositorio Global de Exámenes (M1 - M4)</h6>
                    <input type="text" id="EIn" onkeyup="filtrar('EIn', 'ETab')" class="form-control mb-3" placeholder="Buscar por tema, pregunta o módulo...">
                    <div class="scroll-area" style="max-height: 1050px;">
                        <table class="table-custom" id="ETab">
                            <tbody>
                                <?php foreach($todos_ejercicios_cds as $ej): ?>
                                <tr>
                                    <td class="small">
                                        <span class="badge mb-1 text-dark" style="background: var(--accent);">MOD <?php echo $ej['modulo']; ?></span>
                                        <?php if(strpos($ej['tema'], '[PARCIAL]') !== false): ?>
                                            <span class="badge bg-danger border border-danger mb-1">EXAMEN</span>
                                        <?php endif; ?>
                                        <div class="text-white-50 mt-1"><?php echo htmlspecialchars(substr($ej['pregunta'], 0, 70)) . '...'; ?></div>
                                        <?php if(!empty($ej['justificacion'])): ?>
                                            <div class="text-success mt-1" style="font-size: 0.7rem;"><i class="fas fa-check me-1"></i>Tiene Justificación</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end" style="white-space: nowrap; vertical-align: middle;">
                                        <button class="btn btn-link text-info p-0 me-3" title="Editar" onclick="abrirEditEj(<?php echo $ej['id']; ?>, <?php echo $ej['modulo']; ?>, '<?php echo $ej['tipo']; ?>', '<?php echo addslashes(htmlspecialchars($ej['tema'])); ?>', '<?php echo addslashes(htmlspecialchars($ej['pregunta'])); ?>', '<?php echo addslashes(htmlspecialchars($ej['metadata'])); ?>', '<?php echo addslashes(htmlspecialchars($ej['respuesta_correcta'])); ?>', '<?php echo addslashes(htmlspecialchars($ej['justificacion'] ?? '')); ?>')"><i class="fas fa-edit fs-5"></i></button>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este caso permanentemente?')"><?php echo csrf_field(); ?><input type="hidden" name="admin_action" value="del_ej_adv"><input type="hidden" name="id" value="<?php echo (int)$ej['id']; ?>"><input type="hidden" name="mod" value="<?php echo (int)$ej['modulo']; ?>"><button type="submit" class="btn btn-link text-danger p-0" title="Borrar"><i class="fas fa-trash-alt fs-5"></i></button></form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditEj" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="background: #0f172a; border: 1px solid var(--accent); border-radius: 20px;">
                <div class="modal-body p-4">
                    <form method="POST" class="row g-3">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="edit_id" id="e_id">
                        <input type="hidden" name="edit_mod" id="e_mod">
                        <h5 class="fw-bold mb-4" style="color: var(--accent);"><i class="fas fa-pen me-2"></i>Modificar Reactivo (Módulo <span id="e_mod_lbl"></span>)</h5>
                        <div class="col-md-6">
                            <label class="small text-secondary mb-1">TIPO</label>
                            <select name="tipo" id="e_tipo" class="form-select bg-dark text-white" required><option value="choice">M. Choice</option><option value="trampa">Pregunta Trampa</option></select>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-secondary mb-1">TEMA / CATEGORÍA</label>
                            <input type="text" name="tema" id="e_tema" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="small text-secondary mb-1">ENUNCIADO / CÓDIGO</label>
                            <textarea name="pregunta" id="e_pregunta" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="small text-secondary mb-1">OPCIONES INCORRECTAS (Por comas)</label>
                            <textarea name="metadata" id="e_metadata" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="small text-secondary mb-1">RESPUESTA CORRECTA</label>
                            <input type="text" name="respuesta" id="e_respuesta" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="small text-success fw-bold mb-1">[NUEVO] JUSTIFICACIÓN ACADÉMICA</label>
                            <textarea name="justificacion" id="e_justificacion" class="form-control border-success" rows="3"></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" name="editar_ejercicio_adv" class="btn btn-glow w-100 rounded-pill">GUARDAR CAMBIOS EN DB</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleForm(val) {
            const campoArchivo = document.getElementById('campoArchivo');
            const campoYoutube = document.getElementById('campoYoutube');
            const campoExt = document.getElementById('campoExt');
            const inputArchivo = document.getElementById('inputArchivo');
            const inputYoutube = document.getElementById('inputYoutube');

            if(val === 'youtube') {
                campoArchivo.classList.add('d-none');
                campoYoutube.classList.remove('d-none');
                campoExt.classList.add('d-none');
                inputYoutube.name = "archivo"; 
                inputArchivo.name = "";
            } else {
                campoArchivo.classList.remove('d-none');
                campoYoutube.classList.add('d-none');
                campoExt.classList.remove('d-none');
                inputArchivo.name = "archivo";
                inputYoutube.name = "";
            }
        }
        
        function filtrar(idIn, idTab) { 
            let input = document.getElementById(idIn).value.toLowerCase(); 
            let rows = document.getElementById(idTab).getElementsByTagName('tr'); 
            for (let row of rows) { 
                let text = row.textContent.toLowerCase(); 
                row.style.display = text.includes(input) ? "" : "none"; 
            } 
        }
        
        function abrirEditEj(id, mod, tipo, tema, preg, meta, resp, justif) {
            document.getElementById('e_id').value = id;
            document.getElementById('e_mod').value = mod;
            document.getElementById('e_mod_lbl').innerText = mod;
            document.getElementById('e_tipo').value = tipo;
            document.getElementById('e_tema').value = tema;
            document.getElementById('e_pregunta').value = preg;
            document.getElementById('e_metadata').value = meta;
            document.getElementById('e_respuesta').value = resp;
            document.getElementById('e_justificacion').value = justif;
            new bootstrap.Modal(document.getElementById('modalEditEj')).show();
        }

        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>