<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/db.php';

require_admin();

$error = '';
$success = '';
$generatedPass = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    rate_limit_or_fail('admin_reset_' . (int)$_SESSION['user_id'], 8, 600);

    $email = normalize_email((string)($_POST['email'] ?? ''));
    $mode = (string)($_POST['mode'] ?? 'random');
    $manualPass = (string)($_POST['nueva_pass'] ?? '');
    $newQuestion = clean_text((string)($_POST['pregunta'] ?? ''), 190);
    $newAnswer = clean_text((string)($_POST['respuesta'] ?? ''), 190);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $error = 'Ingrese un email válido.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT id FROM usuarios WHERE email = ? LIMIT 1');
        if (!$stmt) {
            http_response_code(500);
            exit('Error interno del servidor.');
        }
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if (!is_array($row)) {
            usleep(random_int(300000, 900000));
            $success = 'Si la cuenta existe, el proceso fue ejecutado. Revise los datos antes de informar al usuario.';
            audit_log('admin_reset_requested_unknown', ['email_hash' => hash('sha256', $email)]);
        } else {
            $uid = (int)$row['id'];
            if ($mode === 'manual') {
                $policy = password_policy_error($manualPass);
                if ($policy !== '') {
                    $error = $policy;
                } else {
                    $generatedPass = $manualPass;
                }
            } else {
                $generatedPass = 'CyL-' . bin2hex(random_bytes(4)) . '-' . random_int(1000, 9999) . 'aA';
            }

            if ($error === '') {
                $hash = password_hash($generatedPass, PASSWORD_DEFAULT);

                if ($newQuestion !== '' && $newAnswer !== '') {
                    $answerHash = secret_answer_hash($newAnswer);
                    $upd = mysqli_prepare($conn, 'UPDATE usuarios SET password = ?, pregunta_secreta = ?, respuesta_secreta = ? WHERE id = ? LIMIT 1');
                    if (!$upd) {
                        http_response_code(500);
                        exit('Error interno del servidor.');
                    }
                    mysqli_stmt_bind_param($upd, 'sssi', $hash, $newQuestion, $answerHash, $uid);
                } else {
                    $upd = mysqli_prepare($conn, 'UPDATE usuarios SET password = ? WHERE id = ? LIMIT 1');
                    if (!$upd) {
                        http_response_code(500);
                        exit('Error interno del servidor.');
                    }
                    mysqli_stmt_bind_param($upd, 'si', $hash, $uid);
                }

                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);
                audit_log('admin_reset_success', ['target_uid' => $uid, 'email_hash' => hash('sha256', $email)]);
                $success = 'Contraseña restablecida correctamente.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Reset Seguro Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #020617; color: white; display: flex; align-items: center; justify-content: center; min-height: 100vh; font-family: system-ui, sans-serif; padding: 20px; }
        .recovery-card { background: #0f172a; border: 1px solid #1e293b; padding: 2rem; border-radius: 12px; width: 100%; max-width: 560px; }
        .form-control, .form-select { background: #1e293b; border: 1px solid #334155; color: white; margin-bottom: 1rem; }
        .form-control:focus, .form-select:focus { background: #1e293b; color: white; }
        .text-accent { color: #00d2d3; }
        .small-note { color:#94a3b8; font-size:.82rem; }
    </style>
</head>
<body>
    <div class="recovery-card shadow-lg">
        <h3 class="text-accent mb-2">Reset de cuenta para administradores</h3>
        <p class="small-note mb-4">El token maestro público fue eliminado. Este panel solo funciona con sesión de administrador, CSRF, rate limit y auditoría.</p>

        <?php if ($error !== ''): ?><div class="alert alert-danger py-2 small"><?php echo e($error); ?></div><?php endif; ?>
        <?php if ($success !== ''): ?>
            <div class="alert alert-success py-2 small">
                <?php echo e($success); ?>
                <?php if ($generatedPass !== ''): ?>
                    <hr>
                    <strong>Clave temporal:</strong>
                    <code class="d-block mt-2 user-select-all"><?php echo e($generatedPass); ?></code>
                    <span class="small">Entréguela por un canal seguro y pida al usuario cambiarla al iniciar sesión.</span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off" novalidate>
            <?php echo csrf_field(); ?>
            <label class="small text-info">EMAIL DEL USUARIO</label>
            <input type="email" name="email" class="form-control" maxlength="190" required>

            <label class="small text-info">MODO DE RESET</label>
            <select name="mode" class="form-select">
                <option value="random">Generar clave temporal segura</option>
                <option value="manual">Usar clave escrita manualmente</option>
            </select>

            <label class="small">NUEVA CONTRASEÑA MANUAL, OPCIONAL</label>
            <input type="password" name="nueva_pass" class="form-control" minlength="10" maxlength="255" placeholder="Solo si eligió modo manual">

            <hr class="border-secondary my-4">
            <p class="small-note">Opcional: también puede reemplazar la pregunta/respuesta de recuperación. Si deja uno de los dos campos vacío, no se cambia.</p>

            <label class="small">NUEVA PREGUNTA DE SEGURIDAD</label>
            <input type="text" name="pregunta" class="form-control" maxlength="190" placeholder="Opcional">

            <label class="small">NUEVA RESPUESTA</label>
            <input type="text" name="respuesta" class="form-control" maxlength="190" placeholder="Opcional">

            <button type="submit" class="btn btn-info w-100 fw-bold mt-2">EJECUTAR RESET SEGURO</button>
            <a href="index.php" class="btn btn-outline-light w-100 mt-2">Volver</a>
        </form>
    </div>
</body>
</html>
