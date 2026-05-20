<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/db.php';

if (!empty($_SESSION['user_id'])) {
    safe_redirect('index.php');
}

$error = '';
$notice = '';

if (isset($_GET['reg']) && $_GET['reg'] === 'success') {
    $notice = 'Cuenta creada correctamente. Ya puede iniciar sesión.';
}
if (isset($_GET['recuperado']) && $_GET['recuperado'] === '1') {
    $notice = 'Contraseña actualizada correctamente. Inicie sesión con la nueva clave.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    rate_limit_or_fail('login_global', 12, 600);

    $email = normalize_email((string)($_POST['email'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || $pass === '') {
        usleep(random_int(300000, 900000));
        $error = 'Credenciales incorrectas.';
    } else {
        rate_limit_or_fail('login_' . hash('sha256', $email), 6, 600);

        $stmt = mysqli_prepare($conn, 'SELECT id, nombre, rol, password FROM usuarios WHERE email = ? LIMIT 1');
        if (!$stmt) {
            http_response_code(500);
            exit('Error interno del servidor.');
        }

        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        $dummyHash = '$2y$10$Kp4Z4Q9PK6Z7Jx9kTg9sIuQW0dUp1UhAwu5i84lWYz.YrFjrchcR2';
        $storedHash = is_array($user) ? (string)$user['password'] : $dummyHash;

        if (password_verify($pass, $storedHash) && is_array($user)) {
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['nombre'] = (string)$user['nombre'];
            $_SESSION['rol'] = (string)($user['rol'] ?? 'alumno');
            $_SESSION['login_at'] = time();

            if (password_needs_rehash($storedHash, PASSWORD_DEFAULT)) {
                $newHash = password_hash($pass, PASSWORD_DEFAULT);
                $upd = mysqli_prepare($conn, 'UPDATE usuarios SET password = ? WHERE id = ? LIMIT 1');
                if ($upd) {
                    $uid = (int)$user['id'];
                    mysqli_stmt_bind_param($upd, 'si', $newHash, $uid);
                    mysqli_stmt_execute($upd);
                    mysqli_stmt_close($upd);
                }
            }

            audit_log('login_success', ['email_hash' => hash('sha256', $email)]);
            safe_redirect('index.php');
        }

        usleep(random_int(500000, 1200000));
        audit_log('login_failed', ['email_hash' => hash('sha256', $email)]);
        $error = 'Credenciales incorrectas.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Acceso Restringido</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="site.webmanifest">
    <meta name="theme-color" content="#020617">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --accent: #ff4757; --bg: #020617; }
        body { background-color: var(--bg); font-family: 'Fira Code', monospace; color: #e2e8f0; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; }
        .login-card { background: #0f172a; border: 1px solid #1e293b; padding: 2.5rem; border-radius: 12px; width: 100%; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
        .brand { color: var(--accent); font-weight: bold; font-size: 1.5rem; text-align: center; margin-bottom: 2rem; border-bottom: 2px solid var(--accent); display: inline-block; width: 100%; }
        .form-control { background: #1e293b; border: 1px solid #334155; color: white; border-radius: 6px; }
        .form-control:focus { background: #1e293b; border-color: var(--accent); box-shadow: none; color: white; }
        .btn-primary { background: var(--accent); border: none; font-weight: bold; padding: 0.8rem; }
        .btn-primary:hover { background: #e84118; }
        .error-msg { color: #ff4757; background: rgba(255, 71, 87, 0.1); border: 1px solid var(--accent); padding: 10px; border-radius: 6px; margin-bottom: 1rem; font-size: 0.9rem; text-align: center; }
        .ok-msg { color: #22c55e; background: rgba(34, 197, 94, 0.1); border: 1px solid #22c55e; padding: 10px; border-radius: 6px; margin-bottom: 1rem; font-size: 0.85rem; text-align: center; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">CYBERLAB_v2.0</div>

        <?php if ($notice !== ''): ?>
            <div class="ok-msg"><?php echo e($notice); ?></div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="error-msg"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form action="" method="POST" autocomplete="off" novalidate>
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label class="form-label">Email Institucional</label>
                <input type="email" name="email" class="form-control" placeholder="Ingrese su correo" maxlength="190" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" maxlength="255" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">INICIAR PROTOCOLO</button>
        </form>
        <div class="row g-2 mt-3">
            <div class="col-6"><a href="registro.php" class="btn btn-outline-warning w-100 btn-sm">CREAR CUENTA</a></div>
            <div class="col-6"><a href="recuperar.php" class="btn btn-outline-secondary w-100 btn-sm">RECUPERAR</a></div>
        </div>
    </div>
</body>
</html>
