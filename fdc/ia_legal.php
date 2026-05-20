<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();

$respuesta_ia = '';
$pregunta_usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    rate_limit_or_fail('ia_legal_' . (int)$_SESSION['user_id'], 8, 600);

    $pregunta_usuario = clean_text((string)($_POST['pregunta'] ?? ''), 800);
    $api_key = getenv('GEMINI_API_KEY') ?: '';

    if ($pregunta_usuario === '') {
        $respuesta_ia = 'Ingrese una consulta válida.';
    } elseif ($api_key === '') {
        $respuesta_ia = 'El módulo IA está desactivado: falta configurar la variable de entorno GEMINI_API_KEY en el hosting.';
    } elseif (!function_exists('curl_init')) {
        $respuesta_ia = 'El módulo IA no está disponible: cURL no está habilitado en el servidor.';
    } else {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=' . rawurlencode($api_key);
        $prompt_contexto = 'Actúa como perito informático y abogado experto en legislación argentina. Responde de manera profesional, técnica y concisa. Consulta: ' . $pregunta_usuario;
        $data = ['contents' => [['parts' => [['text' => $prompt_contexto]]]]];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS => json_encode($data, JSON_UNESCAPED_UNICODE),
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => 20,
        ]);

        $response = curl_exec($ch);
        $curl_errno = curl_errno($ch);
        $http_code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if ($curl_errno !== 0) {
            audit_log('ia_legal_curl_error', ['errno' => $curl_errno]);
        }
        curl_close($ch);

        if ($curl_errno !== 0 || !is_string($response) || $http_code < 200 || $http_code >= 300) {
            audit_log('ia_legal_http_error', ['http_code' => $http_code]);
            $respuesta_ia = 'El nodo de IA no respondió correctamente. Intente nuevamente más tarde.';
        } else {
            $json_response = json_decode($response, true);
            $texto = $json_response['candidates'][0]['content']['parts'][0]['text'] ?? '';
            $respuesta_ia = is_string($texto) && $texto !== ''
                ? nl2br(e($texto))
                : 'El nodo de inteligencia no pudo procesar la consulta. Intente nuevamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Analista Legal IA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { background-color: #020617; color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
        .navbar-glass { background: rgba(2, 6, 23, 0.8); border-bottom: 1px solid rgba(255,255,255,0.08); padding: 1rem; }
        .glass-container { background: rgba(15, 23, 42, 0.7); border: 1px solid rgba(255,255,255,0.08); border-radius: 20px; padding: 30px; margin-top: 40px; }
        .search-box { background: rgba(255,255,255,0.03); border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 12px; padding: 15px; }
        .form-control { background: transparent; border: none; color: white; }
        .form-control:focus { background: transparent; color: white; box-shadow: none; outline: none; }
        .respuesta-box { background: rgba(255,255,255,0.02); border-left: 4px solid #38bdf8; padding: 20px; border-radius: 8px; margin-top: 20px; font-size: 0.95rem; line-height: 1.6; }
    </style>
</head>
<body>
    <nav class="navbar navbar-top navbar-glass">
        <div class="container-fluid">
            <a href="index.php" class="text-decoration-none text-white"><i class="fas fa-arrow-left me-2"></i> Volver al Mando Central</a>
            <span class="text-info fw-bold"><i class="fas fa-brain me-2"></i>Módulo IA Legal</span>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="glass-container shadow-lg">
                    <h4 class="fw-bold mb-1">Consultor IA de Cibercrimen</h4>
                    <p class="text-secondary small mb-4">El uso está protegido por sesión, CSRF, rate limit y TLS verificado.</p>

                    <form method="POST" class="search-box d-flex" autocomplete="off">
                        <?php echo csrf_field(); ?>
                        <input type="text" name="pregunta" class="form-control w-100" maxlength="800" placeholder="Ej: ¿Cuáles son los agravantes del daño informático según la Ley 26.388?" value="<?php echo e($pregunta_usuario); ?>" required>
                        <button type="submit" class="btn btn-info px-4"><i class="fas fa-microchip"></i></button>
                    </form>

                    <?php if($respuesta_ia !== ''): ?>
                        <div class="respuesta-box mt-4 shadow-sm">
                            <h6 class="text-info fw-bold mb-3"><i class="fas fa-robot me-2"></i>Reporte del Analista IA:</h6>
                            <div><?php echo $respuesta_ia; ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
