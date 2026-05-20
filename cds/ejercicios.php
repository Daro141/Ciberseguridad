<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratorios SQL // CyberLab CDS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* Variables y base importadas del index.php para mantener consistencia */
        :root { --bg-deep: #020617; --glass-base: rgba(15, 23, 42, 0.65); --glass-border: rgba(255, 255, 255, 0.08); --accent-yellow: #facc15; --text-main: #f8fafc; }
        body { background-color: var(--bg-deep); color: var(--text-main); font-family: 'Plus Jakarta Sans', sans-serif; }
        .box-glass { background: var(--glass-base); border: 1px solid var(--glass-border); border-radius: 24px; padding: 24px; backdrop-filter: blur(16px); }
        .code-box { background: #0d1117; border: 1px solid #30363d; padding: 20px; border-radius: 12px; font-family: 'Fira Code', monospace; color: #a5b4fc; font-size: 0.9rem; line-height: 1.5; overflow-x: auto; }
        .highlight-red { color: #ff5f56; font-weight: bold; }
        .highlight-green { color: #27c93f; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold"><i class="fas fa-shield-alt text-warning me-3"></i>Laboratorio B: Mitigación SQLi</h2>
            <a href="index.php" class="btn btn-outline-light rounded-pill"><i class="fas fa-arrow-left me-2"></i>Volver al Panel</a>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="box-glass h-100 border-danger">
                    <h5 class="fw-bold text-danger mb-3"><i class="fas fa-bug me-2"></i>1. Consulta Dinámica (Vulnerable)</h5>
                    <p class="text-white-50 small">Concatenar variables directamente en la cadena SQL permite a un atacante manipular la estructura de la consulta cerrando comillas.</p>
                    <div class="code-box">
<span style="color: #8b949e;">// Recepción de datos sin sanitizar</span>
$email = $_POST['email'];

<span style="color: #8b949e;">// CONCATENACIÓN DIRECTA (INSEGURO)</span>
$sql = "SELECT * FROM usuarios WHERE email = '<span class="highlight-red">" . $email . "</span>'";

<span style="color: #8b949e;">// Si $email = "' OR '1'='1"</span>
<span style="color: #8b949e;">// Resultado: SELECT * FROM usuarios WHERE email = '' OR '1'='1'</span>
$resultado = mysqli_query($conn, $sql);
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="box-glass h-100 border-success">
                    <h5 class="fw-bold text-success mb-3"><i class="fas fa-lock me-2"></i>2. Sentencias Preparadas (Seguro)</h5>
                    <p class="text-white-50 small">Separa las instrucciones de los datos usando comodines (<code>?</code>). El motor compila la consulta antes de insertar el texto.</p>
                    <div class="code-box">
<span style="color: #8b949e;">// 1. Filtrado de entrada</span>
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

<span style="color: #8b949e;">// 2. INSTRUCCIÓN AISLADA CON COMODINES</span>
$sql = "SELECT nombre, password FROM usuarios WHERE email = <span class="highlight-green">?</span> LIMIT 1";

<span style="color: #8b949e;">// 3. Preparar, vincular (bind) y ejecutar</span>
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email); <span style="color: #8b949e;">// 's' indica que es un string</span>
$stmt->execute();
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 box-glass text-center">
            <h5 class="fw-bold text-warning"><i class="fas fa-terminal me-2"></i>Práctica en el Sandbox</h5>
            <p class="text-white-75 mb-4">Abre el simulador IDE en tu panel principal e intenta codificar el flujo seguro para un inicio de sesión utilizando <code>password_hash()</code> y <code>password_verify()</code>.</p>
            <a href="index.php" class="btn btn-warning fw-bold rounded-pill px-4 py-2 text-dark">IR AL TERMINAL PHP</a>
        </div>
    </div>
    <script>
    // 1. Bloquear el clic derecho (menú contextual)
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    }, false);

    // 2. Bloquear atajos de teclado para herramientas de desarrollador
    document.onkeydown = function(e) {
        // Bloquear F12
        if (e.keyCode == 123) { 
            return false; 
        }
        // Bloquear Ctrl + Shift + I (Inspector), C (Consola), J (Descargas/Consola)
        if (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode)) { 
            return false; 
        }
        // Bloquear Ctrl + U (Ver código fuente)
        if (e.ctrlKey && e.keyCode == 85) { 
            return false; 
        }
    };
</script>
</body>
</html>