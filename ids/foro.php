<?php
declare(strict_types=1);

// 1. Iniciar sesión primero
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

include '../db.php'; 

// 2. Autenticación
if (!isset($_SESSION['user_id'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

// 3. Generar Token CSRF si no existe
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$uid_session = (int)$_SESSION['user_id'];
$es_admin = (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin');

// --- LÓGICA DE ACCIONES AISLADA (IDS) BLINDADA ---

function validar_csrf() {
    $csrf_post = $_POST['csrf_token'] ?? '';
    if (empty($csrf_post) || !hash_equals($_SESSION['csrf_token'], $csrf_post)) {
        die("Acceso denegado: Token CSRF inválido.");
    }
}

// Borrar Tema: solo POST + CSRF para cortar CSRF.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['del_tema_id'])) {
    validar_csrf();
    $tid = (int)$_POST['del_tema_id'];
    if ($es_admin) {
        $stmt = mysqli_prepare($conn, "DELETE FROM foro_temas_ids WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $tid);
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM foro_temas_ids WHERE id = ? AND usuario_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $tid, $uid_session);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: foro.php");
    exit();
}

// 2. Editar Tema IDS (Protección SQLi y CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_tema_id'])) {
    validar_csrf();
    
    $tid = (int)$_POST['edit_tema_id'];
    $titulo = trim($_POST['titulo']);
    $content = trim($_POST['contenido']);
    
    if ($es_admin) {
        $stmt = mysqli_prepare($conn, "UPDATE foro_temas_ids SET titulo=?, contenido=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $titulo, $content, $tid);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE foro_temas_ids SET titulo=?, contenido=? WHERE id=? AND usuario_id=?");
        mysqli_stmt_bind_param($stmt, "ssii", $titulo, $content, $tid, $uid_session);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: foro.php"); 
    exit();
}

// 3. Publicar Nuevo Tema IDS (Protección SQLi y CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nuevo_titulo'])) {
    validar_csrf();
    
    $titulo = trim($_POST['nuevo_titulo']);
    $content = trim($_POST['nuevo_contenido']);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO foro_temas_ids (usuario_id, titulo, contenido) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iss", $uid_session, $titulo, $content);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: foro.php"); 
    exit();
}

// Consulta segura de temas
$query = "SELECT t.*, u.nombre FROM foro_temas_ids t JOIN usuarios u ON t.usuario_id = u.id ORDER BY t.fecha DESC";
$res_temas = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="site.webmanifest">
    <meta name="theme-color" content="#020617">    
    <meta charset="UTF-8">
    
    <meta name="csrf-token" content="<?php echo $_SESSION['csrf_token']; ?>">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab IDS // Red de Debate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #020617; --glass: rgba(15, 23, 42, 0.6); --border: rgba(255, 255, 255, 0.05); --accent: #a855f7; }
        body { background: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%); }
        .navbar-main { padding: 1rem 2.5rem; border-bottom: 1px solid var(--border); background: rgba(2, 6, 23, 0.7); backdrop-filter: blur(15px); }
        .tema-card { background: var(--glass); border: 1px solid var(--border); border-radius: 20px; padding: 25px; margin-bottom: 20px; position: relative; transition: 0.3s; }
        .tema-card:hover { border-color: rgba(168, 85, 247, 0.3); transform: translateY(-3px); }
        .input-terminal { background: rgba(0, 0, 0, 0.3); border: 1px solid var(--border); color: white; border-radius: 12px; padding: 12px; font-family: 'Fira Code', monospace; }
        .input-terminal:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 10px rgba(168, 85, 247, 0.2); }
        .text-accent { color: var(--accent) !important; }
        .btn-accent { background-color: var(--accent); color: white; border: none; }
        .btn-accent:hover { background-color: #9333ea; color: white; }
    </style>
</head>
<body>

    <nav class="navbar navbar-main mb-4">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <a href="index.php" class="text-white fw-bold text-decoration-none me-4"><i class="fas fa-arrow-left me-2 text-accent"></i> Volver</a>
            </div>
            <button class="btn btn-accent rounded-pill fw-bold px-4" data-bs-toggle="modal" data-bs-target="#modalNuevoTema"><i class="fas fa-satellite-dish me-2"></i>Nueva Transmisión</button>
        </div>
    </nav>

    <div class="container max-w-4xl pb-5" style="max-width: 900px; margin: 0 auto;">
        <?php if($res_temas && mysqli_num_rows($res_temas) > 0): ?>
            <?php while($t = mysqli_fetch_assoc($res_temas)): ?>
                <div class="tema-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="small fw-bold text-uppercase text-accent mb-2 d-inline-block"><i class="fas fa-user-astronaut me-2"></i> <?php echo htmlspecialchars($t['nombre']); ?></span>
                        <div class="actions">
                            <?php if($t['usuario_id'] == $uid_session || $es_admin): ?>
                                <button class="btn btn-outline-light btn-sm border-0 me-1" onclick="abrirEditor(<?php echo (int)$t['id']; ?>, <?php echo json_encode((string)$t['titulo'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>, <?php echo json_encode((string)$t['contenido'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>)"><i class="fas fa-pen"></i></button>
                                <form method="POST" class="d-inline" onsubmit="return confirm('¿Borrar este debate?')"><input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"><input type="hidden" name="del_tema_id" value="<?php echo (int)$t['id']; ?>"><button type="submit" class="btn btn-outline-danger btn-sm border-0"><i class="fas fa-trash"></i></button></form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <h4 class="fw-bold text-white"><?php echo htmlspecialchars($t['titulo']); ?></h4>
                    <p class="text-white-50 small mt-3"><?php echo nl2br(htmlspecialchars($t['contenido'])); ?></p>
                    <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                        <a href="debate.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-light rounded-pill px-4 fw-bold"><i class="fas fa-comments me-2 text-accent"></i>INGRESAR AL HILO</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="modalNuevoTema" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white p-4" style="border-radius:24px; border:1px solid var(--accent);">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <h5 class="fw-bold mb-3 text-accent">Nueva Consulta IDS</h5>
                    <input type="text" name="nuevo_titulo" class="form-control input-terminal mb-3" placeholder="Asunto..." required>
                    <textarea name="nuevo_contenido" class="form-control input-terminal mb-3" rows="5" placeholder="Descripción..." required></textarea>
                    <button type="submit" class="btn btn-accent w-100 fw-bold rounded-pill">PUBLICAR</button>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white p-4" style="border-radius:24px; border:1px solid rgba(255,255,255,0.2);">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="edit_tema_id" id="edit_id">
                    <h5 class="fw-bold mb-4 text-white"><i class="fas fa-pen me-2"></i>Editar Registro</h5>
                    <input type="text" name="titulo" id="edit_titulo" class="form-control input-terminal mb-3" required>
                    <textarea name="contenido" id="edit_contenido" class="form-control input-terminal mb-4" rows="5" required></textarea>
                    <button type="submit" class="btn btn-light w-100 fw-bold rounded-pill py-3 text-dark">SOBRESCRIBIR DATOS</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function abrirEditor(id, titulo, contenido) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_titulo').value = titulo;
            document.getElementById('edit_contenido').value = contenido;
            new bootstrap.Modal(document.getElementById('modalEdit')).show();
        }
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode)) || (e.ctrlKey && e.keyCode == 85)) return false; };
    </script>
</body>
</html>