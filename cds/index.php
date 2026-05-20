<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();
$csrfToken = csrf_token();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="site.webmanifest">
    <meta name="theme-color" content="#020617">    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // Conceptos de Desarrollo de Software (CDS)</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-deep: #020617; 
            --glass-base: rgba(15, 23, 42, 0.65); 
            --glass-border: rgba(255, 255, 255, 0.08);
            --accent-yellow: #facc15; 
            --accent-blue: #3b82f6;
            --text-main: #f8fafc;
        }

        body { 
            background-color: var(--bg-deep); 
            color: var(--text-main); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(250, 204, 21, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(59, 130, 246, 0.05) 0%, transparent 40%);
            background-attachment: fixed;
        }

        /* SCROLLBARS */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(250, 204, 21, 0.3); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--accent-yellow); }

        /* NAVBAR */
        .navbar-main { 
            padding: 1rem 2rem; 
            border-bottom: 1px solid var(--glass-border); 
            background: rgba(2, 6, 23, 0.85); 
            backdrop-filter: blur(20px); 
            z-index: 1000; 
            position: sticky;
            top: 0;
        }

        /* ESTRUCTURA DASHBOARD */
        .dashboard-wrapper {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 25px;
            padding: 25px;
            max-width: 1920px;
            margin: 0 auto;
            align-items: start;
        }

        /* CAJAS GLASSMORPHISM */
        .box-glass { 
            background: var(--glass-base); 
            border: 1px solid var(--glass-border); 
            border-radius: 24px; 
            padding: 24px; 
            backdrop-filter: blur(16px); 
            box-shadow: 0 10px 40px rgba(0,0,0,0.2); 
            transition: all 0.3s ease; 
        }

        /* PANEL LATERAL (COMUNICACIÓN) */
        .panel-lateral { display: flex; flex-direction: column; gap: 20px; position: sticky; top: 100px; }
        
        .area-intel { height: 600px; display: flex; flex-direction: column; border-top: 4px solid var(--accent-yellow); }
        .feed-scroll { flex-grow: 1; overflow-y: auto; margin: 15px 0; scroll-behavior: smooth; padding-right: 5px; display: flex; flex-direction: column; gap: 10px; }
        
        .log-card { background: rgba(255, 255, 255, 0.03); border-radius: 12px 12px 12px 2px; padding: 12px 15px; font-size: 0.88rem; border-left: 3px solid var(--accent-yellow); }
        .log-user { color: var(--accent-yellow); font-weight: 800; font-size: 0.75rem; text-transform: uppercase; display: block; margin-bottom: 3px; letter-spacing: 0.5px;}

        .analyst-tag { display: inline-flex; align-items: center; background: rgba(255, 255, 255, 0.04); border-radius: 50px; padding: 6px 14px; margin: 4px; font-size: 0.75rem; border: 1px solid var(--glass-border); font-weight: 600; }
        .pulse-dot { height: 8px; width: 8px; border-radius: 50%; margin-right: 8px; }
        .dot-online { background: #22c55e; box-shadow: 0 0 10px #22c55e; }

        /* PANEL CENTRAL */
        .panel-central { display: flex; flex-direction: column; gap: 25px; }

        /* BUSCADOR */
        .search-cli { background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(250, 204, 21, 0.3); border-radius: 16px; padding: 18px 25px; display: flex; align-items: center; box-shadow: inset 0 2px 10px rgba(0,0,0,0.5); transition: 0.3s; }
        .search-cli:focus-within { border-color: var(--accent-yellow); box-shadow: 0 0 20px rgba(250, 204, 21, 0.15), inset 0 2px 10px rgba(0,0,0,0.5); }
        .search-cli input { background: transparent; border: none; color: white; width: 100%; outline: none; font-size: 1.1rem; }
        .search-cli input::placeholder { color: rgba(255,255,255,0.3); }

        /* GRILLA DE MÓDULOS */
        .section-title { font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: var(--text-main); display: flex; align-items: center; border-bottom: 1px solid var(--glass-border); padding-bottom: 15px; margin-bottom: 20px; font-size: 1.1rem; }
        .section-title i { color: var(--accent-yellow); margin-right: 12px; font-size: 1.3rem; }

        .modules-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 15px; }
        
        .cat-btn { background: rgba(255, 255, 255, 0.02); border: 1px solid var(--glass-border); border-radius: 20px; padding: 20px; text-decoration: none; color: white; display: flex; align-items: center; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); height: 100%; text-align: left; width: 100%; }
        .cat-btn:hover { background: rgba(250, 204, 21, 0.05); border-color: rgba(250, 204, 21, 0.5); transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .cat-icon { width: 50px; height: 50px; min-width: 50px; border-radius: 14px; background: rgba(250, 204, 21, 0.1); display: flex; align-items: center; justify-content: center; font-size: 1.4rem; color: var(--accent-yellow); margin-right: 15px; border: 1px solid rgba(250, 204, 21, 0.2); transition: 0.3s; }
        .cat-btn:hover .cat-icon { background: var(--accent-yellow); color: #000; transform: scale(1.05); }

        /* TERMINAL PHP MEJORADA Y ESPACIOSA */
        .ide-container { background: #0d1117; border: 1px solid #30363d; border-radius: 16px; overflow: hidden; box-shadow: 0 25px 50px rgba(0,0,0,0.6); display: flex; flex-direction: column; }
        
        .ide-header { background: #161b22; padding: 12px 20px; border-bottom: 1px solid #30363d; display: flex; justify-content: space-between; align-items: center; }
        .ide-dots span { display: inline-block; width: 12px; height: 12px; border-radius: 50%; margin-right: 6px; }
        .dot-red { background: #ff5f56; } .dot-yellow { background: #ffbd2e; } .dot-green { background: #27c93f; }
        .ide-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 0.85rem; color: #8b949e; font-weight: 600; letter-spacing: 0.5px; }
        
        .ide-body { position: relative; flex-grow: 1; }
        .ide-textarea { 
            width: 100%; background: #0d1117; color: #e6edf3; border: none; padding: 25px; 
            font-family: 'Fira Code', monospace; font-size: 1rem; line-height: 1.6; 
            outline: none; resize: vertical; min-height: 250px; tab-size: 4;
        }
        .ide-textarea::placeholder { color: #484f58; }
        .ide-textarea:focus { box-shadow: inset 0 0 0 1px rgba(250, 204, 21, 0.2); }

        .ide-footer { padding: 20px; background: #161b22; border-top: 1px solid #30363d; display: flex; gap: 20px; align-items: stretch; flex-wrap: wrap;}
        
        .run-btn { 
            background: var(--accent-yellow); color: #000; font-weight: 800; border: none; 
            padding: 15px 30px; border-radius: 12px; font-family: 'Plus Jakarta Sans', sans-serif; 
            letter-spacing: 1px; transition: 0.3s; display: flex; align-items: center; justify-content: center; flex: 0 0 auto;
        }
        .run-btn:hover { transform: scale(1.02); box-shadow: 0 0 20px rgba(250, 204, 21, 0.4); background: #fde047; }
        
        .console-output { 
            background: #010409; border: 1px solid #30363d; border-radius: 12px; padding: 15px; 
            font-family: 'Fira Code', monospace; font-size: 0.9rem; color: #3fb950; flex-grow: 1; 
            min-height: 80px; max-height: 200px; overflow-y: auto; width: 100%;
        }

        /* MODALES */
        .modal-glass { background: rgba(15, 23, 42, 0.98); border: 1px solid var(--accent-yellow); backdrop-filter: blur(25px); border-radius: 24px; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
        .accordion-button { background-color: rgba(255,255,255,0.02); color: white; font-weight: 600; padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .accordion-button:not(.collapsed) { background-color: rgba(250, 204, 21, 0.1); color: var(--accent-yellow); box-shadow: inset 0 -1px 0 rgba(250, 204, 21, 0.2); }
        .accordion-item { background-color: transparent; border: 1px solid var(--glass-border); margin-bottom: 10px; border-radius: 16px !important; overflow: hidden; }
        .accordion-button::after { filter: invert(1); }
        .code-box { background: #0d1117; border: 1px solid #30363d; padding: 20px; border-radius: 12px; font-family: 'Fira Code', monospace; color: #a5b4fc; font-size: 0.9rem; line-height: 1.5; }

        @media (max-width: 1024px) { 
            .dashboard-wrapper { grid-template-columns: 1fr; } 
            .panel-lateral { position: relative; top: 0; }
            .area-intel { height: 500px; }
            .ide-footer { flex-direction: column; }
            .run-btn { width: 100%; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-main">
        <div class="container-fluid px-lg-3">
            <a href="../index.php" class="navbar-brand fw-bold text-white fs-4 d-flex align-items-center mb-2 mb-lg-0 text-decoration-none">
                <div class="p-2 rounded-3 me-3 border border-opacity-25 d-flex align-items-center justify-content-center" style="background: rgba(250, 204, 21, 0.1); border-color: var(--accent-yellow);">
                    <i class="fas fa-code-branch" style="color: var(--accent-yellow);"></i>
                </div>
                CyberLab<span class="fw-light opacity-50 ms-2">CDS</span>
            </a>
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-4 py-2 me-3 fw-bold d-flex align-items-center transition" data-bs-toggle="modal" data-bs-target="#modalDonar" style="box-shadow: 0 0 15px rgba(250, 204, 21, 0.15);">
                    <i class="fas fa-rocket me-2"></i>APOYAR PROYECTO
                </button>

                <a href="../index.php" class="btn btn-sm btn-outline-light rounded-pill px-3 me-2 fw-bold"><i class="fas fa-th-large me-2"></i>Portal</a>
                <?php if($_SESSION['rol'] == 'admin'): ?>
                    <a href="admin.php" class="btn btn-sm btn-warning rounded-pill px-3 me-3 fw-bold shadow-sm text-dark">ADMIN</a>
                <?php endif; ?>
                
                <div class="d-flex align-items-center ms-2 ps-3 border-start border-secondary border-opacity-25">
                    <div class="text-end me-3 d-none d-sm-block">
                        <div class="fw-bold small lh-1"><?php echo htmlspecialchars($_SESSION['nombre']); ?></div>
                        <div style="font-size: 0.65rem; color: var(--accent-yellow); text-transform: uppercase; font-weight: 800; letter-spacing: 1px; margin-top: 2px;">Analista Online</div>
                    </div>
                    <a href="../logout.php" class="text-danger opacity-75 hover-opacity-100 transition" title="Desconectar"><i class="fas fa-power-off fs-5"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <div class="dashboard-wrapper">
        
        <aside class="panel-lateral">
            
            <div class="box-glass p-3">
                <h6 class="fw-bold text-uppercase small text-secondary mb-3"><i class="fas fa-users-rectangle me-2"></i>Devs Online</h6>
                <div id="activeAnalysts" class="d-flex flex-wrap m-0"></div>
            </div>

            <div class="box-glass area-intel">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary border-opacity-25 pb-3">
                    <h6 class="fw-bold text-uppercase small text-white mb-0">
                        <i class="fas fa-terminal text-warning me-2"></i>Chat Soporte
                    </h6>
                </div>
                
                <div class="feed-scroll" id="intelFeed"></div>
                
                <form id="intelForm" class="mt-auto pt-3 border-top border-secondary border-opacity-25">
                    <div class="input-group">
                        <input type="text" id="intelInput" class="form-control bg-dark bg-opacity-50 border-secondary text-white shadow-none" placeholder="Enviar mensaje..." autocomplete="off">
                        <button class="btn btn-warning px-3" type="submit"><i class="fas fa-paper-plane text-dark"></i></button>
                    </div>
                </form>
            </div>
        </aside>

        <main class="panel-central">
            
            <div class="box-glass p-0 overflow-hidden">
                <div class="search-cli">
                    <span class="me-3 fw-bold" style="font-family: 'Fira Code', monospace; color: var(--accent-yellow);">php></span>
                    <form action="buscar.php" method="GET" class="w-100 m-0">
                        <input type="text" name="query" placeholder="Buscar Algoritmos, Lógica GET/POST, Resoluciones..." required autocomplete="off">
                    </form>
                    <i class="fas fa-search fs-5 ms-3 opacity-50 text-white"></i>
                </div>
            </div>

            <div class="ide-container">
                <div class="ide-header">
                    <div class="ide-dots">
                        <span class="dot-red"></span><span class="dot-yellow"></span><span class="dot-green"></span>
                    </div>
                    <div class="ide-title"><i class="fab fa-php me-2 text-info"></i>sandbox.php - CyberLab IDE</div>
                    <div class="text-white-50 small"><i class="fas fa-code"></i></div>
                </div>
                
                <div class="ide-body">
                    <textarea id="phpCode" class="ide-textarea" spellcheck="false" placeholder="<?php
// Escribí tu lógica PHP acá para practicar
// Recordá usar sintaxis válida para simular el output.

$saludo = '¡Hola mundo desde CyberLab!';
echo $saludo;
?>"></textarea>
                </div>
                
                <div class="ide-footer">
                    <button class="run-btn" onclick="ejecutarPHP()">
                        <i class="fas fa-play me-2"></i> EJECUTAR CÓDIGO
                    </button>
                    <div class="console-output" id="phpOutput">
                        <span class="opacity-50" style="color: #8b949e;">// El resultado de tu script aparecerá aquí (usa 'echo')</span><br>Esperando ejecución...
                    </div>
                </div>
            </div>

            <div class="box-glass">
                <h4 class="section-title"><i class="fas fa-book"></i> Módulos de Estudio</h4>
                <div class="modules-grid">
                    <a href="algoritmos.php" class="cat-btn">
                        <div class="cat-icon"><i class="fas fa-project-diagram"></i></div>
                        <div><h6 class="fw-bold mb-1">Lógica y Algoritmos</h6><p class="small text-secondary mb-0">Estructuras y flujos.</p></div>
                    </a>
                    <a href="sintaxis.php" class="cat-btn">
                        <div class="cat-icon"><i class="fab fa-php"></i></div>
                        <div><h6 class="fw-bold mb-1">Sintaxis PHP</h6><p class="small text-secondary mb-0">Variables en RAM.</p></div>
                    </a>
                    <a href="control.php" class="cat-btn">
                        <div class="cat-icon"><i class="fas fa-code-merge"></i></div>
                        <div><h6 class="fw-bold mb-1">Estructuras Control</h6><p class="small text-secondary mb-0">If-Else y Bucles.</p></div>
                    </a>
                    <a href="formularios.php" class="cat-btn" style="border-color: rgba(59, 130, 246, 0.3);">
                        <div class="cat-icon text-info" style="background: rgba(59, 130, 246, 0.1);"><i class="fas fa-server"></i></div>
                        <div><h6 class="fw-bold mb-1 text-info">Protocolos y Forms</h6><p class="small text-secondary mb-0">GET vs POST en PHP.</p></div>
                    </a>
                    <a href="devsecops.php" class="cat-btn" style="border-color: rgba(239, 68, 68, 0.3);">
                        <div class="cat-icon text-danger" style="background: rgba(239, 68, 68, 0.1);"><i class="fas fa-user-shield"></i></div>
                        <div><h6 class="fw-bold mb-1 text-danger">Seguridad DevSecOps</h6><p class="small text-secondary mb-0">Auditoría y Políticas.</p></div>
                    </a>
                    <a href="foro.php" class="cat-btn" style="border-color: rgba(168, 85, 247, 0.3);">
                        <div class="cat-icon" style="color: #a855f7; background: rgba(168, 85, 247, 0.1);"><i class="fas fa-comments"></i></div>
                        <div><h6 class="fw-bold mb-1" style="color: #a855f7;">Foro y Debates</h6><p class="small text-secondary mb-0">Discusión y consultas.</p></div>
                    </a>

                    <a href="tutorial_html.php" class="cat-btn" style="border-color: rgba(249, 115, 22, 0.3);">
    <div class="cat-icon text-white" style="background: rgba(249, 115, 22, 0.8);"><i class="fab fa-html5"></i></div>
    <div>
        <h6 class="fw-bold mb-1" style="color: #f97316;">HTML Desde Cero</h6>
        <p class="small text-secondary mb-0">Ruta de aprendizaje frontend.</p>
    </div>
</a>

<a href="tutorial_php.php" class="cat-btn" style="border-color: rgba(139, 92, 246, 0.3);">
    <div class="cat-icon text-white" style="background: rgba(139, 92, 246, 0.8);"><i class="fab fa-php"></i></div>
    <div>
        <h6 class="fw-bold mb-1" style="color: #8b5cf6;">PHP Desde Cero</h6>
        <p class="small text-secondary mb-0">Ruta de aprendizaje backend.</p>
    </div>
</a>
<a href="guia_php.php" class="cat-btn" style="border: 1px solid rgba(56, 189, 248, 0.5); background: rgba(56, 189, 248, 0.05);">
    <div class="cat-icon" style="background: rgba(56, 189, 248, 0.2);"><i class="fas fa-code"></i></div>
    <div>
        <h6 class="mb-1 fw-bold text-info">GUIA TP 3</h6>
        <p class="small text-white-50 mb-0">Tutorial interactivo y zona de práctica desde cero.</p>
    </div>
</a>
                </div>
            </div>

            <div class="box-glass">
                <h4 class="section-title"><i class="fas fa-star"></i> Recursos Premium & Labs</h4>
                <div class="modules-grid">
                    <button class="cat-btn w-100 text-start" data-bs-toggle="modal" data-bs-target="#modalGlosario" style="background: rgba(59, 130, 246, 0.05); border-color: rgba(59, 130, 246, 0.3);">
                        <div class="cat-icon text-info" style="background: rgba(59, 130, 246, 0.15);"><i class="fas fa-code"></i></div>
                        <div><h6 class="fw-bold text-info mb-1">Diccionario PHP</h6><p class="small text-white-50 mb-0">Sintaxis y arrays.</p></div>
                    </button>
                    
                    <button class="cat-btn w-100 text-start" data-bs-toggle="modal" data-bs-target="#modalResumen" style="background: rgba(239, 68, 68, 0.05); border-color: rgba(239, 68, 68, 0.3);">
                        <div class="cat-icon text-danger" style="background: rgba(239, 68, 68, 0.15);"><i class="fab fa-youtube"></i></div>
                        <div><h6 class="fw-bold text-danger mb-1">Masterclass (05/06)</h6><p class="small text-white-50 mb-0">TP Entradas, Sessions.</p></div>
                    </button>
                    
                    <button class="cat-btn w-100 text-start" data-bs-toggle="modal" data-bs-target="#modalTP3" style="background: rgba(34, 197, 94, 0.05); border-color: rgba(34, 197, 94, 0.3);">
                        <div class="cat-icon text-success" style="background: rgba(34, 197, 94, 0.15);"><i class="fas fa-shield-virus"></i></div>
                        <div><h6 class="fw-bold text-success mb-1">TP3 IDS Auditoría</h6><p class="small text-white-50 mb-0">Políticas de Seguridad.</p></div>
                    </button>
                    <a href="ejercicios.php" class="cat-btn" style="background: rgba(16, 185, 129, 0.05); border-color: rgba(16, 185, 129, 0.3);">
                        <div class="cat-icon text-success" style="background: rgba(16, 185, 129, 0.15);"><i class="fas fa-laptop-code"></i></div>
                        <div><h6 class="fw-bold text-success mb-1">Laboratorio de Código</h6><p class="small text-white-50 mb-0">Prácticas PHP y SQLi.</p></div>
                    </a>


                    <a href="parciales.php" class="cat-btn" style="background: rgba(250, 204, 21, 0.05); border-color: rgba(250, 204, 21, 0.3);">
                        <div class="cat-icon" style="background: rgba(250, 204, 21, 0.2);"><i class="fas fa-vial-circle-check"></i></div>
                        <div><h6 class="fw-bold text-warning mb-1">Simulador Parciales</h6><p class="small text-white-50 mb-0">Rendí pruebas técnicas.</p></div>
                    </a>
                </div>
            </div>

        </main>
    </div>

    <div class="modal fade" id="modalDonar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-glass">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="fas fa-rocket text-warning me-2"></i>Apoyar al Proyecto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center pb-5 pt-4">
                    <p class="text-white-50 small mb-4 px-3">Si el CyberLab te ayudó a estudiar, podés invitarnos un café. ¡Todo suma!</p>
                    <div class="bg-white p-3 rounded-4 d-inline-block mb-3" style="border: 4px solid var(--accent-yellow); box-shadow: 0 10px 25px rgba(250, 204, 21, 0.2);">
                        <img src="../img/qr_donacion.png" alt="QR" width="180" height="180">
                    </div>
                    <div class="text-white mt-2">
                        <span class="opacity-50 small text-uppercase tracking-widest">Alias:</span><br>
                        <span class="fw-bold fs-4 user-select-all" style="font-family: 'Fira Code', monospace; color: var(--accent-yellow);">cyberlab.mp</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalGlosario" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-glass border-info">
                <div class="modal-header border-bottom border-secondary border-opacity-25 p-4">
                    <h4 class="fw-bold text-info mb-0"><i class="fas fa-book-open me-3"></i>Diccionario PHP Expandido</h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-transparent">
                    <p class="text-white-50 mb-4">Guía de referencia rápida para programar desde cero. Seleccioná el módulo que necesites repasar:</p>
                    
                    <div class="accordion" id="accordionPHP">
                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#phpBasic">1. Sintaxis Básica y Variables</button></h2>
                            <div id="phpBasic" class="accordion-collapse collapse show" data-bs-parent="#accordionPHP">
                                <div class="accordion-body">
                                    <ul class="list-group list-group-flush bg-transparent">
                                        <li class="list-group-item bg-transparent text-white border-secondary border-opacity-25"><code class="text-warning fs-6">&lt;?php ... ?&gt;</code> - <strong>Etiquetas:</strong> Todo lo que esté adentro es procesado por el servidor.</li>
                                        <li class="list-group-item bg-transparent text-white border-secondary border-opacity-25"><code class="text-warning fs-6">$</code> - <strong>Variables:</strong> Inician con este símbolo. Ej: <code>$total = 50000;</code>.</li>
                                        <li class="list-group-item bg-transparent text-white border-secondary border-opacity-25"><code class="text-warning fs-6">echo</code> - <strong>Salida:</strong> Imprime texto o variables en pantalla.</li>
                                        <li class="list-group-item bg-transparent text-white border-0"><code class="text-warning fs-6">.</code> (Punto) - <strong>Concatenación:</strong> Une cadenas y variables.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#phpControl">2. Arrays y Bucles (Ciclos)</button></h2>
                            <div id="phpControl" class="accordion-collapse collapse" data-bs-parent="#accordionPHP">
                                <div class="accordion-body">
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <h6 class="text-info fw-bold">Arrays (Arreglos)</h6>
                                            <div class="code-box">$usuarios = ["Dario", "Facundo", "Diego"];<br>echo $usuarios[0]; <span class="opacity-50">// Imprime "Dario"</span></div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-info fw-bold">Bucle Foreach</h6>
                                            <div class="code-box">foreach ($usuarios as $user) {<br>&nbsp;&nbsp;echo "&lt;li&gt;" . $user . "&lt;/li&gt;";<br>}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#phpForms">3. Formularios, Sessions y Seguridad</button></h2>
                            <div id="phpForms" class="accordion-collapse collapse" data-bs-parent="#accordionPHP">
                                <div class="accordion-body">
                                    <ul class="list-group list-group-flush bg-transparent">
                                        <li class="list-group-item bg-transparent text-white border-secondary border-opacity-25"><code class="text-warning fs-6">$_POST['name']</code> - Recibe datos ocultos de formularios.</li>
                                        <li class="list-group-item bg-transparent text-white border-secondary border-opacity-25"><code class="text-warning fs-6">isset()</code> - Verifica si una variable fue enviada y no es nula.</li>
                                        <li class="list-group-item bg-transparent text-white border-secondary border-opacity-25"><code class="text-warning fs-6">session_start()</code> - Habilita guardar datos en <code>$_SESSION</code>.</li>
                                        <li class="list-group-item bg-transparent text-white border-0"><code class="text-warning fs-6">htmlspecialchars()</code> - Sanitiza inputs del usuario para evitar ataques XSS.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#phpTables">4. Ejemplo Real: Armar una Tabla HTML</button></h2>
                            <div id="phpTables" class="accordion-collapse collapse" data-bs-parent="#accordionPHP">
                                <div class="accordion-body">
                                    <div class="code-box text-start">
                                        &lt;table border="1"&gt;<br>
                                        &nbsp;&nbsp;&lt;tr&gt; &lt;th&gt;ID&lt;/th&gt; &lt;th&gt;Nombre&lt;/th&gt; &lt;/tr&gt;<br><br>
                                        &nbsp;&nbsp;<span class="text-warning">&lt;?php foreach ($lista_usuarios as $user): ?&gt;</span><br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;&lt;tr&gt;<br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&lt;td&gt;<span class="text-warning">&lt;?php echo $user['id']; ?&gt;</span>&lt;/td&gt;<br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&lt;td&gt;<span class="text-warning">&lt;?php echo htmlspecialchars($user['nombre']); ?&gt;</span>&lt;/td&gt;<br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;&lt;/tr&gt;<br>
                                        &nbsp;&nbsp;<span class="text-warning">&lt;?php endforeach; ?&gt;</span><br><br>
                                        &lt;/table&gt;
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalResumen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-glass border-danger">
                <div class="modal-header border-bottom border-secondary border-opacity-25 p-4">
                    <h4 class="fw-bold text-danger mb-0"><i class="fab fa-youtube me-3"></i>Apuntes Masterclass (05/06)</h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-5">
                    <div class="row g-5">
                        <div class="col-md-6">
                            <h5 class="text-warning fw-bold border-bottom border-warning pb-3 mb-4"><i class="fas fa-server me-2"></i>1. Formularios (GET vs POST)</h5>
                            <p class="text-white-75 small">Para enviar datos desde HTML a PHP: <code>&lt;form action="procesar.php" method="..."&gt;</code>.</p>
                            <ul class="text-white-50 small mt-3 lh-lg">
                                <li><strong>ACTION y NAME:</strong> Action define a qué archivo van los datos. Cada input requiere un name.</li>
                                <li><strong>GET:</strong> Envía parámetros en la URL (ej: <code>?q=busqueda</code>).</li>
                                <li><strong>POST:</strong> Oculta los datos en el cuerpo de la petición.</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-warning fw-bold border-bottom border-warning pb-3 mb-4"><i class="fas fa-database me-2"></i>2. Persistencia</h5>
                            <ul class="text-white-50 small mt-3 lh-lg">
                                <li><strong>Cookies:</strong> Locales en el navegador. Vulnerables. Se borran con tiempo pasado: <code>time() - 3600</code>.</li>
                                <li><strong>Sessions:</strong> En el Servidor. Muy seguras. Iniciar con <code>session_start();</code>.</li>
                            </ul>
                        </div>
                        
                        <div class="col-12">
                            <h5 class="text-success fw-bold border-bottom border-success pb-3 mb-4"><i class="fas fa-ticket-alt me-2"></i>3. Lógica TP Integrador (Tickets)</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="small text-info font-monospace mt-3">
                                        <li>Costo Campo = 50.000</li>
                                        <li>Costo VIP = 100.000</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <div class="code-box text-success">
                                        $neto = $precio / 1.21;<br>
                                        $iva = $precio - $neto;<br>
                                        $subtotal = $precio * $cantidad;<br>
                                        $fee = $subtotal * 0.05; // 5% cargo<br>
                                        $total_final = $subtotal + $fee;
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTP3" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content modal-glass border-success">
                <div class="modal-header border-bottom border-secondary border-opacity-25 p-4">
                    <h4 class="fw-bold text-success mb-0"><i class="fas fa-shield-virus me-3"></i>Auditoría de Políticas de Seguridad (TP3)</h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-4 border border-secondary border-opacity-50 rounded-4 h-100" style="background: rgba(0,0,0,0.3);">
                                <h5 class="text-danger fw-bold"><i class="fas fa-key me-2"></i>1. Gestión de Accesos</h5>
                                <p class="small text-white-50 mt-3 mb-1"><strong>Riesgos:</strong> Passwords débiles, sin MFA, permisos excesivos (no hay "Mínimo Privilegio").</p>
                                <p class="small text-success mb-0"><strong>Solución:</strong> Bloquear palabras comunes, obligar MFA, revocar permisos al egreso.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 border border-secondary border-opacity-50 rounded-4 h-100" style="background: rgba(0,0,0,0.3);">
                                <h5 class="text-info fw-bold"><i class="fas fa-mobile-alt me-2"></i>2. Dispositivos (BYOD)</h5>
                                <p class="small text-white-50 mt-3 mb-1"><strong>Riesgos:</strong> Equipos sin Antivirus, redes públicas, sin cifrado local.</p>
                                <p class="small text-success mb-0"><strong>Solución:</strong> Antivirus forzoso, SO parcheado, cifrado de disco y VPN.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 border border-secondary border-opacity-50 rounded-4 h-100" style="background: rgba(0,0,0,0.3);">
                                <h5 class="text-warning fw-bold"><i class="fas fa-server me-2"></i>3. Infraestructura</h5>
                                <p class="small text-white-50 mt-3 mb-1"><strong>Riesgos:</strong> Backups locales sin cifrar. Red sin segmentar y sin firewall.</p>
                                <p class="small text-success mb-0"><strong>Solución:</strong> Regla 3-2-1, cifrado fuerte, Firewall perimetral y VLANs.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 border border-secondary border-opacity-50 rounded-4 h-100" style="background: rgba(0,0,0,0.3);">
                                <h5 class="fw-bold" style="color: #a855f7;"><i class="fas fa-building-shield me-2"></i>4. Seguridad Física</h5>
                                <p class="small text-white-50 mt-3 mb-1"><strong>Riesgos:</strong> Muebles inflamables, falta de sensores de calor, CCTV inoperante.</p>
                                <p class="small text-success mb-0"><strong>Solución:</strong> Biometría, racks metálicos, extintores de gases limpios.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const CYBERLAB_CSRF_TOKEN = <?php echo json_encode($csrfToken, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        // Terminal Mock Mejorada para procesar variables dinámicamente y matemáticas sin eval()
        function ejecutarPHP() {
            const code = document.getElementById('phpCode').value;
            const out = document.getElementById('phpOutput');
            let output = '<span class="opacity-50" style="color: #8b949e;">// Output consola</span><br>';
            
            try {
                let variables = {};
                const lineas = code.split('\n');

                // Calculadora segura: resuelve matemáticas simples sin usar la función bloqueada 'eval()'
                const calcularSeguro = (expr) => {
                    const match = expr.match(/^\s*(-?\d+(?:\.\d+)?)\s*([\+\-\*\/])\s*(-?\d+(?:\.\d+)?)\s*$/);
                    if (match) {
                        const num1 = parseFloat(match[1]);
                        const op = match[2];
                        const num2 = parseFloat(match[3]);
                        if (op === '+') return num1 + num2;
                        if (op === '-') return num1 - num2;
                        if (op === '*') return num1 * num2;
                        if (op === '/') return num1 / num2;
                    }
                    if (!isNaN(expr.trim())) return parseFloat(expr.trim());
                    return expr;
                };

                // 1. Escanear variables
                lineas.forEach(linea => {
                    const matchAsignacion = linea.match(/\$(\w+)\s*=\s*([^;]+);/);
                    if (matchAsignacion) {
                        let nombre = matchAsignacion[1];
                        let valor = matchAsignacion[2].trim();
                        
                        // Reemplazamos las variables en la expresión por sus números reales
                        valor = valor.replace(/\$(\w+)/g, (m, v) => variables[v] !== undefined ? variables[v] : 0);
                        
                        // Calculamos el resultado de forma segura
                        let resultado = calcularSeguro(valor);
                        variables[nombre] = typeof resultado === 'number' ? resultado : valor.replace(/['"]/g, '');
                    }
                });

                // 2. Procesar el 'echo'
                if(code.includes('echo')) {
                    const matches = code.match(/echo\s+[^;]+;/g);
                    if(matches) {
                        matches.forEach(m => {
                            let str = m.replace('echo', '').replace(';', '').trim();
                            str = str.replace(/\$(\w+)/g, (match, v) => variables[v] !== undefined ? variables[v] : match);
                            str = str.replace(/['"]/g, '').replace(/\s*\.\s*/g, ' ').replace(/\s+/g, ' ').trim();
                            output += `> ${str}<br>`;
                        });
                    }
                } else {
                    output += '<span style="color: #8b949e;">> Ejecución finalizada. Sin salida (echo).</span>';
                }
                out.innerHTML = output;
                out.scrollTop = out.scrollHeight;
            } catch(e) {
                out.innerHTML = '<span style="color: #ff5f56;">> Error sintáctico en la simulación.</span>';
            }
        }

        // Simulación de red y chat
        function escapeHTML(s) {
            return String(s ?? '').replace(/[&<>'"]/g, t => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[t]));
        }

        function syncNetwork() {
            fetch('../api_usuarios.php')
                .then(r => r.json())
                .then(data => {
                    let output = '';
                    (data.usuarios || []).forEach(u => {
                        output += `<div class="analyst-tag"><span class="pulse-dot dot-online"></span>${escapeHTML(u.nombre)}</div>`;
                    });
                    document.getElementById('activeAnalysts').innerHTML = output || '<span class="small opacity-50">Sin conexión local.</span>';
                })
                .catch(() => {});
        }

        async function syncFeed() {
            try {
                const r = await fetch('../chat_api.php?action=read&materia=cds');
                const msgs = await r.json();
                let html = '';
                msgs.forEach(m => {
                    let safeNombre = m.nombre.replace(/[&<>'"]/g, '');
                    let safeMensaje = m.mensaje.replace(/[&<>'"]/g, '');
                    html += `<div class="log-card"><span class="log-user">${safeNombre} // </span><span class="text-white opacity-75">${safeMensaje}</span></div>`;
                });
                const feed = document.getElementById('intelFeed');
                const isScrolledToBottom = feed.scrollHeight - feed.clientHeight <= feed.scrollTop + 10;
                
                feed.innerHTML = html;
                
                if (isScrolledToBottom) {
                    feed.scrollTop = feed.scrollHeight;
                }
            } catch(e) {}
        }

        document.getElementById('intelForm').onsubmit = async (e) => {
            e.preventDefault();
            const input = document.getElementById('intelInput');
            const msg = input.value;
            if(!msg.trim()) return;
            input.disabled = true;
            
            const fd = new FormData();
            fd.append('mensaje', msg);
            fd.append('csrf_token', CYBERLAB_CSRF_TOKEN);
            await fetch('../chat_api.php?action=send&materia=cds', { method: 'POST', body: fd });
            
            input.value = '';
            input.disabled = false;
            input.focus();
            
            await syncFeed();
            const feed = document.getElementById('intelFeed');
            feed.scrollTop = feed.scrollHeight;
        };

        setInterval(syncNetwork, 5000);
        setInterval(syncFeed, 2000);
        syncNetwork(); syncFeed();

        // Seguridades Frontend
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = (e) => {
            if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode)) || (e.ctrlKey && e.keyCode == 85)) return false;
        };
    </script>
</body>
</html>