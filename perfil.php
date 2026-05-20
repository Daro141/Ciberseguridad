<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/db.php';

require_login();

$uid = (int)$_SESSION['user_id'];
$mensaje = '';
$nombre_seguro = e($_SESSION['nombre'] ?? 'Usuario');

$preguntasPermitidas = [
    '¿Cuál es el nombre de tu primera mascota?',
    '¿En qué ciudad nació tu madre?',
    '¿Cuál era el modelo de tu primer celular?',
    '¿Cómo se llamaba tu primera escuela?',
];

if (isset($_GET['atencion']) && $_GET['atencion'] === 'configurar_seguridad') {
    $mensaje = "<div class='alert' style='background: #fbbf24; color: #000; border: 2px solid #000; font-weight: 900; border-radius: 12px;'><i class='fas fa-exclamation-triangle me-2'></i>PROTOCOLO OBLIGATORIO: Debe establecer su pregunta de recuperación para poder acceder a las materias.</div>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    rate_limit_or_fail('perfil_' . $uid, 10, 600);

    if (isset($_POST['cambiar_pass'])) {
        $actual = (string)($_POST['pass_actual'] ?? '');
        $nueva = (string)($_POST['pass_nueva'] ?? '');
        $nueva2 = (string)($_POST['pass_nueva_confirmar'] ?? '');
        $policyError = password_policy_error($nueva);

        if (!hash_equals($nueva, $nueva2)) {
            $mensaje = "<div class='alert alert-danger border-0 bg-danger bg-opacity-10 text-danger'><i class='fas fa-times-circle me-2'></i>Las contraseñas nuevas no coinciden.</div>";
        } elseif ($policyError !== '') {
            $mensaje = "<div class='alert alert-danger border-0 bg-danger bg-opacity-10 text-danger'><i class='fas fa-times-circle me-2'></i>" . e($policyError) . "</div>";
        } else {
            $stmt = mysqli_prepare($conn, 'SELECT password FROM usuarios WHERE id = ? LIMIT 1');
            if (!$stmt) {
                http_response_code(500);
                exit('Error interno del servidor.');
            }
            mysqli_stmt_bind_param($stmt, 'i', $uid);
            mysqli_stmt_execute($stmt);
            $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            mysqli_stmt_close($stmt);

            if (is_array($user) && password_verify($actual, (string)$user['password'])) {
                $hash = password_hash($nueva, PASSWORD_DEFAULT);
                $upd = mysqli_prepare($conn, 'UPDATE usuarios SET password = ? WHERE id = ? LIMIT 1');
                if (!$upd) {
                    http_response_code(500);
                    exit('Error interno del servidor.');
                }
                mysqli_stmt_bind_param($upd, 'si', $hash, $uid);
                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);
                session_regenerate_id(true);
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                audit_log('perfil_password_changed', ['uid' => $uid]);
                $mensaje = "<div class='alert alert-success border-0 bg-success bg-opacity-10 text-success'><i class='fas fa-check-circle me-2'></i>Credenciales actualizadas correctamente.</div>";
            } else {
                usleep(random_int(300000, 900000));
                audit_log('perfil_password_failed', ['uid' => $uid]);
                $mensaje = "<div class='alert alert-danger border-0 bg-danger bg-opacity-10 text-danger'><i class='fas fa-times-circle me-2'></i>La contraseña actual no es válida.</div>";
            }
        }
    }

    if (isset($_POST['config_pregunta'])) {
        $preg = clean_text((string)($_POST['pregunta'] ?? ''), 190);
        $resp = clean_text((string)($_POST['respuesta'] ?? ''), 190);

        if (!in_array($preg, $preguntasPermitidas, true)) {
            $mensaje = "<div class='alert alert-danger border-0 bg-danger bg-opacity-10 text-danger'><i class='fas fa-times-circle me-2'></i>Pregunta de seguridad inválida.</div>";
        } elseif (strlen($resp) < 3) {
            $mensaje = "<div class='alert alert-danger border-0 bg-danger bg-opacity-10 text-danger'><i class='fas fa-times-circle me-2'></i>La respuesta secreta debe tener al menos 3 caracteres.</div>";
        } else {
            $respHash = secret_answer_hash($resp);
            $stmt = mysqli_prepare($conn, 'UPDATE usuarios SET pregunta_secreta = ?, respuesta_secreta = ? WHERE id = ? LIMIT 1');
            if (!$stmt) {
                http_response_code(500);
                exit('Error interno del servidor.');
            }
            mysqli_stmt_bind_param($stmt, 'ssi', $preg, $respHash, $uid);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            audit_log('perfil_secret_changed', ['uid' => $uid]);
            $mensaje = "<div class='alert alert-info border-0 bg-info bg-opacity-10 text-info'><i class='fas fa-shield-alt me-2'></i>Parámetros de seguridad establecidos. Ya puede regresar al Portal.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Centro de Seguridad</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="site.webmanifest">
    <meta name="theme-color" content="#020617">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&family=Fira+Code&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #020617; --glass: rgba(15, 23, 42, 0.6); --border: rgba(255, 255, 255, 0.05); --cyan: #38bdf8; --gold: #fbbf24;}
        body { background: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%); min-height: 100vh; }
        .box-glass { background: var(--glass); border: 1px solid var(--border); border-radius: 20px; padding: 25px; backdrop-filter: blur(12px); margin-bottom: 25px; }
        .input-terminal { background: rgba(0, 0, 0, 0.3); border: 1px solid var(--border); color: white; border-radius: 12px; padding: 12px; font-family: 'Fira Code', monospace; font-size: 0.9rem;}
        .input-terminal:focus { border-color: var(--cyan); box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.1); outline: none; }
        .form-label-custom { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; font-weight: 700; margin-bottom: 8px; display: block;}
        .hint { color: #94a3b8; font-size: .75rem; }
    </style>
</head>
<body class="p-4">
    <div class="container" style="max-width: 650px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i>Regresar al Portal</a>
            <div class="text-end">
                <h6 class="fw-bold mb-0 text-info text-uppercase small" style="letter-spacing:2px;">Configuración de Nodo</h6>
                <span class="text-secondary small"><?php echo $nombre_seguro; ?></span>
            </div>
        </div>

        <div class="mb-4"><?php echo $mensaje; ?></div>

        <div class="box-glass">
            <h6 class="text-white fw-bold mb-3 d-flex align-items-center"><i class="fas fa-key me-2 text-info"></i> Seguridad de Acceso</h6>
            <form method="POST" autocomplete="off" novalidate>
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label-custom">Clave Actual</label>
                    <input type="password" name="pass_actual" class="form-control input-terminal" placeholder="••••••••" maxlength="255" required>
                </div>
                <div class="mb-3">
                    <label class="form-label-custom">Nueva Clave de Encriptación</label>
                    <input type="password" name="pass_nueva" class="form-control input-terminal" placeholder="Mínimo 10 caracteres" minlength="10" maxlength="255" required>
                    <div class="hint mt-2">Debe incluir mayúscula, minúscula y número.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label-custom">Confirmar Nueva Clave</label>
                    <input type="password" name="pass_nueva_confirmar" class="form-control input-terminal" placeholder="Repita la nueva clave" minlength="10" maxlength="255" required>
                </div>
                <button type="submit" name="cambiar_pass" class="btn btn-info w-100 rounded-pill fw-bold py-2 shadow-sm">ACTUALIZAR CREDENCIALES</button>
            </form>
        </div>

        <div class="box-glass" style="border-color: rgba(251, 191, 36, 0.4);">
            <h6 class="text-white fw-bold mb-3 d-flex align-items-center"><i class="fas fa-user-shield me-2" style="color: var(--gold);"></i> Validación de Identidad</h6>
            <form method="POST" autocomplete="off" novalidate>
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label-custom" style="color: var(--gold);">Pregunta Secreta</label>
                    <select name="pregunta" class="form-control input-terminal" required style="border-color: rgba(251, 191, 36, 0.2);">
                        <option value="">Selecciona un desafío de seguridad...</option>
                        <?php foreach ($preguntasPermitidas as $p): ?>
                            <option value="<?php echo esc_attr($p); ?>"><?php echo e($p); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label-custom" style="color: var(--gold);">Respuesta Secreta</label>
                    <input type="text" name="respuesta" class="form-control input-terminal" placeholder="Ej: Mi perro Bobby" maxlength="190" required style="border-color: rgba(251, 191, 36, 0.2);">
                    <div class="mt-2 text-secondary" style="font-size: 0.65rem;"><i class="fas fa-info-circle me-1"></i> Se guarda con hash. No se almacena en texto plano.</div>
                </div>
                <button type="submit" name="config_pregunta" class="btn btn-warning w-100 rounded-pill fw-bold py-2 text-dark shadow-sm">GUARDAR CONFIGURACIÓN DE SEGURIDAD</button>
            </form>
        </div>

        <footer class="text-center mt-4"><p class="text-secondary" style="font-size: 0.7rem;"><i class="fas fa-lock me-1"></i> Sesión protegida bajo normativas de seguridad aplicada</p></footer>
    </div>
</body>
</html>
