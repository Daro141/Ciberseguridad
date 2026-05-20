<?php
// FIX: Ruta de dos niveles porque está dentro de Parcial_1/
include '../../db.php'; 

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../../login.php"); exit(); }

// --- LÓGICA INTELIGENTE DE PARCIALES ---
$n_parcial = isset($_POST['num_parcial']) ? (int)$_POST['num_parcial'] : 1;
$tabla_ejercicios = 'ejercicios';

if ($n_parcial == 2) { $tabla_ejercicios = 'ejercicios_p2'; }
elseif ($n_parcial == 3) { $tabla_ejercicios = 'ejercicios_p3'; }
elseif ($n_parcial == 4) { $tabla_ejercicios = 'ejercicios_p4'; }

// LÓGICA DE PASOS
$paso = isset($_POST['paso']) ? $_POST['paso'] : 'modulos';

// Separación lógica de contenidos
$lista_choice = [];
$lista_trampa = [];

if ($paso == 'practica') {
    $res = mysqli_query($conn, "SELECT * FROM $tabla_ejercicios WHERE tema NOT LIKE '[PARCIAL]%' ORDER BY RAND()");
    if($res) {
        while($row = mysqli_fetch_assoc($res)){
            if($row['tipo'] == 'choice') { $lista_choice[] = $row; } 
            else { $lista_trampa[] = $row; }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">    
    <meta charset="UTF-8">
    <title>CyberLab // Entrenamiento Forense</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #020617; --glass: rgba(15, 23, 42, 0.7); --cyan: #38bdf8; --orange: #f59e0b; --accent: #38bdf8; }
        html { scroll-behavior: smooth; }
        body { background-color: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; background-image: radial-gradient(at 50% 0%, #1e293b 0%, #020617 80%); min-height: 100vh; padding-bottom: 50px;}
        .box-glass { background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 28px; padding: 30px; backdrop-filter: blur(20px); box-shadow: 0 20px 50px rgba(0,0,0,0.3); }
        .module-card { transition: all 0.4s ease; cursor: pointer; border-left: 5px solid var(--accent) !important; background: rgba(255,255,255,0.02); }
        .module-card:hover { background: rgba(56, 189, 248, 0.1); transform: translateX(10px); border-color: #38bdf8 !important; }
        .nav-selector { position: sticky; top: 20px; z-index: 1000; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.08); border-radius: 50px; padding: 8px; display: inline-flex; gap: 10px; }
        .btn-nav { border-radius: 40px; padding: 8px 25px; font-weight: 700; font-size: 0.85rem; transition: 0.3s; text-decoration: none; border: 1px solid transparent; }
        .btn-choice-nav { color: var(--cyan); background: rgba(56, 189, 248, 0.1); }
        .btn-choice-nav:hover { background: var(--cyan); color: var(--bg); }
        .btn-trampa-nav { color: var(--orange); background: rgba(245, 158, 11, 0.1); }
        .btn-trampa-nav:hover { background: var(--orange); color: var(--bg); }
        
        .box-base { background: var(--glass); border: 1px solid rgba(255,255,255,0.05); border-radius: 22px; padding: 25px; height: 100%; transition: 0.3s; }
        .grid-simulador { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
        .btn-choice { background: rgba(0,0,0,0.3); border: 1px solid rgba(255,255,255,0.05); color: white; padding: 15px; border-radius: 12px; width: 100%; text-align: left; margin-bottom: 10px; font-size: 0.9rem; transition: 0.3s;}
        .btn-choice:hover:not(:disabled) { border-color: var(--cyan); background: rgba(56, 189, 248, 0.1); }
        .btn-choice:disabled { cursor: default; }
        .btn-choice.correct { background: rgba(74, 222, 128, 0.2); border-color: #4ade80; color: #4ade80; }
        .btn-choice.incorrect { background: rgba(239, 68, 68, 0.2); border-color: #ef4444; color: #ef4444; }
        
        .flip-container { perspective: 1000px; height: 400px; cursor: pointer; }
        .flipper { transition: 0.6s; transform-style: preserve-3d; position: relative; width: 100%; height: 100%; }
        .flip-container.girar .flipper { transform: rotateY(180deg); }
        .front, .back { backface-visibility: hidden; position: absolute; top: 0; left: 0; width: 100%; height: 100%; overflow-y: auto;}
        .back { transform: rotateY(180deg); background: rgba(15, 23, 42, 0.95); border: 1px solid var(--orange); }
        .section-tag { border-left: 4px solid var(--cyan); padding-left: 15px; margin: 60px 0 25px; }
        .back::-webkit-scrollbar { width: 5px; }
        .back::-webkit-scrollbar-thumb { background: var(--orange); border-radius: 10px; }
    </style>
</head>
<body>

    <div class="container max-w-4xl" style="max-width: 1000px; margin: 0 auto;">
        
        <nav class="d-flex justify-content-between align-items-center mb-5 mt-4">
            <?php if ($paso == 'modulos'): ?>
                <a href="../../index.php" class="btn btn-outline-info rounded-pill px-4 fw-bold"><i class="fas fa-arrow-left me-2"></i>DASHBOARD</a>
            <?php else: ?>
                <form method="POST" class="m-0">
                    <input type="hidden" name="paso" value="modulos">
                    <button type="submit" class="btn btn-outline-info rounded-pill px-4 fw-bold"><i class="fas fa-arrow-left me-2"></i>VOLVER A MÓDULOS</button>
                </form>
            <?php endif; ?>
            
            <div class="text-end">
                <h2 class="fw-bold mb-0 text-white"><i class="fas fa-microscope text-info me-2"></i>Laboratorio <span class="text-info">Forense</span></h2>
                <small class="opacity-50 text-uppercase tracking-widest fw-bold">Entrenamiento Continuo</small>
            </div>
        </nav>

        <?php if ($paso == 'modulos'): ?>
            <div class="row g-4">
                <?php for($m=1; $m<=2; $m++): ?>
                <div class="col-12">
                    <form method="POST">
                        <input type="hidden" name="paso" value="practica">
                        <input type="hidden" name="num_parcial" value="<?php echo $m; ?>">
                        <button type="submit" class="box-glass module-card w-100 text-start text-white border-0 py-4">
                            <div class="d-flex align-items-center">
                                <div class="me-4" style="font-size: 3rem; color: var(--cyan); opacity: 0.8;"><i class="fas fa-layer-group"></i></div>
                                <div>
                                    <h3 class="fw-bold mb-1">Laboratorio Práctica Nº <?php echo $m; ?> </h3>
                                    <p class="text-white-50 mb-0">Contiene los módulos de múltiple choice y análisis de casos (Módulo <?php echo $m; ?>).</p>
                                </div>
                                <div class="ms-auto"><i class="fas fa-chevron-right fs-4 text-white-50"></i></div>
                            </div>
                        </button>
                    </form>
                </div>
                <?php endfor; ?>
                
                <?php for($m=3; $m<=4; $m++): ?>
                <div class="col-12">
                    <div class="box-glass w-100 text-start text-white border-0 py-4" style="border-left: 5px solid #475569 !important; background: rgba(15, 23, 42, 0.4); opacity: 0.5;">
                        <div class="d-flex align-items-center">
                            <div class="me-4" style="font-size: 3rem; color: #475569;"><i class="fas fa-layer-group"></i></div>
                            <div>
                                <h3 class="fw-bold mb-1">Laboratorio Práctica Nº <?php echo $m; ?></h3>
                                <p class="text-white-50 mb-0">Módulo bloqueado. Aún no disponible.</p>
                            </div>
                            <div class="ms-auto"><i class="fas fa-lock fs-4 text-white-50"></i></div>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
            </div>

        <?php elseif ($paso == 'practica'): ?>
            <div class="mb-4 pb-2 border-bottom border-secondary border-opacity-25 text-center">
                <h4 class="text-info fw-bold"><i class="fas fa-layer-group me-2"></i> PRÁCTICA Nº <?php echo $n_parcial; ?></h4>
            </div>

            <?php if(empty($lista_choice) && empty($lista_trampa)): ?>
                <div class="box-glass text-center py-5 mb-5">
                    <i class="fas fa-exclamation-triangle text-warning display-1 mb-4"></i>
                    <h3 class="fw-bold text-white">No hay ejercicios cargados</h3>
                    <p class="text-white-50 mt-2">Aún no se han ingresado ejercicios de práctica para este módulo.</p>
                </div>
            <?php else: ?>

                <div class="text-center mb-5 mt-4">
                    <div class="nav-selector shadow-2xl">
                        <a href="#modulo-choice" class="btn-nav btn-choice-nav"><i class="fas fa-list-ul me-2"></i>Multiple Choice</a>
                        <a href="#modulo-trampa" class="btn-nav btn-trampa-nav"><i class="fas fa-bolt me-2"></i>PREGUNTAS TRAMPA</a>
                    </div>
                </div>

                <div id="modulo-choice" class="section-tag">
                    <h4 class="fw-bold text-info mb-1">MÓDULO DE MÚLTIPLE CHOICE</h4>
                    <p class="small text-secondary mb-0">Valida tus conceptos básicos de la materia.</p>
                </div>
                
                <div class="grid-simulador">
                    <?php foreach($lista_choice as $ch): ?>
                        <div class="box-base d-flex flex-column">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="badge bg-info text-dark">CHOICE</span>
                                <small class="text-white-50 text-uppercase" style="font-size: 0.7rem;"><i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($ch['tema']); ?></small>
                            </div>
                            <p class="fw-bold mb-4"><?php echo htmlspecialchars($ch['pregunta']); ?></p>
                            
                            <div class="opciones-container mt-auto">
                                <?php 
                                    $op = explode(',', $ch['metadata']); $op[] = $ch['respuesta_correcta']; shuffle($op);
                                    foreach($op as $o): if(trim($o) == "") continue;
                                ?>
                                    <button class="btn-choice" onclick="verificarChoice(this, '<?php echo htmlspecialchars(addslashes(trim($ch['respuesta_correcta']))); ?>')">
                                        <?php echo htmlspecialchars(trim($o)); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>

                            <?php if(!empty($ch['justificacion'])): ?>
                                <div class="justificacion-box mt-3 p-3 rounded d-none" style="background: rgba(56, 189, 248, 0.1); border-left: 3px solid var(--cyan);">
                                    <strong class="small text-info d-block mb-1"><i class="fas fa-microscope me-1"></i>ANÁLISIS</strong>
                                    <span class="small text-white-50 lh-base"><?php echo htmlspecialchars($ch['justificacion']); ?></span>
                                </div>
                            <?php endif; ?>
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
                                <div class="front box-base d-flex flex-column">
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="badge bg-warning text-dark">TRAMPA</span>
                                        <small class="text-white-50 text-uppercase" style="font-size: 0.7rem;"><i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($tr['tema']); ?></small>
                                    </div>
                                    <p class="fw-bold mb-4"><?php echo htmlspecialchars($tr['pregunta']); ?></p>
                                    <div class="mt-auto text-info small text-center"><i class="fas fa-sync me-2"></i> CLICK PARA ANALIZAR</div>
                                </div>
                                <div class="back box-base">
                                    <div class="text-danger small fw-bold mb-1">LA TRAMPA:</div>
                                    <div class="small text-white-50 mb-3 border-start border-danger ps-2"><?php echo htmlspecialchars($tr['metadata']); ?></div>
                                    
                                    <div class="text-success small fw-bold mb-1">RESOLUCIÓN:</div>
                                    <div class="small text-white mb-3 border-start border-success ps-2"><?php echo htmlspecialchars($tr['respuesta_correcta']); ?></div>
                                    
                                    <?php if(!empty($tr['justificacion'])): ?>
                                        <div class="text-warning small fw-bold mb-1 mt-3 pt-2 border-top border-secondary border-opacity-25"><i class="fas fa-gavel me-1"></i> EXPLICACIÓN:</div>
                                        <div class="small text-white-50"><?php echo htmlspecialchars($tr['justificacion']); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php if ($paso == 'practica'): ?>
    <script>
        function verificarChoice(btn, correcta) {
            let container = btn.closest('.box-base');
            let btns = container.querySelectorAll('.btn-choice');
            let justifBox = container.querySelector('.justificacion-box');

            btns.forEach(b => b.disabled = true);
            
            if (btn.innerText.trim() === correcta.trim()) {
                btn.classList.add('correct');
                btn.innerHTML += '<i class="fas fa-check-circle float-end"></i>';
            } else {
                btn.classList.add('incorrect');
                btn.innerHTML += '<i class="fas fa-times-circle float-end"></i>';
                btns.forEach(b => { if(b.innerText.trim() === correcta.trim()) b.classList.add('correct'); });
            }

            if(justifBox) { justifBox.classList.remove('d-none'); }
        }
    </script>
    <?php endif; ?>

    <script>
        document.addEventListener('contextmenu', function(e) { e.preventDefault(); }, false);
        document.onkeydown = function(e) {
            if (e.keyCode == 123) return false;
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)) return false;
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'C'.charCodeAt(0)) return false;
            if (e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)) return false;
            if (e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)) return false;
        };
    </script>
</body>
</html>