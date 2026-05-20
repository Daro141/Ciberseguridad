<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/db.php';

$mensaje = '';
$tipo = 'danger';

$preguntasPermitidas = [
    '¿Cuál es el nombre de tu primera mascota?',
    '¿En qué ciudad nació tu madre?',
    '¿Cuál era tu primer celular?',
    '¿Cómo se llamaba tu primera escuela?',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    rate_limit_or_fail('registro', 5, 900);

    $nombre = clean_text((string)($_POST['nombre'] ?? ''), 120);
    $email = normalize_email((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $pregunta = clean_text((string)($_POST['pregunta'] ?? ''), 190);
    $respuesta = clean_text((string)($_POST['respuesta'] ?? ''), 190);

    $policyError = password_policy_error($password);

    if ($nombre === '' || strlen($nombre) < 3) {
        $mensaje = 'Ingrese un nombre válido.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $mensaje = 'Ingrese un correo válido.';
    } elseif ($policyError !== '') {
        $mensaje = $policyError;
    } elseif (!in_array($pregunta, $preguntasPermitidas, true)) {
        $mensaje = 'Seleccione una pregunta de recuperación válida.';
    } elseif (strlen($respuesta) < 3) {
        $mensaje = 'La respuesta secreta debe tener al menos 3 caracteres.';
    } else {
        $passHash = password_hash($password, PASSWORD_DEFAULT);
        $respuestaHash = secret_answer_hash($respuesta);

        $stmt = mysqli_prepare($conn, "INSERT INTO usuarios (nombre, email, password, pregunta_secreta, respuesta_secreta, rol) VALUES (?, ?, ?, ?, ?, 'alumno')");
        if (!$stmt) {
            http_response_code(500);
            exit('Error interno del servidor.');
        }

        mysqli_stmt_bind_param($stmt, 'sssss', $nombre, $email, $passHash, $pregunta, $respuestaHash);

        if (mysqli_stmt_execute($stmt)) {
            audit_log('registro_success', ['email_hash' => hash('sha256', $email)]);
            header('Location: login.php?reg=success');
            exit;
        }

        audit_log('registro_failed', ['email_hash' => hash('sha256', $email)]);
        $mensaje = 'Falló el registro. Revise los datos e inténtelo nuevamente.';
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CyberLab | Registro</title>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
body{ margin:0; background:#0f172a; color:#fff; font-family:'Inter',sans-serif; min-height:100vh; display:flex; justify-content:center; align-items:center; padding:20px; }
.auth-container{ width:100%; max-width:520px; padding:15px; }
.auth-card{ background:#1e293b; border:1px solid #334155; border-radius:14px; padding:35px; box-shadow:0 20px 50px rgba(0,0,0,.45); }
.form-control, select{ background:#0f172a !important; border:1px solid #475569 !important; color:#fff !important; }
.form-control:focus, select:focus{ box-shadow:none !important; border-color:#38bdf8 !important; }
.form-label{ font-size:.8rem; margin-bottom:6px; }
.btn-auth{ width:100%; background:#0284c7; color:#fff; font-weight:700; border:none; padding:12px; border-radius:8px; }
.btn-auth:hover{ background:#0369a1; }
.security-box{ border:1px solid #f59e0b; border-radius:10px; padding:15px; background:rgba(245,158,11,.05); }
.small-link{ font-size:.9rem; }
.hint{ color:#94a3b8; font-size:.75rem; }
</style>
</head>
<body>
<div class="auth-container">
<div class="auth-card">
<div class="text-center mb-4">
<h4 class="fw-bold"><i class="fas fa-user-plus text-info me-2"></i>Crear Cuenta</h4>
<p class="text-secondary small mb-0">Registro de usuario CyberLab</p>
</div>

<?php if ($mensaje !== ''): ?>
<div class="alert alert-<?php echo e($tipo); ?> text-center"><?php echo e($mensaje); ?></div>
<?php endif; ?>

<form method="POST" autocomplete="off" novalidate>
<?php echo csrf_field(); ?>

<div class="mb-3">
<label class="form-label">Nombre completo</label>
<input type="text" name="nombre" class="form-control" maxlength="120" required>
</div>

<div class="mb-3">
<label class="form-label">Correo electrónico</label>
<input type="email" name="email" class="form-control" maxlength="190" required>
</div>

<div class="mb-3">
<label class="form-label">Contraseña</label>
<input type="password" name="password" class="form-control" minlength="10" maxlength="255" required>
<div class="hint mt-1">Mínimo 10 caracteres, con mayúscula, minúscula y número.</div>
</div>

<div class="security-box mb-4">
<div class="mb-3">
<label class="form-label">Pregunta de recuperación</label>
<select name="pregunta" class="form-control" required>
<option value="">Seleccione una opción</option>
<?php foreach ($preguntasPermitidas as $p): ?>
<option value="<?php echo esc_attr($p); ?>"><?php echo e($p); ?></option>
<?php endforeach; ?>
</select>
</div>
<div>
<label class="form-label">Respuesta secreta</label>
<input type="text" name="respuesta" class="form-control" maxlength="190" required>
<div class="hint mt-1">Se guarda cifrada con hash; no se almacena en texto plano.</div>
</div>
</div>

<button type="submit" class="btn btn-auth">REGISTRARME</button>
</form>

<div class="text-center mt-3">
<a href="login.php" class="text-info text-decoration-none small-link"><i class="fas fa-arrow-left me-1"></i>Volver al login</a>
</div>
</div>
</div>
</body>
</html>
