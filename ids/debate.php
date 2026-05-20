<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();

$uid_session = (int)$_SESSION['user_id'];
$es_admin = (($_SESSION['rol'] ?? '') === 'admin');
$tema_id = (int)($_GET['id'] ?? 0);

if ($tema_id <= 0) {
    header('Location: foro.php');
    exit;
}

if (isset($_GET['del_resp'])) {
    http_response_code(405);
    exit('Acción bloqueada: borrar respuestas requiere POST con CSRF.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    rate_limit_or_fail('debate_' . basename(__DIR__) . '_' . $uid_session, 30, 300);

    if (isset($_POST['del_resp_id'])) {
        $rid = (int)($_POST['del_resp_id'] ?? 0);
        if ($rid > 0) {
            if ($es_admin) {
                $stmt = mysqli_prepare($conn, 'DELETE FROM foro_respuestas_ids WHERE id = ? AND tema_id = ?');
                mysqli_stmt_bind_param($stmt, 'ii', $rid, $tema_id);
            } else {
                $stmt = mysqli_prepare($conn, 'DELETE FROM foro_respuestas_ids WHERE id = ? AND tema_id = ? AND usuario_id = ?');
                mysqli_stmt_bind_param($stmt, 'iii', $rid, $tema_id, $uid_session);
            }
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            audit_log('debate_delete_response', ['materia' => basename(__DIR__), 'tema' => $tema_id, 'respuesta' => $rid]);
        }
        header('Location: debate.php?id=' . $tema_id);
        exit;
    }

    if (isset($_POST['edit_resp_id'])) {
        $rid = (int)($_POST['edit_resp_id'] ?? 0);
        $texto = clean_text((string)($_POST['respuesta_texto'] ?? ''), 2500);
        if ($rid > 0 && $texto !== '') {
            if ($es_admin) {
                $stmt = mysqli_prepare($conn, 'UPDATE foro_respuestas_ids SET respuesta = ? WHERE id = ? AND tema_id = ?');
                mysqli_stmt_bind_param($stmt, 'sii', $texto, $rid, $tema_id);
            } else {
                $stmt = mysqli_prepare($conn, 'UPDATE foro_respuestas_ids SET respuesta = ? WHERE id = ? AND tema_id = ? AND usuario_id = ?');
                mysqli_stmt_bind_param($stmt, 'siii', $texto, $rid, $tema_id, $uid_session);
            }
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            audit_log('debate_edit_response', ['materia' => basename(__DIR__), 'tema' => $tema_id, 'respuesta' => $rid]);
        }
        header('Location: debate.php?id=' . $tema_id);
        exit;
    }

    if (isset($_POST['nueva_respuesta'])) {
        $texto = clean_text((string)($_POST['nueva_respuesta'] ?? ''), 2500);
        if ($texto !== '') {
            $stmt = mysqli_prepare($conn, 'INSERT INTO foro_respuestas_ids (tema_id, usuario_id, respuesta) VALUES (?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'iis', $tema_id, $uid_session, $texto);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            audit_log('debate_new_response', ['materia' => basename(__DIR__), 'tema' => $tema_id]);
        }
        header('Location: debate.php?id=' . $tema_id);
        exit;
    }
}

$stmt_tema = mysqli_prepare($conn, 'SELECT t.*, u.nombre FROM foro_temas_ids t JOIN usuarios u ON t.usuario_id = u.id WHERE t.id = ?');
mysqli_stmt_bind_param($stmt_tema, 'i', $tema_id);
mysqli_stmt_execute($stmt_tema);
$res_tema = mysqli_stmt_get_result($stmt_tema);
$tema = mysqli_fetch_assoc($res_tema);
mysqli_stmt_close($stmt_tema);

if (!$tema) {
    header('Location: foro.php');
    exit;
}

$stmt_resp = mysqli_prepare($conn, 'SELECT r.*, u.nombre FROM foro_respuestas_ids r JOIN usuarios u ON r.usuario_id = u.id WHERE r.tema_id = ? ORDER BY r.fecha ASC');
mysqli_stmt_bind_param($stmt_resp, 'i', $tema_id);
mysqli_stmt_execute($stmt_resp);
$respuestas = mysqli_stmt_get_result($stmt_resp);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="site.webmanifest">
    <meta name="theme-color" content="#020617">
    <meta charset="UTF-8">
    <title>CyberLab // Debate IDS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #020617; --glass: rgba(15, 23, 42, 0.6); --border: rgba(255,255,255,0.05); --accent: #a855f7; }
        body { background: var(--bg); color: #f8fafc; font-family: sans-serif; min-height: 100vh; }
        .box-glass { background: var(--glass); border: 1px solid var(--border); border-radius: 20px; padding: 25px; margin-bottom: 15px; }
        .input-terminal { background: rgba(0,0,0,.3); border: 1px solid var(--border); color: white; border-radius: 12px; padding: 12px; }
        .input-terminal:focus { border-color: var(--accent); outline: none; }
        .text-accent { color: var(--accent); }
    </style>
</head>
<body class="p-4">
    <div class="container" style="max-width: 900px;">
        <a href="foro.php" class="btn btn-outline-light rounded-pill mb-4"><i class="fas fa-arrow-left"></i> Volver al Foro</a>

        <div class="box-glass" style="border-color: color-mix(in srgb, var(--accent), transparent 65%);">
            <h3 class="fw-bold text-accent"><?php echo e($tema['titulo'] ?? ''); ?></h3>
            <p><?php echo nl2br(e($tema['contenido'] ?? '')); ?></p>
            <span class="small text-secondary">Publicado por <?php echo e($tema['nombre'] ?? ''); ?></span>
        </div>

        <h6 class="text-secondary fw-bold text-uppercase mb-3">Intervenciones</h6>
        <?php while ($r = mysqli_fetch_assoc($respuestas)): ?>
            <div class="box-glass">
                <div class="d-flex justify-content-between gap-3">
                    <span class="small fw-bold text-accent"><i class="fas fa-terminal me-1"></i><?php echo e($r['nombre'] ?? ''); ?></span>
                    <?php if ((int)$r['usuario_id'] === $uid_session || $es_admin): ?>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-link text-info p-0 js-edit-response"
                                data-id="<?php echo (int)$r['id']; ?>"
                                data-text="<?php echo e($r['respuesta'] ?? ''); ?>"><i class="fas fa-edit"></i></button>
                            <form method="POST" class="d-inline" onsubmit="return confirm('¿Borrar respuesta?')">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="del_resp_id" value="<?php echo (int)$r['id']; ?>">
                                <button type="submit" class="btn btn-link text-danger p-0"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
                <p class="mb-0 mt-2"><?php echo nl2br(e($r['respuesta'] ?? '')); ?></p>
            </div>
        <?php endwhile; ?>

        <form method="POST" class="mt-4">
            <?php echo csrf_field(); ?>
            <textarea name="nueva_respuesta" class="form-control input-terminal mb-3" rows="3" maxlength="2500" placeholder="Escribí tu respuesta técnica..." required></textarea>
            <button type="submit" class="btn btn-light fw-bold rounded-pill px-5">ENVIAR</button>
        </form>
    </div>

    <div class="modal fade" id="modalEditResp" tabindex="-1">
        <div class="modal-dialog"><div class="modal-content bg-dark text-white p-4" style="border-radius:24px; border:1px solid var(--accent);">
            <form method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="edit_resp_id" id="edit_rid">
                <h5 class="fw-bold mb-3 text-accent">Editar respuesta</h5>
                <textarea name="respuesta_texto" id="edit_rtexto" class="form-control input-terminal mb-3" rows="5" maxlength="2500" required></textarea>
                <button type="submit" class="btn btn-light w-100 fw-bold rounded-pill">ACTUALIZAR</button>
            </form>
        </div></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.js-edit-response').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('edit_rid').value = btn.dataset.id || '';
                document.getElementById('edit_rtexto').value = btn.dataset.text || '';
                new bootstrap.Modal(document.getElementById('modalEditResp')).show();
            });
        });
    </script>
</body>
</html>
