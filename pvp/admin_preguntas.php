<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_admin();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    rate_limit_or_fail('admin_preguntas_' . (int)$_SESSION['user_id'], 25, 600);
}

$materias_validas = ['fdc', 'ids', 'cds'];
$correctas_validas = ['a', 'b', 'c'];
$dificultades_validas = ['facil', 'medio', 'dificil'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'guardar') {
    $materia = clean_text((string)($_POST['materia'] ?? ''), 20);
    $pregunta = clean_text((string)($_POST['pregunta'] ?? ''), 1000);
    $op_a = clean_text((string)($_POST['op_a'] ?? ''), 255);
    $op_b = clean_text((string)($_POST['op_b'] ?? ''), 255);
    $op_c = clean_text((string)($_POST['op_c'] ?? ''), 255);
    $correcta = clean_text((string)($_POST['correcta'] ?? ''), 1);
    $dificultad = clean_text((string)($_POST['dificultad'] ?? ''), 20);

    if (!in_array($materia, $materias_validas, true) || !in_array($correcta, $correctas_validas, true) || !in_array($dificultad, $dificultades_validas, true)) {
        $mensaje = '<div class="alert alert-danger">Datos inválidos. Operación bloqueada.</div>';
    } elseif ($pregunta === '' || $op_a === '' || $op_b === '' || $op_c === '') {
        $mensaje = '<div class="alert alert-danger">Complete todos los campos obligatorios.</div>';
    } else {
        $stmt_insert = mysqli_prepare($conn, 'INSERT INTO preguntas (materia, pregunta, op_a, op_b, op_c, correcta, dificultad) VALUES (?, ?, ?, ?, ?, ?, ?)');
        if (!$stmt_insert) {
            $mensaje = '<div class="alert alert-danger">Error interno al preparar la consulta.</div>';
        } else {
            mysqli_stmt_bind_param($stmt_insert, 'sssssss', $materia, $pregunta, $op_a, $op_b, $op_c, $correcta, $dificultad);
            if (mysqli_stmt_execute($stmt_insert)) {
                audit_log('pvp_admin_pregunta_creada', ['materia' => $materia]);
                $mensaje = '<div class="alert alert-success">Pregunta cargada correctamente.</div>';
            } else {
                $mensaje = '<div class="alert alert-danger">No se pudo guardar la pregunta.</div>';
            }
            mysqli_stmt_close($stmt_insert);
        }
    }
}

$query_ultimas = 'SELECT id_pregunta, materia, pregunta, correcta FROM preguntas ORDER BY id_pregunta DESC LIMIT 5';
$res_ultimas = mysqli_query($conn, $query_ultimas);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Admin Preguntas PvP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #020617; color: #f8fafc; }
        .admin-card { background: #0f172a; border: 1px solid #1e293b; border-radius: 12px; }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="text-primary font-monospace mb-0">_ADMIN_PREGUNTAS_PVP</h3>
            <a href="index.php" class="btn btn-outline-light btn-sm">Volver</a>
        </div>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="admin-card p-4">
                    <?php echo $mensaje; ?>
                    <form method="POST" action="" autocomplete="off">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="accion" value="guardar">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small text-secondary font-monospace">MATERIA</label>
                                <select class="form-select bg-dark text-white border-secondary" name="materia" required>
                                    <option value="fdc">FDC</option>
                                    <option value="ids">IDS</option>
                                    <option value="cds">CDS</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small text-secondary font-monospace">PREGUNTA</label>
                                <textarea class="form-control bg-dark text-white border-secondary" name="pregunta" rows="3" maxlength="1000" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-secondary font-monospace">OPCIÓN A</label>
                                <input type="text" class="form-control bg-dark text-white border-secondary" name="op_a" maxlength="255" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-secondary font-monospace">OPCIÓN B</label>
                                <input type="text" class="form-control bg-dark text-white border-secondary" name="op_b" maxlength="255" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-secondary font-monospace">OPCIÓN C</label>
                                <input type="text" class="form-control bg-dark text-white border-secondary" name="op_c" maxlength="255" required>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label small text-secondary font-monospace">RESPUESTA CORRECTA</label>
                                <select class="form-select bg-dark text-white border-secondary" name="correcta" required>
                                    <option value="a">Opción A</option>
                                    <option value="b">Opción B</option>
                                    <option value="c">Opción C</option>
                                </select>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label class="form-label small text-secondary font-monospace">DIFICULTAD</label>
                                <select class="form-select bg-dark text-white border-secondary" name="dificultad" required>
                                    <option value="facil">Fácil</option>
                                    <option value="medio" selected>Medio</option>
                                    <option value="dificil">Difícil</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-4 w-100 font-monospace">GUARDAR PREGUNTA</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="admin-card p-4">
                    <h5 class="mb-3 text-secondary font-monospace">ÚLTIMAS PREGUNTAS</h5>
                    <div style="max-height: 500px; overflow-y: auto;">
                        <?php if($res_ultimas && mysqli_num_rows($res_ultimas) > 0): ?>
                            <?php while($p = mysqli_fetch_assoc($res_ultimas)): ?>
                                <div class="mb-3 pb-3 border-bottom border-secondary">
                                    <span class="badge bg-warning text-dark mb-1"><?php echo e(strtoupper((string)$p['materia'])); ?></span>
                                    <div class="text-white mb-1"><?php echo e($p['pregunta']); ?></div>
                                    <div class="text-secondary font-monospace">Respuesta: <span class="text-success fw-bold"><?php echo e(strtoupper((string)$p['correcta'])); ?></span></div>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="text-secondary">La base de preguntas está vacía.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
