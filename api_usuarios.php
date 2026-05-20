<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/db.php';

require_login();
header('Content-Type: application/json; charset=utf-8');

$usuarios = [];
$stmt = mysqli_prepare(
    $conn,
    "SELECT nombre, ultima_actividad
     FROM usuarios
     WHERE ultima_actividad IS NOT NULL
       AND ultima_actividad >= (NOW() - INTERVAL 5 MINUTE)
     ORDER BY nombre ASC
     LIMIT 50"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'Error interno'], JSON_UNESCAPED_UNICODE);
    exit;
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
while ($row = mysqli_fetch_assoc($result)) {
    $usuarios[] = [
        'nombre' => (string)($row['nombre'] ?? 'Analista'),
        'online' => true,
    ];
}
mysqli_stmt_close($stmt);

echo json_encode([
    'usuarios' => $usuarios,
    'csrf_token' => csrf_token(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
