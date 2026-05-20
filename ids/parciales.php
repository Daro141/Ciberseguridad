<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();

// Controlador de secciones y módulos con lista blanca.
$sec = (string)($_GET['sec'] ?? 'menu');
if (!in_array($sec, ['menu', 'modulos', 'practica', 'uml'], true)) {
    $sec = 'menu';
}

$tipo = (string)($_GET['tipo'] ?? 'choice');
if (!in_array($tipo, ['choice', 'trampa'], true)) {
    $tipo = 'choice';
}

$mod = (int)($_GET['mod'] ?? 1);
$tablas_ids_publicas = [
    1 => 'ejercicios_ids',
    2 => 'ejercicios_ids_p2',
    3 => 'ejercicios_ids_p3',
    4 => 'ejercicios_ids_p4',
];
if (!isset($tablas_ids_publicas[$mod])) {
    $mod = 1;
}
$tabla_ejercicios = $tablas_ids_publicas[$mod];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/x-icon" href="favicon.ico">
<link rel="manifest" href="site.webmanifest">
<meta name="theme-color" content="#020617">   
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IDS // Laboratorio de Estudio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #020617; --glass: rgba(15, 23, 42, 0.7); --accent: #a855f7; --text: #f8fafc; }
        body { background-color: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; background-image: radial-gradient(at 0% 0%, rgba(168, 85, 247, 0.12) 0px, transparent 50%); min-height: 100vh; padding-bottom: 80px; }
        .box-glass { background: var(--glass); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 24px; padding: 35px; backdrop-filter: blur(15px); margin-bottom: 25px; }

        /* Tarjetas del Menú */
        .hub-card { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); border-radius: 20px; padding: 35px 25px; transition: 0.3s; cursor: pointer; height: 100%; text-decoration: none; color: white; display: block; }
        .hub-card:hover { border-color: var(--accent); background: rgba(168, 85, 247, 0.1); transform: translateY(-5px); color: white; }

        /* Tarjetas de Selección de Módulos */
        .module-card { transition: all 0.4s ease; cursor: pointer; border-left: 5px solid var(--accent) !important; background: rgba(255,255,255,0.02); }
        .module-card:hover { background: rgba(168, 85, 247, 0.1); transform: translateX(10px); border-color: var(--accent) !important; }

        /* Botones de Estudio (Feedback Instantáneo) */
        .btn-option { transition: 0.3s; border-radius: 15px; border: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.3); color: white; }
        .btn-option:hover:not(:disabled) { border-color: var(--accent); background: rgba(168, 85, 247, 0.2); }
        .btn-option:disabled { opacity: 0.9; cursor: default; }

        /* Estilos del UML */
        .sdlc-card { background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05); border-radius: 20px; padding: 25px; transition: 0.3s; cursor: pointer; height: 100%; position: relative; overflow: hidden; }
        .sdlc-card:hover { border-color: var(--accent); background: rgba(168, 85, 247, 0.1); transform: translateY(-5px); }
        .step-number { position: absolute; top: -10px; right: -10px; font-size: 5rem; font-weight: 900; color: rgba(255,255,255,0.03); line-height: 1; }
        
        .uml-canvas { background: rgba(0,0,0,0.3); border: 1px dashed rgba(168, 85, 247, 0.4); border-radius: 20px; padding: 40px 20px; position: relative; }
        .uml-actor { text-align: center; cursor: pointer; transition: 0.3s; }
        .uml-actor:hover { transform: scale(1.1); color: var(--accent) !important; }
        .uml-usecase { background: transparent; border: 2px solid #38bdf8; border-radius: 50%; padding: 15px 20px; text-align: center; cursor: pointer; transition: 0.3s; color: #38bdf8; font-weight: bold; font-size: 0.9rem; margin-bottom: 15px; }
        .uml-usecase:hover { background: rgba(56, 189, 248, 0.1); box-shadow: 0 0 15px rgba(56, 189, 248, 0.3); }
        
        .modal-content { background: #0f172a; color: white; border: 1px solid var(--accent); border-radius: 28px; }
        .modal-header { border-bottom: 1px solid rgba(255,255,255,0.1); padding: 20px 30px; }
    </style>
</head>
<body>

    <div class="container py-5 max-w-4xl" style="max-width: 1000px;">
        
        <?php 
        // ================= PANTALLA 1: HUB PRINCIPAL =================
        if ($sec == 'menu'): ?>
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="index.php" class="btn btn-outline-light rounded-pill px-4 fw-bold"><i class="fas fa-arrow-left me-2"></i>DASHBOARD</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">Laboratorio de Estudio</h2>
                <small class="opacity-50 text-uppercase tracking-widest">Entrenamiento IDS</small>
            </div>
        </nav>

        <div class="row g-4">
            <div class="col-lg-4">
                <a href="?sec=uml" class="hub-card text-center">
                    <i class="fas fa-project-diagram fa-4x mb-4 text-warning"></i>
                    <h4 class="fw-bold">Modelado Visual</h4>
                    <p class="text-secondary small">Explorá el Ciclo de Vida (SDLC), taxonomía de diagramas y simulador UML.</p>
                </a>
            </div>
            <div class="col-lg-4">
                <a href="?sec=modulos&tipo=choice" class="hub-card text-center">
                    <i class="fas fa-tasks fa-4x mb-4" style="color: #38bdf8;"></i>
                    <h4 class="fw-bold" style="color: #38bdf8;">Práctica Estándar</h4>
                    <p class="text-secondary small">Reactivos Multiple Choice directos. Ideal para fijar conceptos técnicos básicos.</p>
                </a>
            </div>
            <div class="col-lg-4">
                <a href="?sec=modulos&tipo=trampa" class="hub-card text-center" style="border-color: rgba(239, 68, 68, 0.2);">
                    <i class="fas fa-exclamation-triangle fa-4x mb-4 text-danger"></i>
                    <h4 class="fw-bold text-danger">Desafío: Trampas</h4>
                    <p class="text-secondary small">Preguntas capciosas diseñadas para confundir. Entrená tu atención al detalle.</p>
                </a>
            </div>
        </div>

        <?php 
        // ================= PANTALLA 2: SELECCIÓN DE MÓDULO =================
        elseif ($sec == 'modulos'): 
            $color = ($tipo == 'trampa') ? '#ef4444' : '#38bdf8';
            $titulo = ($tipo == 'trampa') ? 'Desafío: Trampas' : 'Práctica Estándar';
        ?>
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="?sec=menu" class="btn btn-outline-light rounded-pill px-4 fw-bold"><i class="fas fa-arrow-left me-2"></i>VOLVER AL HUB</a>
            <div class="text-end">
                <h3 class="fw-bold mb-0 text-white">Selecciona el Módulo</h3>
                <small class="text-uppercase tracking-widest fw-bold" style="color: <?php echo e($color); ?>;"><?php echo e($titulo); ?></small>
            </div>
        </nav>

        <div class="row g-4">
            <div class="col-12">
                <a href="?sec=practica&tipo=<?php echo e($tipo); ?>&mod=1" class="box-glass module-card w-100 text-start text-white border-0 py-4 text-decoration-none d-block">
                    <div class="d-flex align-items-center">
                        <div class="me-4" style="font-size: 3rem; color: var(--accent); opacity: 0.8;"><i class="fas fa-layer-group"></i></div>
                        <div>
                            <h3 class="fw-bold mb-1">Laboratorio de Práctica Nº 1</h3>
                            <p class="text-white-50 mb-0">Contiene los reactivos correspondientes al primer cuatrimestre.</p>
                        </div>
                        <div class="ms-auto"><i class="fas fa-chevron-right fs-4 text-white-50"></i></div>
                    </div>
                </a>
            </div>
            
            <div class="col-12">
                <div class="box-glass w-100 text-start text-white border-0 py-4" style="border-left: 5px solid #475569 !important; background: rgba(15, 23, 42, 0.4); opacity: 0.5;">
                    <div class="d-flex align-items-center">
                        <div class="me-4" style="font-size: 3rem; color: #475569;"><i class="fas fa-layer-group"></i></div>
                        <div>
                            <h3 class="fw-bold mb-1">Laboratorio de Práctica Nº 2</h3>
                            <p class="text-white-50 mb-0">Módulo bloqueado. Se habilitará en el segundo cuatrimestre.</p>
                        </div>
                        <div class="ms-auto"><i class="fas fa-lock fs-4 text-white-50"></i></div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="box-glass w-100 text-start text-white border-0 py-4" style="border-left: 5px solid #475569 !important; background: rgba(15, 23, 42, 0.4); opacity: 0.5;">
                    <div class="d-flex align-items-center">
                        <div class="me-4" style="font-size: 3rem; color: #475569;"><i class="fas fa-layer-group"></i></div>
                        <div>
                            <h3 class="fw-bold mb-1">Laboratorio de Práctica Nº 3</h3>
                            <p class="text-white-50 mb-0">Módulo bloqueado. Aún no disponible.</p>
                        </div>
                        <div class="ms-auto"><i class="fas fa-lock fs-4 text-white-50"></i></div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="box-glass w-100 text-start text-white border-0 py-4" style="border-left: 5px solid #475569 !important; background: rgba(15, 23, 42, 0.4); opacity: 0.5;">
                    <div class="d-flex align-items-center">
                        <div class="me-4" style="font-size: 3rem; color: #475569;"><i class="fas fa-layer-group"></i></div>
                        <div>
                            <h3 class="fw-bold mb-1">Laboratorio de Práctica Nº 4</h3>
                            <p class="text-white-50 mb-0">Módulo bloqueado. Aún no disponible.</p>
                        </div>
                        <div class="ms-auto"><i class="fas fa-lock fs-4 text-white-50"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <?php 
        // ================= PANTALLA 3: MODO ESTUDIO (TOMA LA TABLA DINÁMICA) =================
        elseif ($sec == 'practica'): 
            $is_trampa = ($tipo == 'trampa');
            $color = $is_trampa ? '#ef4444' : '#38bdf8'; 
            $titulo = $is_trampa ? 'Desafío Mental: Preguntas Trampa' : 'Entrenamiento Estándar: Multiple Choice';
            
            $stmt_practica = mysqli_prepare($conn, "SELECT id, tipo, tema, pregunta, metadata, respuesta_correcta, justificacion FROM $tabla_ejercicios WHERE tipo = ? ORDER BY RAND()");
            if (!$stmt_practica) { http_response_code(500); exit('Error interno.'); }
            mysqli_stmt_bind_param($stmt_practica, 's', $tipo);
            mysqli_stmt_execute($stmt_practica);
            $res = mysqli_stmt_get_result($stmt_practica);
            $hay_ejercicios = $res ? mysqli_num_rows($res) : 0;
        ?>
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="?sec=modulos&tipo=<?php echo e($tipo); ?>" class="btn btn-outline-light rounded-pill px-4 fw-bold"><i class="fas fa-arrow-left me-2"></i>VOLVER A MÓDULOS</a>
            <div class="text-end">
                <h3 class="fw-bold mb-0" style="color: <?php echo e($color); ?>;"><?php echo e($titulo); ?></h3>
                <small class="text-white text-uppercase tracking-widest fw-bold">Módulo <?php echo $mod; ?> // Feedback Instantáneo</small>
            </div>
        </nav>

        <?php if ($hay_ejercicios == 0): ?>
            <div class="box-glass text-center py-5">
                <i class="fas fa-exclamation-triangle text-warning display-1 mb-4"></i>
                <h3 class="fw-bold text-white">No hay reactivos cargados</h3>
                <p class="text-white-50 mt-2">No se encontraron preguntas de tipo <?php echo e($tipo); ?> para el Módulo <?php echo $mod; ?> en la base de datos.</p>
            </div>
        <?php else: ?>
            <?php $i = 1; while($p = mysqli_fetch_assoc($res)): ?>
                <div class="box-glass mb-4">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="badge" style="background: <?php echo e($color); ?>; color: #000;">NODO #<?php echo $i++; ?></span>
                        <small class="opacity-50 font-monospace border border-secondary px-2 rounded text-uppercase"><?php echo htmlspecialchars($p['tema']); ?></small>
                    </div>
                    <h5 class="fw-bold mb-4 lh-base text-white"><?php echo htmlspecialchars($p['pregunta']); ?></h5>
                    
                    <div class="row g-3 options-container">
                        <?php 
                            $opciones = explode(',', $p['metadata']); 
                            $opciones[] = $p['respuesta_correcta']; 
                            shuffle($opciones); 
                            foreach($opciones as $o): 
                                $o_clean = trim($o);
                                if(empty($o_clean)) continue;
                                $is_correct = ($o_clean === trim($p['respuesta_correcta'])) ? 'true' : 'false';
                        ?>
                        <div class="col-md-6">
                            <button type="button" class="btn btn-option w-100 text-start p-3 fw-bold" data-correct="<?php echo $is_correct; ?>" onclick="checkStudyAnswer(this, <?php echo $is_correct; ?>)">
                                <?php echo htmlspecialchars($o_clean); ?>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if(!empty($p['justificacion'])): ?>
                        <div class="justificacion-box mt-4 p-3 rounded d-none" style="background: rgba(168, 85, 247, 0.1); border-left: 4px solid var(--accent); transition: 0.5s;">
                            <h6 class="fw-bold mb-2" style="color: var(--accent);"><i class="fas fa-chalkboard-teacher me-2"></i>Explicación Académica</h6>
                            <p class="small text-white-50 mb-0 lh-base"><?php echo htmlspecialchars($p['justificacion']); ?></p>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endwhile; ?>
        <?php endif; ?>

        <script>
            function checkStudyAnswer(btn, isCorrect) {
                let container = btn.closest('.box-glass');
                let options = container.querySelector('.options-container');
                let justifBox = container.querySelector('.justificacion-box');

                let allBtns = options.querySelectorAll('.btn-option');
                allBtns.forEach(b => {
                    b.disabled = true;
                    if (b.dataset.correct === 'true') {
                        b.classList.remove('btn-option');
                        b.classList.add('bg-success', 'border-success', 'text-white');
                        b.innerHTML += '<i class="fas fa-check-circle float-end mt-1"></i>';
                    }
                });
                if (!isCorrect) {
                    btn.classList.remove('btn-option');
                    btn.classList.add('bg-danger', 'border-danger', 'text-white');
                    btn.innerHTML += '<i class="fas fa-times-circle float-end mt-1"></i>';
                }
                
                // Mostrar justificación si existe
                if (justifBox) {
                    justifBox.classList.remove('d-none');
                }
            }
        </script>

        <?php 
        // ================= PANTALLA 4: UML (INTACTA) =================
        elseif ($sec == 'uml'): ?>
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="?sec=menu" class="btn btn-outline-light rounded-pill px-4 fw-bold"><i class="fas fa-arrow-left me-2"></i>VOLVER AL HUB</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">Laboratorio de Modelado</h2>
                <small class="opacity-50 text-uppercase tracking-widest">Ciclo de Vida y Análisis Visual</small>
            </div>
        </nav>

        <div class="box-glass">
            <h4 class="fw-bold mb-4"><i class="fas fa-sync fa-spin-hover me-2 text-info"></i>Ciclo de Vida de Desarrollo (SDLC)</h4>
            <div class="row g-4">
                <div class="col-md-3"><div class="sdlc-card text-center d-flex flex-column justify-content-center" onclick="showInfo('ANALISIS')"><span class="step-number">1</span><i class="fas fa-search fa-2x mb-3 text-secondary"></i><div class="fw-bold">Análisis</div></div></div>
                <div class="col-md-3"><div class="sdlc-card text-center d-flex flex-column justify-content-center" onclick="showInfo('DISENO')"><span class="step-number">2</span><i class="fas fa-drafting-compass fa-2x mb-3" style="color: #38bdf8;"></i><div class="fw-bold" style="color: #38bdf8;">Diseño</div></div></div>
                <div class="col-md-3"><div class="sdlc-card text-center d-flex flex-column justify-content-center" onclick="showInfo('DESARROLLO')"><span class="step-number">3</span><i class="fas fa-code fa-2x mb-3 text-warning"></i><div class="fw-bold text-warning">Desarrollo</div></div></div>
                <div class="col-md-3"><div class="sdlc-card text-center d-flex flex-column justify-content-center" onclick="showInfo('PRUEBAS')"><span class="step-number">4</span><i class="fas fa-bug fa-2x mb-3 text-danger"></i><div class="fw-bold text-danger">Pruebas</div></div></div>
            </div>
        </div>

        <div class="box-glass">
            <h4 class="fw-bold mb-4"><i class="fas fa-sitemap me-2" style="color: #f43f5e;"></i>Taxonomía de Diagramas de Sistemas</h4>
            <p class="text-secondary mb-4">Más allá de los Casos de Uso, la Fase de Diseño utiliza distintos diagramas para representar la estructura (estática) y el comportamiento (dinámico) del software.</p>
            
            <div class="row g-3 justify-content-center">
                <div class="col-md-4">
                    <div class="sdlc-card text-center d-flex flex-column justify-content-center py-4" onclick="showInfo('CLASES')">
                        <i class="fas fa-cubes fa-3x mb-3" style="color: #c084fc;"></i>
                        <h6 class="fw-bold mb-1">D. de Clases</h6>
                        <small class="opacity-50">Estructura Estática</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="sdlc-card text-center d-flex flex-column justify-content-center py-4" onclick="showInfo('SECUENCIA')">
                        <i class="fas fa-stream fa-3x mb-3" style="color: #38bdf8;"></i>
                        <h6 class="fw-bold mb-1">D. de Secuencia</h6>
                        <small class="opacity-50">Interacción Temporal</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="sdlc-card text-center d-flex flex-column justify-content-center py-4" onclick="showInfo('ACTIVIDAD')">
                        <i class="fas fa-network-wired fa-3x mb-3 text-warning"></i>
                        <h6 class="fw-bold mb-1">D. de Actividad</h6>
                        <small class="opacity-50">Flujo de Procesos</small>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="sdlc-card text-center d-flex flex-column justify-content-center py-4" onclick="showInfo('DER')">
                        <i class="fas fa-database fa-3x mb-3 text-success"></i>
                        <h6 class="fw-bold mb-1">Diagrama E-R</h6>
                        <small class="opacity-50">Bases de Datos Relacionales</small>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="sdlc-card text-center d-flex flex-column justify-content-center py-4" onclick="showInfo('DESPLIEGUE')">
                        <i class="fas fa-server fa-3x mb-3 text-danger"></i>
                        <h6 class="fw-bold mb-1">D. de Despliegue</h6>
                        <small class="opacity-50">Hardware y Servidores</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-glass">
            <h4 class="fw-bold mb-4"><i class="fas fa-project-diagram me-2 text-warning"></i>Simulador de Casos de Uso (UML)</h4>
            <div class="uml-canvas">
                <div class="row align-items-center">
                    <div class="col-md-3 d-flex flex-column align-items-center justify-content-around h-100">
                        <div class="uml-actor text-secondary mb-5" onclick="showInfo('ACTOR1')"><i class="fas fa-street-view fa-4x mb-2"></i><div class="fw-bold small text-uppercase">Estudiante</div><div class="badge bg-secondary bg-opacity-25 mt-1">Actor Primario</div></div>
                        <div class="uml-actor text-info" onclick="showInfo('ACTOR2')"><i class="fas fa-user-tie fa-4x mb-2"></i><div class="fw-bold small text-uppercase">Bibliotecario</div><div class="badge bg-info bg-opacity-25 text-info mt-1">Actor Secundario</div></div>
                    </div>
                    <div class="col-md-3 text-center d-none d-md-block opacity-25"><i class="fas fa-long-arrow-alt-right fa-2x mb-5"></i><br><br><i class="fas fa-exchange-alt fa-2x"></i></div>
                    <div class="col-md-6 border-start border-secondary border-opacity-25 ps-lg-5">
                        <div class="text-center mb-3 fw-bold opacity-50 text-uppercase tracking-widest small">Límite del Sistema</div>
                        <div class="uml-usecase" onclick="showInfo('CU1')">Registrar Préstamo</div>
                        <div class="uml-usecase" onclick="showInfo('CU2')">Consultar Disponibilidad</div>
                        <div class="uml-usecase" onclick="showInfo('CU3')">Devolver Ejemplar</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="infoModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content"><div class="modal-header"><h5 class="modal-title fw-bold" id="modalTitle"></h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><div class="modal-body text-center p-4"><div id="modalVisual" class="mb-4 mt-2"></div><p id="modalDesc" class="text-secondary fs-6 px-2"></p></div></div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            const dicData = {
                'ANALISIS': { title: 'Fase 1: Análisis', desc: 'Recolección de requerimientos funcionales y no funcionales.', visual: '<i class="fas fa-search fa-4x text-secondary"></i>' },
                'DISENO': { title: 'Fase 2: Diseño', desc: 'Se crea la arquitectura del sistema mediante diagramas y bases de datos.', visual: '<i class="fas fa-drafting-compass fa-4x" style="color:#38bdf8;"></i>' },
                'DESARROLLO': { title: 'Fase 3: Desarrollo', desc: 'Traducción de los diagramas a código fuente.', visual: '<i class="fas fa-code fa-4x text-warning"></i>' },
                'PRUEBAS': { title: 'Fase 4: Pruebas', desc: 'Auditoría y control de calidad buscando vulnerabilidades.', visual: '<i class="fas fa-bug fa-4x text-danger"></i>' },
                'CLASES': { title: 'Diagrama de Clases (UML)', desc: 'Es el diagrama principal para la Programación Orientada a Objetos. Define las "Clases" del sistema, sus atributos internos y los métodos que pueden ejecutar. Muestra la estructura estática del software.', visual: '<i class="fas fa-cubes fa-4x" style="color:#c084fc;"></i>' },
                'SECUENCIA': { title: 'Diagrama de Secuencia (UML)', desc: 'Muestra cómo se comunican los objetos del sistema a lo largo del tiempo. Es fundamental para visualizar el intercambio de mensajes en operaciones complejas de red o bases de datos.', visual: '<i class="fas fa-stream fa-4x" style="color:#38bdf8;"></i>' },
                'ACTIVIDAD': { title: 'Diagrama de Actividad (UML)', desc: 'Un diagrama de flujo avanzado que muestra la secuencia de actividades en un proceso. Incluye decisiones, bifurcaciones y flujos paralelos de los usuarios o del sistema operativo.', visual: '<i class="fas fa-network-wired fa-4x text-warning"></i>' },
                'DER': { title: 'Diagrama Entidad-Relación (DER)', desc: 'Exclusivo para Bases de Datos. Modela las Tablas (Entidades), sus Columnas (Atributos) y las Claves Foráneas que relacionan la información entre sí. Garantiza la integridad de los datos.', visual: '<i class="fas fa-database fa-4x text-success"></i>' },
                'DESPLIEGUE': { title: 'Diagrama de Despliegue (UML)', desc: 'Modela la arquitectura física. Muestra los "Nodos" de hardware (como el servidor web Apache, la base de datos MariaDB o los routers) y cómo se conectan los artefactos de software en la vida real.', visual: '<i class="fas fa-server fa-4x text-danger"></i>' },
                'ACTOR1': { title: 'Actor Primario', desc: 'Entidad externa que inicia la interacción con el sistema.', visual: '<i class="fas fa-street-view fa-4x text-secondary"></i>' },
                'ACTOR2': { title: 'Actor Secundario', desc: 'Aquel que el sistema necesita para completar un caso de uso.', visual: '<i class="fas fa-user-tie fa-4x text-info"></i>' },
                'CU1': { title: 'Caso de Uso: Registrar Préstamo', desc: 'Modifica el estado del sistema y actualiza el stock.', visual: '<i class="fas fa-book-reader fa-4x" style="color:#38bdf8;"></i>' },
                'CU2': { title: 'Caso de Uso: Consultar', desc: 'Acción de solo lectura (Query).', visual: '<i class="fas fa-search-location fa-4x" style="color:#38bdf8;"></i>' },
                'CU3': { title: 'Caso de Uso: Devolver', desc: 'Revierte el estado del préstamo y suma al inventario.', visual: '<i class="fas fa-undo-alt fa-4x" style="color:#38bdf8;"></i>' }
            };
            let infoModal;
            document.addEventListener("DOMContentLoaded", () => { infoModal = new bootstrap.Modal(document.getElementById('infoModal')); });
            function showInfo(key) { document.getElementById('modalTitle').innerText = dicData[key].title; document.getElementById('modalDesc').innerText = dicData[key].desc; document.getElementById('modalVisual').innerHTML = dicData[key].visual; infoModal.show(); }
        </script>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = e => { if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode))) return false; };
    </script>
</body>
</html>