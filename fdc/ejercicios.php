<?php
include '../db.php'; // Conexión a la raíz

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }

// Separación lógica de contenidos
$lista_choice = [];
$lista_trampa = [];

$res = mysqli_query($conn, "SELECT * FROM ejercicios ORDER BY id DESC");
if($res) {
    while($row = mysqli_fetch_assoc($res)){
        if($row['tipo'] == 'choice') { $lista_choice[] = $row; } 
        else { $lista_trampa[] = $row; }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CyberLab // Entrenamiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #020617; --glass: rgba(15, 23, 42, 0.7); --cyan: #38bdf8; --orange: #f59e0b; }
        
        /* FIX: Scroll suave para los anclajes */
        html { scroll-behavior: smooth; }
        
        body { background-color: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%); }
        
        /* BARRA DE SELECCIÓN TIPO TABS */
        .nav-selector {
            position: sticky;
            top: 20px;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 50px;
            padding: 8px;
            display: inline-flex;
            gap: 10px;
        }
        .btn-nav {
            border-radius: 40px;
            padding: 8px 25px;
            font-weight: 700;
            font-size: 0.85rem;
            transition: 0.3s;
            text-decoration: none;
            border: 1px solid transparent;
        }
        .btn-choice-nav { color: var(--cyan); background: rgba(56, 189, 248, 0.1); }
        .btn-choice-nav:hover { background: var(--cyan); color: var(--bg); }
        
        .btn-trampa-nav { color: var(--orange); background: rgba(245, 158, 11, 0.1); }
        .btn-trampa-nav:hover { background: var(--orange); color: var(--bg); }

        .box-base { background: var(--glass); border: 1px solid rgba(255,255,255,0.05); border-radius: 22px; padding: 25px; height: 100%; transition: 0.3s; }
        .grid-simulador { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
        
        /* Estilos de botones y tarjetas (igual que antes) */
        .btn-choice { background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.05); color: white; padding: 12px; border-radius: 12px; width: 100%; text-align: left; margin-bottom: 10px; font-size: 0.85rem; }
        .btn-choice.correct { background: rgba(74, 222, 128, 0.2); border-color: #4ade80; color: #4ade80; }
        .btn-choice.incorrect { background: rgba(239, 68, 68, 0.2); border-color: #ef4444; color: #ef4444; }
        .flip-container { perspective: 1000px; height: 350px; cursor: pointer; }
        .flipper { transition: 0.6s; transform-style: preserve-3d; position: relative; width: 100%; height: 100%; }
        .flip-container.girar .flipper { transform: rotateY(180deg); }
        .front, .back { backface-visibility: hidden; position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
        .back { transform: rotateY(180deg); background: rgba(15, 23, 42, 0.95); border: 1px solid var(--orange); }
        .section-tag { border-left: 4px solid var(--cyan); padding-left: 15px; margin: 60px 0 25px; }
    </style>
</head>
<body class="p-4">

    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="index.php" class="btn btn-outline-info rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i>Volver</a>
            <h3 class="fw-bold mb-0">Laboratorio Forense</h3>
        </div>

        <div class="text-center mb-5">
            <div class="nav-selector shadow-2xl">
                <a href="#modulo-choice" class="btn-nav btn-choice-nav"><i class="fas fa-list-ul me-2"></i>Multiple Chois</a>
                <a href="#modulo-trampa" class="btn-nav btn-trampa-nav"><i class="fas fa-bolt me-2"></i>PREGUNTAS TRAMPA</a>
            </div>
        </div>

        <div id="modulo-choice" class="section-tag">
            <h4 class="fw-bold text-info mb-1">MÓDULO DE MÚLTIPLE CHOIS</h4>
            <p class="small text-secondary mb-0">Valida tus conceptos básicos de la materia.</p>
        </div>
        
        <div class="grid-simulador">
            <?php foreach($lista_choice as $ch): ?>
                <div class="box-base">
                    <p class="fw-bold mb-4"><?php echo htmlspecialchars($ch['pregunta']); ?></p>
                    <div class="opciones-container">
                        <?php 
                            $op = explode(',', $ch['metadata']); $op[] = $ch['respuesta_correcta']; shuffle($op);
                            foreach($op as $o): if(trim($o) == "") continue;
                        ?>
                            <button class="btn-choice" onclick="verificarChoice(this, '<?php echo htmlspecialchars(addslashes(trim($ch['respuesta_correcta']))); ?>')">
                                <?php echo htmlspecialchars(trim($o)); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div id="modulo-trampa" class="section-tag" style="border-color: var(--orange); margin-top: 100px;">
            <h4 class="fw-bold text-warning mb-1">ENTRENAMIENTO DE AGUDEZA</h4>
            <p class="small text-secondary mb-0">Casos críticos con vicios legales. Haz clic para revelar el análisis.</p>
        </div>

        <div class="grid-simulador mb-5">
            <?php foreach($lista_trampa as $tr): ?>
                <div class="flip-container" onclick="this.classList.toggle('girar')">
                    <div class="flipper">
                        <div class="front box-base">
                            <p class="fw-bold"><?php echo htmlspecialchars($tr['pregunta']); ?></p>
                            <div class="mt-auto text-info small"><i class="fas fa-sync me-2"></i> ANALIZAR CASO</div>
                        </div>
                        <div class="back box-base">
                            <div class="text-danger small fw-bold mb-1">LA TRAMPA</div>
                            <div class="small text-white-50 mb-3 border-start border-danger ps-2"><?php echo htmlspecialchars($tr['metadata']); ?></div>
                            <div class="text-success small fw-bold mb-1">RESOLUCIÓN</div>
                            <div class="small text-white"><?php echo htmlspecialchars($tr['respuesta_correcta']); ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        function verificarChoice(btn, correcta) {
            let container = btn.parentElement;
            let btns = container.querySelectorAll('.btn-choice');
            btns.forEach(b => b.disabled = true);
            if (btn.innerText.trim() === correcta.trim()) {
                btn.classList.add('correct');
                btn.innerHTML += '<i class="fas fa-check-circle float-end"></i>';
            } else {
                btn.classList.add('incorrect');
                btn.innerHTML += '<i class="fas fa-times-circle float-end"></i>';
                btns.forEach(b => { if(b.innerText.trim() === correcta.trim()) b.classList.add('correct'); });
            }
        }
    </script>
    <script>
    // Bloquear el menú contextual (click derecho)
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    }, false);

    // Bloquear atajos de teclado para inspeccionar código
    document.onkeydown = function(e) {
        // F12
        if (event.keyCode == 123) {
            return false;
        }
        // Ctrl+Shift+I (Inspeccionar)
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) {
            return false;
        }
        // Ctrl+Shift+C (Inspeccionar elemento)
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) {
            return false;
        }
        // Ctrl+Shift+J (Consola)
        if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) {
            return false;
        }
        // Ctrl+U (Ver código fuente)
        if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) {
            return false;
        }
    };
</script>
</body>
</html>