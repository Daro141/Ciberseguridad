<?php
declare(strict_types=1);
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
error_reporting(E_ALL);

// 1. Iniciar sesión siempre primero
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../db.php'; 

// 2. Verificar autenticación
if (!isset($_SESSION['user_id'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

// 3. Generar token CSRF si no existe en la sesión actual
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$uid_session = (int)$_SESSION['user_id'];
$es_admin = (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin');

// --- LÓGICA DE ACCIONES BLINDADA ---

// Función para validar el token en las peticiones POST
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
        $stmt = mysqli_prepare($conn, "DELETE FROM foro_cds_temas WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $tid);
    } else {
        $stmt = mysqli_prepare($conn, "DELETE FROM foro_cds_temas WHERE id = ? AND usuario_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $tid, $uid_session);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: foro.php");
    exit();
}

// 2. Editar Tema (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_tema_id'])) {
    validar_csrf(); // Verificamos que venga del formulario original
    
    $tid = (int)$_POST['edit_tema_id'];
    $titulo = trim($_POST['titulo']);
    $content = trim($_POST['contenido']);
    
    if ($es_admin) {
        $stmt = mysqli_prepare($conn, "UPDATE foro_cds_temas SET titulo=?, contenido=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $titulo, $content, $tid);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE foro_cds_temas SET titulo=?, contenido=? WHERE id=? AND usuario_id=?");
        mysqli_stmt_bind_param($stmt, "ssii", $titulo, $content, $tid, $uid_session);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    header("Location: foro.php"); 
    exit();
}

// 3. Publicar Nuevo Tema (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nuevo_titulo'])) {
    validar_csrf(); // Verificamos que venga del formulario original
    
    $titulo = trim($_POST['nuevo_titulo']);
    $content = trim($_POST['nuevo_contenido']);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO foro_cds_temas (usuario_id, titulo, contenido) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iss", $uid_session, $titulo, $content);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    header("Location: foro.php"); 
    exit();
}

// 4. Obtener Temas
$query = "SELECT t.*, u.nombre FROM foro_cds_temas t JOIN usuarios u ON t.usuario_id = u.id ORDER BY t.fecha DESC";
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
    <title>CyberLab // Foro CDS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root { 
            --bg: #020617; 
            --glass: rgba(15, 23, 42, 0.6); 
            --border: rgba(255, 255, 255, 0.05); 
            --accent: #facc15; 
        }
        body { background: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%); }
        .navbar-main { padding: 1rem 2.5rem; border-bottom: 1px solid var(--border); background: rgba(2, 6, 23, 0.7); backdrop-filter: blur(15px); }
        .tema-card { background: var(--glass); border: 1px solid var(--border); border-radius: 20px; padding: 25px; margin-bottom: 20px; position: relative; }
        .btn-action { font-size: 0.8rem; padding: 5px 12px; border-radius: 8px; transition: 0.3s; }
        .input-terminal { background: rgba(0, 0, 0, 0.3); border: 1px solid var(--border); color: white; border-radius: 12px; padding: 12px; font-family: 'Fira Code', monospace; }
        .input-terminal:focus { border-color: var(--accent); outline: none; }
    </style>
</head>
<body>

    <nav class="navbar navbar-main mb-4">
        <div class="container-fluid">
            <a href="index.php" class="text-white fw-bold text-decoration-none"><i class="fas fa-arrow-left me-2 text-warning"></i> Dashboard</a>
            <button class="btn btn-warning text-dark rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#modalNuevoTema">+ Nuevo Debate</button>
        </div>
    </nav>

    <div class="container max-w-4xl pb-5" style="max-width: 900px;">
        <?php while($t = mysqli_fetch_assoc($res_temas)): ?>
            <div class="tema-card border-start border-warning border-4">
                <div class="d-flex justify-content-between">
                    <span class="small text-warning fw-bold text-uppercase"><i class="fas fa-code me-1"></i> <?php echo htmlspecialchars($t['nombre']); ?></span>
                    <div class="actions">
                        <?php if($t['usuario_id'] == $uid_session || $es_admin): ?>
                            <button class="btn btn-outline-warning btn-sm border-0 me-1" onclick="abrirEditor(<?php echo (int)$t['id']; ?>, <?php echo json_encode((string)$t['titulo'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>, <?php echo json_encode((string)$t['contenido'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>)"><i class="fas fa-edit"></i></button>
                            <form method="POST" class="d-inline" onsubmit="return confirm('¿Borrar debate?')"><input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"><input type="hidden" name="del_tema_id" value="<?php echo (int)$t['id']; ?>"><button type="submit" class="btn btn-outline-danger btn-sm border-0"><i class="fas fa-trash"></i></button></form>
                        <?php endif; ?>
                    </div>
                </div>
                <h4 class="fw-bold mt-2"><?php echo htmlspecialchars($t['titulo']); ?></h4>
                <p class="text-white-50 small"><?php echo nl2br(htmlspecialchars($t['contenido'])); ?></p>
                <a href="debate.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-4 mt-2">Participar</a>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="modal fade" id="modalNuevoTema" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content bg-dark text-white p-4" style="border-radius:24px; border:1px solid var(--accent);">
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <h5 class="fw-bold mb-3 text-warning">Nueva Transmisión CDS</h5>
                <input type="text" name="nuevo_titulo" class="form-control input-terminal mb-3" placeholder="Asunto o tema de debate..." required>
                <textarea name="nuevo_contenido" class="form-control input-terminal mb-3" rows="5" placeholder="Desarrolla tu consulta o aporte técnico..." required></textarea>
                <button type="submit" class="btn btn-warning text-dark w-100 fw-bold rounded-pill">PUBLICAR</button>
            </form>
        </div></div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content bg-dark text-white p-4" style="border-radius:24px; border:1px solid var(--accent);">
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <input type="hidden" name="edit_tema_id" id="edit_id">
                
                <h5 class="fw-bold mb-3 text-warning">Editar Reporte</h5>
                <input type="text" name="titulo" id="edit_titulo" class="form-control input-terminal mb-3" required>
                <textarea name="contenido" id="edit_contenido" class="form-control input-terminal mb-3" rows="5" required></textarea>
                <button type="submit" class="btn btn-warning text-dark w-100 fw-bold rounded-pill">GUARDAR CAMBIOS</button>
            </form>
        </div></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function abrirEditor(id, titulo, contenido) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_titulo').value = titulo;
            document.getElementById('edit_contenido').value = contenido;
            new bootstrap.Modal(document.getElementById('modalEdit')).show();
        }
    </script>
    <script>
    document.addEventListener('contextmenu', function(e) { e.preventDefault(); }, false);
    document.onkeydown = function(e) {
        if (event.keyCode == 123) return false;
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) return false;
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) return false;
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) return false;
        if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) return false;
    };
    </script>
</body>
</html>