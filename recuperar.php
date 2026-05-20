<?php
declare(strict_types=1);

/*
 * CyberLab - Recuperación de acceso blindada
 * Reemplaza el recuperar.php original.
 * Ruta: /recuperar.php
 *
 * Mejoras principales:
 * - No acepta uid desde el navegador.
 * - Usa sesión del servidor para conservar el flujo de recuperación.
 * - CSRF obligatorio en todos los POST.
 * - Expiración del flujo de recuperación.
 * - Rate limit por sesión e IP.
 * - Mensajes genéricos para reducir user enumeration.
 * - Validación de contraseña fuerte mínima.
 * - Prepared statements en todas las consultas.
 * - Salida HTML escapada.
 */

// =========================
// CONFIGURACIÓN SEGURA BASE
// =========================

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
$cspNonce = base64_encode(random_bytes(16));

ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.cookie_secure', $https ? '1' : '0'); // En local HTTP no rompe; en producción HTTPS queda seguro.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; img-src 'self' data:; font-src 'self' https://cdn.jsdelivr.net; script-src 'nonce-" . $cspNonce . "'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
if ($https) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

require_once __DIR__ . '/db.php';

// =========================
// HELPERS
// =========================

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect_self(): void {
    header('Location: recuperar.php');
    exit;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $posted = $_POST['csrf_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';

    if (!is_string($posted) || !is_string($stored) || $stored === '' || !hash_equals($stored, $posted)) {
        http_response_code(403);
        exit('Solicitud bloqueada por seguridad. Token CSRF inválido.');
    }
}

function normalize_email(string $email): string {
    return mb_strtolower(trim($email), 'UTF-8');
}

function normalize_answer(string $answer): string {
    $answer = trim($answer);
    $answer = preg_replace('/\s+/u', ' ', $answer) ?? $answer;
    return mb_strtolower($answer, 'UTF-8');
}

function add_delay(): void {
    usleep(random_int(250000, 700000));
}

function get_ip(): string {
    // No se confía en X-Forwarded-For porque puede ser falsificado si el proxy no está configurado.
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

function rate_limit_or_fail(string $bucket, int $maxAttempts, int $windowSeconds): void {
    $now = time();

    if (!isset($_SESSION['rate_limits']) || !is_array($_SESSION['rate_limits'])) {
        $_SESSION['rate_limits'] = [];
    }

    $sessionKey = $bucket;
    $entry = $_SESSION['rate_limits'][$sessionKey] ?? ['count' => 0, 'start' => $now];

    if (($now - (int)$entry['start']) > $windowSeconds) {
        $entry = ['count' => 0, 'start' => $now];
    }

    $entry['count'] = (int)$entry['count'] + 1;
    $_SESSION['rate_limits'][$sessionKey] = $entry;

    if ($entry['count'] > $maxAttempts) {
        add_delay();
        http_response_code(429);
        exit('Demasiados intentos. Espere unos minutos y vuelva a intentar.');
    }

    // Rate limit simple por IP usando archivo temporal.
    $safeIpKey = hash('sha256', get_ip() . '|' . $bucket);
    $file = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'cyberlab_rl_' . $safeIpKey . '.json';
    $ipEntry = ['count' => 0, 'start' => $now];

    if (is_file($file)) {
        $raw = file_get_contents($file);
        $decoded = is_string($raw) ? json_decode($raw, true) : null;
        if (is_array($decoded) && isset($decoded['count'], $decoded['start'])) {
            $ipEntry = $decoded;
        }
    }

    if (($now - (int)$ipEntry['start']) > $windowSeconds) {
        $ipEntry = ['count' => 0, 'start' => $now];
    }

    $ipEntry['count'] = (int)$ipEntry['count'] + 1;
    @file_put_contents($file, json_encode($ipEntry), LOCK_EX);

    if ($ipEntry['count'] > ($maxAttempts * 2)) {
        add_delay();
        http_response_code(429);
        exit('Demasiados intentos desde esta conexión. Espere unos minutos y vuelva a intentar.');
    }
}

function password_policy_error(string $password): string {
    if (strlen($password) < 10) {
        return 'La nueva contraseña debe tener mínimo 10 caracteres.';
    }
    if (!preg_match('/[A-ZÁÉÍÓÚÑ]/u', $password)) {
        return 'La nueva contraseña debe incluir al menos una mayúscula.';
    }
    if (!preg_match('/[a-záéíóúñ]/u', $password)) {
        return 'La nueva contraseña debe incluir al menos una minúscula.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        return 'La nueva contraseña debe incluir al menos un número.';
    }
    return '';
}

function clear_recovery_flow(): void {
    unset($_SESSION['recovery_flow']);
}

function recovery_flow_valid(): bool {
    if (empty($_SESSION['recovery_flow']) || !is_array($_SESSION['recovery_flow'])) {
        return false;
    }
    if (empty($_SESSION['recovery_flow']['expires_at']) || time() > (int)$_SESSION['recovery_flow']['expires_at']) {
        clear_recovery_flow();
        return false;
    }
    return true;
}

function supports_password_hash(string $stored): bool {
    return password_get_info($stored)['algo'] !== 0;
}

function secret_answer_matches(string $input, string $stored): bool {
    $normalizedInput = normalize_answer($input);
    $storedTrimmed = trim($stored);

    if ($storedTrimmed === '') {
        return false;
    }

    // Soporta respuestas futuras guardadas con password_hash.
    if (supports_password_hash($storedTrimmed)) {
        return password_verify($normalizedInput, $storedTrimmed) || password_verify($input, $storedTrimmed);
    }

    // Compatibilidad con la base actual: respuestas antiguas en texto plano.
    return hash_equals(normalize_answer($storedTrimmed), $normalizedInput);
}

// =========================
// ESTADO DE PANTALLA
// =========================

$paso = 1;
$error = '';
$info = '';

if (recovery_flow_valid()) {
    $paso = !empty($_SESSION['recovery_flow']['verified']) ? 3 : 2;
}

// =========================
// CONTROLADOR POST
// =========================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $action = $_POST['action'] ?? '';

    if ($action === 'verificar_email') {
        rate_limit_or_fail('recovery_email', 5, 600);
        clear_recovery_flow();

        $email = normalize_email((string)($_POST['email'] ?? ''));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            add_delay();
            $_SESSION['recovery_flow'] = [
                'exists' => false,
                'uid' => null,
                'email_hash' => hash('sha256', $email),
                'expires_at' => time() + 600,
                'attempts' => 0,
                'verified' => false,
            ];
            redirect_self();
        }

        $stmt = mysqli_prepare($conn, 'SELECT id, pregunta_secreta FROM usuarios WHERE email = ? LIMIT 1');
        if (!$stmt) {
            http_response_code(500);
            exit('Error interno del servidor.');
        }

        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        $_SESSION['recovery_flow'] = [
            'exists' => is_array($user) && !empty($user['id']) && !empty($user['pregunta_secreta']),
            'uid' => is_array($user) && !empty($user['id']) ? (int)$user['id'] : null,
            'email_hash' => hash('sha256', $email),
            'expires_at' => time() + 600,
            'attempts' => 0,
            'verified' => false,
        ];

        // No mostramos la pregunta real para no confirmar si el email existe.
        add_delay();
        redirect_self();
    }

    if ($action === 'verificar_respuesta') {
        rate_limit_or_fail('recovery_answer', 5, 600);

        if (!recovery_flow_valid()) {
            $error = 'La recuperación expiró. Inicie el proceso nuevamente.';
            $paso = 1;
        } else {
            $_SESSION['recovery_flow']['attempts'] = (int)($_SESSION['recovery_flow']['attempts'] ?? 0) + 1;

            if ($_SESSION['recovery_flow']['attempts'] > 5) {
                clear_recovery_flow();
                add_delay();
                $error = 'Demasiados intentos. Inicie el proceso nuevamente.';
                $paso = 1;
            } else {
                $answer = (string)($_POST['respuesta'] ?? '');
                $uid = $_SESSION['recovery_flow']['uid'] ?? null;
                $exists = !empty($_SESSION['recovery_flow']['exists']) && is_int($uid);
                $valid = false;

                if ($exists) {
                    $stmt = mysqli_prepare($conn, 'SELECT respuesta_secreta FROM usuarios WHERE id = ? LIMIT 1');
                    if (!$stmt) {
                        http_response_code(500);
                        exit('Error interno del servidor.');
                    }

                    mysqli_stmt_bind_param($stmt, 'i', $uid);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    $row = mysqli_fetch_assoc($result);
                    mysqli_stmt_close($stmt);

                    if (is_array($row) && isset($row['respuesta_secreta'])) {
                        $valid = secret_answer_matches($answer, (string)$row['respuesta_secreta']);
                    }
                } else {
                    // Trabajo artificial para igualar tiempos en usuarios inexistentes.
                    password_verify(normalize_answer($answer), '$2y$12$CfqyIPH8qq9F.Kp/h7q/Q.pUEp91vfQAnEepJ3YmHKNZf3LVvJ8HG');
                }

                add_delay();

                if ($valid) {
                    session_regenerate_id(true);
                    $_SESSION['recovery_flow']['verified'] = true;
                    $_SESSION['recovery_flow']['verified_at'] = time();
                    $_SESSION['recovery_flow']['expires_at'] = time() + 300;
                    redirect_self();
                }

                $error = 'No se pudo validar la identidad. Revise los datos e intente nuevamente.';
                $paso = 2;
            }
        }
    }

    if ($action === 'reset_pass') {
        rate_limit_or_fail('recovery_reset', 5, 600);

        if (!recovery_flow_valid() || empty($_SESSION['recovery_flow']['verified']) || empty($_SESSION['recovery_flow']['uid'])) {
            clear_recovery_flow();
            $error = 'La recuperación expiró. Inicie el proceso nuevamente.';
            $paso = 1;
        } else {
            $password = (string)($_POST['nueva_pass'] ?? '');
            $password2 = (string)($_POST['confirmar_pass'] ?? '');
            $policyError = password_policy_error($password);

            if (!hash_equals($password, $password2)) {
                $error = 'Las contraseñas no coinciden.';
                $paso = 3;
            } elseif ($policyError !== '') {
                $error = $policyError;
                $paso = 3;
            } else {
                $uid = (int)$_SESSION['recovery_flow']['uid'];
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = mysqli_prepare($conn, 'UPDATE usuarios SET password = ? WHERE id = ? LIMIT 1');
                if (!$stmt) {
                    http_response_code(500);
                    exit('Error interno del servidor.');
                }

                mysqli_stmt_bind_param($stmt, 'si', $hash, $uid);
                mysqli_stmt_execute($stmt);
                $affected = mysqli_stmt_affected_rows($stmt);
                mysqli_stmt_close($stmt);

                clear_recovery_flow();
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                if ($affected >= 0) {
                    header('Location: login.php?recuperado=1');
                    exit;
                }

                $error = 'No se pudo actualizar la contraseña. Intente nuevamente.';
                $paso = 1;
            }
        }
    }
}

$token = csrf_token();
$remainingMinutes = 0;
if (recovery_flow_valid()) {
    $remainingMinutes = max(1, (int)ceil(((int)$_SESSION['recovery_flow']['expires_at'] - time()) / 60));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Recuperar Acceso</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="site.webmanifest">
    <meta name="theme-color" content="#020617">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --bg: #020617; --card: rgba(15, 23, 42, 0.92); --border: rgba(148, 163, 184, 0.25); --cyan: #38bdf8; --danger: #fb7185; --ok: #22c55e; }
        * { box-sizing: border-box; }
        body { background: radial-gradient(circle at top, #1e293b 0%, var(--bg) 55%); color: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; padding: 20px; }
        .card-reset { background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 34px; width: 100%; max-width: 460px; box-shadow: 0 24px 80px rgba(0,0,0,.45); }
        .brand { letter-spacing: .16em; color: var(--cyan); font-size: .78rem; font-weight: 800; text-transform: uppercase; }
        .title { font-weight: 900; margin: 8px 0 4px; }
        .subtitle { color: #94a3b8; font-size: .9rem; }
        .form-label { color: #cbd5e1; font-size: .76rem; text-transform: uppercase; letter-spacing: .08em; font-weight: 800; }
        .form-control { background: rgba(2, 6, 23, .82); border: 1px solid rgba(148, 163, 184, .25); color: white; border-radius: 12px; padding: 12px 14px; }
        .form-control:focus { background: rgba(2, 6, 23, .95); border-color: var(--cyan); color: white; box-shadow: 0 0 0 .22rem rgba(56, 189, 248, .12); }
        .btn { border-radius: 999px; font-weight: 900; padding: 12px 16px; }
        .hint { color: #94a3b8; font-size: .78rem; line-height: 1.45; }
        .security-box { background: rgba(2, 6, 23, .45); border: 1px solid rgba(148, 163, 184, .16); border-radius: 16px; padding: 12px 14px; color: #cbd5e1; font-size: .82rem; }
        .alert { border-radius: 14px; border: 0; }
        a { color: #94a3b8; }
        a:hover { color: #e2e8f0; }
    </style>
</head>
<body>
    <main class="card-reset">
        <div class="text-center mb-4">
            <div class="brand">CyberLab Secure Recovery</div>
            <h1 class="title h4">Recuperar acceso</h1>
            <p class="subtitle mb-0">Flujo protegido con validación de sesión, CSRF y expiración.</p>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2 small"><?php echo e($error); ?></div>
        <?php endif; ?>

        <?php if ($info !== ''): ?>
            <div class="alert alert-info py-2 small"><?php echo e($info); ?></div>
        <?php endif; ?>

        <?php if ($paso === 1): ?>
            <form method="POST" autocomplete="off" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e($token); ?>">
                <input type="hidden" name="action" value="verificar_email">

                <div class="mb-3">
                    <label class="form-label" for="email">Correo registrado</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Ingrese su correo" maxlength="190" required autofocus>
                </div>

                <div class="security-box mb-4">
                    Por seguridad, el sistema no confirma si el correo existe o no. Si la cuenta existe y tiene recuperación configurada, podrá continuar con la validación.
                </div>

                <button type="submit" class="btn btn-info w-100 text-dark">CONTINUAR</button>
            </form>
        <?php elseif ($paso === 2): ?>
            <form method="POST" autocomplete="off" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e($token); ?>">
                <input type="hidden" name="action" value="verificar_respuesta">

                <div class="mb-3">
                    <label class="form-label" for="respuesta">Respuesta secreta</label>
                    <input type="password" id="respuesta" name="respuesta" class="form-control" placeholder="Ingrese su respuesta de recuperación" maxlength="255" required autofocus>
                    <div class="hint mt-2">Tiempo restante aproximado: <?php echo (int)$remainingMinutes; ?> min. La pregunta real no se muestra para evitar enumeración de usuarios.</div>
                </div>

                <button type="submit" class="btn btn-warning w-100 text-dark">VALIDAR IDENTIDAD</button>
            </form>
        <?php elseif ($paso === 3): ?>
            <form method="POST" autocomplete="off" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo e($token); ?>">
                <input type="hidden" name="action" value="reset_pass">

                <div class="mb-3">
                    <label class="form-label" for="nueva_pass">Nueva contraseña</label>
                    <input type="password" id="nueva_pass" name="nueva_pass" class="form-control" placeholder="Mínimo 10 caracteres" minlength="10" maxlength="255" required autofocus>
                    <div class="hint mt-2">Debe incluir mayúscula, minúscula y número.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label" for="confirmar_pass">Confirmar contraseña</label>
                    <input type="password" id="confirmar_pass" name="confirmar_pass" class="form-control" placeholder="Repita la contraseña" minlength="10" maxlength="255" required>
                </div>

                <button type="submit" class="btn btn-success w-100">CAMBIAR CONTRASEÑA</button>
            </form>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="login.php" class="small text-decoration-none">Regresar al inicio de sesión</a>
        </div>
    </main>
    <script nonce="<?php echo e($cspNonce); ?>">
        /*
         * Bloqueo visual básico.
         * Importante: esto no es seguridad real; la protección fuerte debe estar en el servidor.
         * Funciona porque la CSP permite solo scripts con este nonce.
         */
        document.addEventListener('contextmenu', function (e) {
            e.preventDefault();
            return false;
        });

        document.addEventListener('keydown', function (e) {
            const key = (e.key || '').toLowerCase();

            // F12
            if (key === 'f12') {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }

            // Windows/Linux: Ctrl + Shift + I/J/C/K
            if (e.ctrlKey && e.shiftKey && ['i', 'j', 'c', 'k'].includes(key)) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }

            // Mac: Cmd + Option + I/J/C/U
            if (e.metaKey && e.altKey && ['i', 'j', 'c', 'u'].includes(key)) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }

            // Ver código fuente / guardar página
            if ((e.ctrlKey || e.metaKey) && ['u', 's'].includes(key)) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }

            return true;
        }, true);
    </script>
</body>
</html>
