<?php
// CONEXIÓN Y SEGURIDAD ORIGINAL (Mantenida intacta)
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();
$csrfToken = csrf_token(); 


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab // IDS Learning Platform</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* VARIABLES Y ESTILOS BASE */
        :root {
            --bg-deep: #020617; 
            --glass-base: rgba(15, 23, 42, 0.65); 
            --glass-border: rgba(255, 255, 255, 0.08);
            --accent-purple: #a855f7;
            --accent-green: #10b981;
            --text-main: #f8fafc;
        }

        body { 
            background-color: var(--bg-deep); 
            color: var(--text-main); 
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(168, 85, 247, 0.06) 0%, transparent 40%),
                radial-gradient(circle at 85% 30%, rgba(59, 130, 246, 0.05) 0%, transparent 40%);
            background-attachment: fixed;
        }

        /* Scrollbar Personalizado */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-thumb { background: rgba(168, 85, 247, 0.4); border-radius: 10px; }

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
            position: relative; 
        }

        /* PANEL LATERAL (COMUNICACIÓN) */
        .panel-lateral { display: flex; flex-direction: column; gap: 20px; position: sticky; top: 100px; }
        
        .area-intel { height: 600px; display: flex; flex-direction: column; border-top: 4px solid var(--accent-purple); background: linear-gradient(180deg, rgba(15, 20, 40, 0.8), rgba(2, 6, 15, 0.95)); }
        .feed-scroll { flex-grow: 1; overflow-y: auto; margin: 15px 0; scroll-behavior: smooth; padding-right: 5px; }
        
        .log-card { 
            background: linear-gradient(90deg, rgba(255,255,255,0.04), rgba(255,255,255,0.01)); 
            border-left: 3px solid var(--accent-purple);
            border-radius: 8px 12px 12px 8px; 
            padding: 12px 16px; 
            margin-bottom: 12px; 
            font-size: 0.88rem; 
        }
        .log-user { color: var(--accent-purple); font-weight: 800; font-size: 0.75rem; text-transform: uppercase; display: block; margin-bottom: 4px; letter-spacing: 0.5px;}

        /* MENCIONES Y ESTADOS */
        .mention { color: var(--accent-purple); background: rgba(168, 85, 247, 0.15); padding: 2px 6px; border-radius: 6px; font-weight: bold; border: 1px solid rgba(168, 85, 247, 0.3); }
        .analyst-tag { display: inline-flex; align-items: center; background: rgba(255, 255, 255, 0.04); border-radius: 50px; padding: 6px 14px; margin: 4px; font-size: 0.75rem; border: 1px solid var(--glass-border); font-weight: 600; }
        .pulse-dot { height: 8px; width: 8px; border-radius: 50%; margin-right: 8px; }
        .dot-online { background: var(--accent-green); box-shadow: 0 0 10px var(--accent-green); }

        #intelInput { background: rgba(0, 0, 0, 0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; border-radius: 12px 0 0 12px; color: #fff; padding: 12px 20px;}
        #intelInput:focus { border-color: var(--accent-purple) !important; box-shadow: 0 0 15px rgba(168, 85, 247, 0.2); }
        #intelForm .btn { border-radius: 0 12px 12px 0; padding: 0 20px; background: var(--accent-purple) !important; color: #fff; border: none; }

        /* PANEL CENTRAL */
        .panel-central { display: flex; flex-direction: column; gap: 25px; }

        /* BUSCADOR */
        .search-cli { 
            background: rgba(0, 0, 0, 0.3); 
            border: 1px solid rgba(168, 85, 247, 0.3); 
            border-radius: 16px; 
            padding: 18px 25px; 
            display: flex; align-items: center; 
            box-shadow: inset 0 2px 10px rgba(0,0,0,0.5); transition: 0.3s;
        }
        .search-cli:focus-within { border-color: var(--accent-purple); box-shadow: 0 0 20px rgba(168, 85, 247, 0.15), inset 0 2px 10px rgba(0,0,0,0.5); }
        .search-cli input { background: transparent; border: none; color: white; width: 100%; outline: none; font-size: 1.1rem; }
        .search-cli input::placeholder { color: rgba(255,255,255,0.3); }

        /* GRILLA DE MÓDULOS */
        .modules-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        
        .cat-btn { 
            background: rgba(255, 255, 255, 0.02); 
            border: 1px solid var(--glass-border); 
            border-radius: 20px; 
            padding: 20px; 
            text-decoration: none; 
            color: white; 
            display: flex; 
            align-items: center; 
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            height: 100%; 
        }
        .cat-btn:hover { 
            background: rgba(168, 85, 247, 0.05); 
            border-color: rgba(168, 85, 247, 0.5); 
            transform: translateY(-3px); 
            box-shadow: 0 10px 25px rgba(0,0,0,0.2); 
        }
        .cat-icon { 
            width: 55px; height: 55px; min-width: 55px; 
            border-radius: 16px; 
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.15), rgba(59, 130, 246, 0.15)); 
            display: flex; align-items: center; justify-content: center; 
            font-size: 1.5rem; color: var(--accent-purple); 
            margin-right: 18px; border: 1px solid rgba(168, 85, 247, 0.2); 
        }
        
        .highlight-biblio { border: 1px dashed rgba(168, 85, 247, 0.4); background: rgba(168, 85, 247, 0.03); grid-column: 1 / -1; }

        /* SECCIÓN: MODELOS Y RESÚMENES (Niveles) */
        .ids-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 15px; }
        .level-card { 
            background: rgba(10, 15, 30, 0.6); border-radius: 20px; padding: 25px; 
            transition: .35s ease; display: flex; flex-direction: column;
        }
        .level-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.4); }
        .level-card.green { border: 1px solid rgba(16, 185, 129, 0.3); }
        .level-card.yellow { border: 1px solid rgba(234, 179, 8, 0.3); }
        .level-card.red { border: 1px solid rgba(239, 68, 68, 0.3); }

        .level-header { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
        .level-icon { width: 55px; height: 55px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .green .level-icon { background: rgba(16, 185, 129, 0.15); color: #34d399; }
        .yellow .level-icon { background: rgba(234, 179, 8, 0.15); color: #facc15; }
        .red .level-icon { background: rgba(239, 68, 68, 0.15); color: #fb7185; }
        
        .level-title { font-size: 1.4rem; font-weight: 800; }
        .level-list { padding-left: 20px; color: rgba(255,255,255,.7); line-height: 1.8; flex-grow: 1; font-size: 0.9rem;}
        
        .ids-buttons { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 20px; }
        .btn-ids { padding: 10px; border-radius: 12px; font-weight: 600; font-size: 0.85rem; transition: .25s ease; }

        /* SECCIÓN: SIMULADORES */
        .sim-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 15px; }
        .sim-card { 
            padding: 24px; border-radius: 20px; 
            background: linear-gradient(145deg, rgba(15, 20, 45, 0.6), rgba(4, 8, 24, 0.8)); 
            border: 1px solid rgba(168, 85, 247, 0.2); transition: .3s ease; 
            display: flex; flex-direction: column;
        }
        .sim-card:hover { transform: translateY(-4px); border-color: var(--accent-purple); box-shadow: 0 10px 25px rgba(168, 85, 247, 0.15); }
        .sim-icon { font-size: 2rem; margin-bottom: 15px; color: var(--accent-purple); }
        .sim-title { font-size: 1.2rem; font-weight: 800; margin-bottom: 10px; }
        .sim-text { color: rgba(255,255,255,.6); flex-grow: 1; font-size: 0.9rem; margin-bottom: 20px; }

        .tip-box { margin-top: 20px; padding: 20px; border-radius: 16px; border: 1px solid rgba(59, 130, 246, 0.3); background: rgba(59, 130, 246, 0.05); }

        /* ESTILOS INTERNOS DE LOS MODALES (Intactos del original) */
        .sim-question-card { background: rgba(255,255,255,0.02); border: 1px solid var(--glass-border); border-radius: 16px; padding: 20px; margin-bottom: 20px; }
        .sim-textarea { background: rgba(0,0,0,0.3) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: #fff !important; border-radius: 12px; }
        .sim-textarea:focus { box-shadow: 0 0 0 0.25rem rgba(168, 85, 247, 0.25) !important; border-color: var(--accent-purple) !important; }
        .ans-box { background: rgba(16, 185, 129, 0.1); border-left: 4px solid var(--accent-green); padding: 15px; border-radius: 0 12px 12px 0; }
        .term-box { background: #000; color: #0f0; font-family: 'Fira Code', monospace; padding: 20px; border-radius: 12px; height: 350px; overflow-y: auto; font-size: 0.95rem; }
        .term-cursor::after { content: '█'; animation: blink 1s step-start infinite; }
        @keyframes blink { 50% { opacity: 0; } }

        @media (max-width: 1024px) { 
            .dashboard-wrapper { grid-template-columns: 1fr; } 
            .panel-lateral { position: relative; top: 0; }
            .area-intel { height: 500px; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-main">
        <div class="container-fluid px-lg-3">
            <a href="../index.php" class="navbar-brand fw-bold text-white fs-4 d-flex align-items-center mb-2 mb-lg-0 text-decoration-none">
                <div class="p-2 rounded-3 me-3 border border-opacity-25 d-flex align-items-center justify-content-center" style="background: rgba(168, 85, 247, 0.1); border-color: var(--accent-purple);">
                    <i class="fas fa-sitemap" style="color: var(--accent-purple);"></i>
                </div>
                CyberLab<span class="fw-light opacity-50 ms-2">Learning Platform</span>
            </a>
            <div class="d-flex align-items-center">
                <div class="text-end me-4 pe-4 border-end border-secondary border-opacity-25 d-none d-md-block">
                    <div class="small fw-bold text-white-50">Prof. Mara Misto Macias</div>
                    <div style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; color: var(--accent-purple);">Sistemas de Información</div>
                </div>
                
                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-4 py-2 me-3 fw-bold d-flex align-items-center transition" data-bs-toggle="modal" data-bs-target="#modalDonar">
                    <i class="fas fa-hand-holding-heart me-2"></i>DONAR
                </button>

                <a href="../index.php" class="btn btn-sm btn-outline-light rounded-pill px-3 me-2 fw-bold"><i class="fas fa-th-large me-2"></i>Portal</a>
                <?php if($_SESSION['rol'] == 'admin'): ?>
                    <a href="admin.php" class="btn btn-sm text-dark rounded-pill px-3 me-3 fw-bold shadow-sm" style="background: var(--accent-purple);">ADMIN</a>
                <?php endif; ?>
                
                <div class="d-flex align-items-center ms-2 ps-3 border-start border-secondary border-opacity-25">
                    <span class="text-white-50 small me-3 fw-bold d-none d-sm-block"><?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                    <a href="../logout.php" class="text-danger opacity-75 hover-opacity-100 transition" title="Desconectar"><i class="fas fa-power-off fs-5"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <?php
    $materiales_db = [];
    try {
        $res_db = @mysqli_query($conn, "SELECT nivel, tipo, titulo, contenido FROM materiales_estudio");
        if($res_db) {
            while ($row = mysqli_fetch_assoc($res_db)) {
                $key = $row['tipo'] . $row['nivel'];
                $materiales_db[$key] = [ 'titulo' => $row['titulo'], 'texto'  => $row['contenido'] ];
            }
        }
    } catch (Exception $e) {}
    ?>

    <div class="dashboard-wrapper">
        
        <aside class="panel-lateral">
            <div class="box-glass area-intel">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary border-opacity-25 pb-3">
                    <h6 class="fw-bold text-uppercase small text-white mb-0">
                        <i class="fas fa-satellite-dish me-2" style="color: var(--accent-purple);"></i>Red IDS
                    </h6>
                    <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-25 rounded-pill" style="font-size: 0.65rem;">EN LÍNEA</span>
                </div>
                
                <div class="feed-scroll" id="intelFeed"></div>
                
                <form id="intelForm" class="mt-auto pt-3">
                    <div class="input-group">
                        <input type="text" id="intelInput" class="form-control shadow-none" placeholder="Reportar evento..." autocomplete="off">
                        <button class="btn fw-bold" type="submit" title="Enviar"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </form>
            </div>

            <div class="box-glass">
                <h6 class="fw-bold text-uppercase small text-secondary mb-3"><i class="fas fa-users-viewfinder me-2"></i>Estado de Red IDS</h6>
                <div id="activeAnalysts" class="d-flex flex-wrap m-0"></div>
            </div>
        </aside>

        <main class="panel-central">
            
            <div class="box-glass p-0 overflow-hidden">
                <div class="search-cli">
                    <span class="me-3 fw-bold" style="font-family: 'Fira Code', monospace; color: var(--accent-purple);">sys></span>
                    <form action="buscar.php" method="GET" class="w-100 m-0">
                        <input type="text" name="query" placeholder="Buscar Hardware, SDLC, Modelo OSI..." required autocomplete="off">
                    </form>
                    <i class="fas fa-search fs-5 ms-3 opacity-50 text-white"></i>
                </div>
            </div>

            <div class="modules-grid">
                <a href="arquitectura.php" class="cat-btn">
                    <div class="cat-icon"><i class="fas fa-layer-group"></i></div>
                    <div><h6 class="mb-1 fw-bold text-white">Arquitectura</h6><p class="small text-secondary mb-0">Hardware y SDLC.</p></div>
                </a>
                
                <a href="leyes.php" class="cat-btn">
                    <div class="cat-icon"><i class="fas fa-scale-balanced"></i></div>
                    <div><h6 class="mb-1 fw-bold text-white">Marco Legal e ISO</h6><p class="small text-secondary mb-0">Leyes y Normas.</p></div>
                </a>

                <a href="ejercicios.php" class="cat-btn">
                    <div class="cat-icon"><i class="fas fa-diagram-project"></i></div>
                    <div><h6 class="mb-1 fw-bold text-white">Lab de Datos</h6><p class="small text-secondary mb-0">SQL y NoSQL.</p></div>
                </a>
                
                <a href="redes.php" class="cat-btn">
                    <div class="cat-icon"><i class="fas fa-network-wired"></i></div>
                    <div><h6 class="mb-1 fw-bold text-white">Nodos y Redes</h6><p class="small text-secondary mb-0">OSI y TCP/IP.</p></div>
                </a>

                <a href="parciales.php" class="cat-btn" style="border-color: rgba(168, 85, 247, 0.4);">
                    <div class="cat-icon" style="background: var(--accent-purple); color: white;"><i class="fas fa-laptop-code"></i></div>
                    <div><h6 class="mb-1 fw-bold text-white">Simulador Práctico</h6><p class="small text-white-50 mb-0">Evaluaciones ISC.</p></div>
                </a>

                <a href="mis_notas.php" class="cat-btn">
                    <div class="cat-icon" style="background: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.3);"><i class="fas fa-award text-warning"></i></div>
                    <div><h6 class="mb-1 fw-bold text-warning">Ranking Notas</h6><p class="small text-secondary mb-0">Promedios.</p></div>
                </a>
                <a href="foro.php" class="cat-btn" style="border-color: rgba(168, 85, 247, 0.3);">
                        <div class="cat-icon" style="color: #a855f7; background: rgba(168, 85, 247, 0.1);"><i class="fas fa-comments"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #a855f7;">Foro y Debates</h6>
                            <p class="small text-secondary mb-0">Discusión y consultas.</p>
                        </div>
                    </a>

                <a href="biblioteca.php" class="cat-btn highlight-biblio">
                    <div class="cat-icon"><i class="fas fa-file-pdf"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold" style="color: var(--accent-purple);">Biblioteca y Videoteca Oficial</h6>
                        <p class="small text-secondary mb-0">Descarga todos los apuntes provistos por la cátedra.</p>
                    </div>
                </a>
            </div>

            <div class="box-glass mt-2">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary border-opacity-25 pb-3">
                    <div>
                        <h5 class="fw-bold text-white mb-1"><i class="fa-solid fa-layer-group me-2" style="color: var(--accent-purple);"></i>Modelos y Resúmenes Teóricos</h5>
                        <p class="text-white-50 small mb-0">Material de estudio y resoluciones interactivas sincronizadas.</p>
                    </div>
                </div>

                <div class="ids-grid">
                    <div class="level-card green">
                        <div class="level-header">
                            <div class="level-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                            <div><div class="level-title">Nivel 1</div><span class="badge bg-success bg-opacity-25 text-success border border-success">Fácil</span></div>
                        </div>
                        <ul class="level-list">
                            <li>Sistemas de Información</li><li>Hardware (Buses y CPU)</li><li>Amenazas y Malware</li><li>Cloud Computing</li>
                        </ul>
                        <div class="ids-buttons mt-auto">
                            <button class="btn btn-outline-success btn-ids" onclick="openIntelligentModal('modelo1')"><i class="fa-solid fa-file-lines me-1"></i> Modelo</button>
                            <button class="btn btn-success btn-ids" onclick="openIntelligentModal('resumen1')"><i class="fa-solid fa-book me-1"></i> Resumen</button>
                        </div>
                    </div>

                    <div class="level-card yellow">
                        <div class="level-header">
                            <div class="level-icon"><i class="fa-solid fa-sitemap"></i></div>
                            <div><div class="level-title">Nivel 2</div><span class="badge bg-warning bg-opacity-25 text-warning border border-warning">Intermedio</span></div>
                        </div>
                        <ul class="level-list">
                            <li>Tríada CID</li><li>SDLC Completo</li><li>Topologías Anillo/Árbol</li><li>Bases de Datos Relacionales</li>
                        </ul>
                        <div class="ids-buttons mt-auto">
                            <button class="btn btn-outline-warning btn-ids" onclick="openIntelligentModal('modelo2')"><i class="fa-solid fa-file-lines me-1"></i> Modelo</button>
                            <button class="btn btn-warning btn-ids" onclick="openIntelligentModal('resumen2')"><i class="fa-solid fa-book me-1"></i> Resumen</button>
                        </div>
                    </div>

                    <div class="level-card red">
                        <div class="level-header">
                            <div class="level-icon"><i class="fa-solid fa-shield-halved"></i></div>
                            <div><div class="level-title">Nivel 3</div><span class="badge bg-danger bg-opacity-25 text-danger border border-danger">Difícil</span></div>
                        </div>
                        <ul class="level-list">
                            <li>Normalización y SQL</li><li>IPv4, IPv6 y Handshake</li><li>MFA Autenticación</li><li>BD NoSQL</li>
                        </ul>
                        <div class="ids-buttons mt-auto">
                            <button class="btn btn-outline-danger btn-ids" onclick="openIntelligentModal('modelo3')"><i class="fa-solid fa-file-lines me-1"></i> Modelo</button>
                            <button class="btn btn-danger btn-ids" onclick="openIntelligentModal('resumen3')"><i class="fa-solid fa-book me-1"></i> Resumen</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box-glass mt-2">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-secondary border-opacity-25 pb-3">
                    <div>
                        <h5 class="fw-bold text-white mb-1"><i class="fa-solid fa-microscope me-2 text-info"></i>Laboratorio Práctico IDS</h5>
                        <p class="text-white-50 small mb-0">Entornos virtuales de ejecución y análisis en tiempo real.</p>
                    </div>
                </div>

                <div class="sim-grid">
                    <div class="sim-card">
                        <div class="sim-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                        <div class="sim-title">Escaneo de Puertos</div>
                        <div class="sim-text">Simula un escaneo Nmap para detectar servicios.</div>
                        <button class="btn w-100 mt-auto fw-bold text-white" style="background: var(--accent-purple); border-radius: 12px;" onclick="runSimulator('puertos')">Abrir Terminal</button>
                    </div>
                    <div class="sim-card">
                        <div class="sim-icon"><i class="fa-solid fa-shield"></i></div>
                        <div class="sim-title">Detección IDS</div>
                        <div class="sim-text">Analiza eventos sospechosos en el panel de control.</div>
                        <button class="btn w-100 mt-auto fw-bold text-white" style="background: var(--accent-purple); border-radius: 12px;" onclick="runSimulator('ids')">Abrir Terminal</button>
                    </div>
                    <div class="sim-card">
                        <div class="sim-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <div class="sim-title">Tráfico de Red</div>
                        <div class="sim-text">Inspecciona paquetes desde interfaces internas.</div>
                        <button class="btn w-100 mt-auto fw-bold text-white" style="background: var(--accent-purple); border-radius: 12px;" onclick="runSimulator('trafico')">Abrir Terminal</button>
                    </div>
                    <div class="sim-card">
                        <div class="sim-icon"><i class="fa-solid fa-bug"></i></div>
                        <div class="sim-title">SQL Injection</div>
                        <div class="sim-text">Bypass de panel mediante la alteración de comandos.</div>
                        <button class="btn w-100 mt-auto fw-bold text-white" style="background: var(--accent-purple); border-radius: 12px;" onclick="runSimulator('sql')">Abrir Terminal</button>
                    </div>
                    <div class="sim-card">
                        <div class="sim-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div class="sim-title">Phishing Sim</div>
                        <div class="sim-text">Identifica intentos de ingeniería social y suplantación.</div>
                        <button class="btn w-100 mt-auto fw-bold text-white" style="background: var(--accent-purple); border-radius: 12px;" onclick="runSimulator('phishing')">Abrir Terminal</button>
                    </div>
                    <div class="sim-card">
                        <div class="sim-icon"><i class="fa-solid fa-lock"></i></div>
                        <div class="sim-title">Fuerza Bruta</div>
                        <div class="sim-text">Audita un servicio SSH mediante ataque de diccionario.</div>
                        <button class="btn w-100 mt-auto fw-bold text-white" style="background: var(--accent-purple); border-radius: 12px;" onclick="runSimulator('fuerza')">Abrir Terminal</button>
                    </div>
                </div>

                <div class="tip-box d-flex align-items-center gap-3">
                    <i class="fa-solid fa-lightbulb fa-2x text-info"></i>
                    <div>
                        <h6 class="mb-1 fw-bold text-white">Tips para fundamentar respuestas</h6>
                        <p class="mb-0 text-white-50 small">Usar estructuras del tipo “Porque…”, conectar conceptos con objetivos y citar ejemplos concretos.</p>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <div class="modal fade" id="materialModalPro" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content text-white" style="background: rgba(10, 15, 40, 0.98); border: 1px solid var(--accent-purple); border-radius: 20px; backdrop-filter: blur(15px); box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
                <div class="modal-header border-secondary border-opacity-25 pb-3">
                    <h4 class="modal-title fw-bold" id="mModalTitle" style="color: var(--accent-purple);"></h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="clearSimIntervals()"></button>
                </div>
                <div class="modal-body p-4" id="mModalBody"></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDonar" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background: rgba(15, 23, 42, 0.95); border: 1px solid var(--accent-purple); border-radius: 24px; box-shadow: 0 25px 50px rgba(0,0,0,0.5);">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="fas fa-rocket text-warning me-2"></i>Apoyar al Proyecto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center pb-5 pt-4">
                    <p class="text-white-50 small mb-4 px-3">Si el CyberLab te ayudó a estudiar o te salvó las papas en un parcial, podés invitarnos un café para mantener los servidores activos. ¡Todo suma!</p>
                    <div class="bg-white p-3 rounded-4 d-inline-block mb-3" style="border: 4px solid var(--accent-purple); box-shadow: 0 10px 25px rgba(168, 85, 247, 0.2);">
                        <img src="../img/qr_donacion.png" alt="QR" width="180">
                    </div>
                    <div class="text-white mt-2">
                        <span class="opacity-50 small text-uppercase tracking-widest">O transferí al Alias:</span><br>
                        <span class="fw-bold fs-4 user-select-all" style="font-family: 'Fira Code', monospace; color: var(--accent-purple);">cyberlab.mp</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const CYBERLAB_CSRF_TOKEN = <?php echo json_encode($csrfToken, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        const idsData = {
            1: {
                title: "Nivel 1: Inicial",
                resumen: `
                    <div class="mb-4"><h5 class="text-success fw-bold border-bottom border-secondary pb-2"><i class="fa-solid fa-server me-2"></i>1. Sistemas de Información (SI)</h5><p class="text-white-50">Un conjunto de componentes interrelacionados que trabajan juntos para recolectar, procesar, almacenar y distribuir información para apoyar la toma de decisiones y el control en una organización.</p><ul class="text-white-50"><li><b>Los 6 Componentes:</b> Hardware, Software, Redes, Personas, Procesos y Datos.</li></ul></div>
                    <div class="mb-4"><h5 class="text-success fw-bold border-bottom border-secondary pb-2"><i class="fa-solid fa-database me-2"></i>2. Dato vs. Información</h5><p class="text-white-50">El <b>Dato</b> es un hecho crudo, sin contexto. La <b>Información</b> es el resultado de procesar esos datos, dándoles contexto, relevancia y propósito.</p></div>
                    <div class="mb-4"><h5 class="text-success fw-bold border-bottom border-secondary pb-2"><i class="fa-solid fa-microchip me-2"></i>3. Hardware y Software Avanzado</h5><ul class="text-white-50"><li><b>CPU:</b> Contiene la <i>Unidad de Control</i> y la <i>ALU</i>.</li><li><b>Buses:</b> <i>North Bridge</i> (alta velocidad) y <i>South Bridge</i> (periféricos).</li><li><b>Tipos de Software:</b> <i>Sistema</i> (S.O.) vs <i>Aplicación</i>.</li></ul></div>
                    <div class="mb-4"><h5 class="text-success fw-bold border-bottom border-secondary pb-2"><i class="fa-solid fa-virus me-2"></i>4. Amenazas</h5><ul class="text-white-50 mb-0"><li><b>Ransomware:</b> Encripta datos y exige rescate.</li><li><b>Phishing:</b> Envío de correos falsos para robar credenciales.</li></ul></div>
                `,
                simulador: [
                    { q: "Defina técnicamente qué es un Sistema de Información (SI).", a: "Componentes interrelacionados que almacenan, procesan y distribuyen información para la toma de decisiones. Los 6 componentes son: hardware, software, procesos, personas, datos y redes.", tip: "Justificar indicando que su propósito apoya el control y toma de decisiones." },
                    { q: "Nombre los componentes internos principales de una PC y la función de la Unidad de Control.", a: "Placa madre, CPU, RAM y SSD. La Unidad de Control coordina el movimiento de los datos.", tip: "Es el director de orquesta de la CPU." },
                    { q: "¿Qué función cumplen los buses North Bridge y South Bridge?", a: "North Bridge conecta componentes de alta velocidad (RAM, GPU). South Bridge gestiona los periféricos (USB, Ethernet).", tip: "North=Alta velocidad, South=Periféricos." }
                ]
            },
            2: {
                title: "Nivel 2: Intermedio",
                resumen: `
                    <div class="mb-4"><h5 class="text-warning fw-bold border-bottom border-secondary pb-2"><i class="fa-solid fa-shield-halved me-2"></i>1. La Tríada CID</h5><ul class="text-white-50"><li><b>Confidencialidad:</b> Solo acceden autorizados.</li><li><b>Integridad:</b> No se altera sin permiso.</li><li><b>Disponibilidad:</b> Funcionan cuando se necesitan.</li></ul></div>
                    <div class="mb-4"><h5 class="text-warning fw-bold border-bottom border-secondary pb-2"><i class="fa-solid fa-code-branch me-2"></i>2. SDLC (Ciclo de Vida)</h5><p class="text-white-50">Fases: Análisis preliminar, Requerimientos, Diseño, Programación, Pruebas, Implementación, Mantenimiento.</p></div>
                    <div class="mb-4"><h5 class="text-warning fw-bold border-bottom border-secondary pb-2"><i class="fa-solid fa-network-wired me-2"></i>3. Topologías</h5><ul class="text-white-50"><li><b>Estrella:</b> Nodo central, fácil de instalar.</li><li><b>Malla:</b> Alta fiabilidad, costosa.</li><li><b>Anillo/Árbol:</b> Circular y jerárquico.</li></ul></div>
                `,
                simulador: [
                    { q: "Pilares de la seguridad de la información. Ejemplo de amenaza a la 'Disponibilidad'.", a: "Confidencialidad, Integridad y Disponibilidad. Ejemplo: Ataque DDoS que bloquea el acceso legítimo.", tip: "Disponibilidad garantiza el acceso 24/7." },
                    { q: "¿Por qué es crítica la etapa de 'Análisis de Requerimientos'?", a: "Define exactamente qué debe hacer el software antes de gastar recursos.", tip: "Los errores aquí son los más costosos de corregir después." },
                    { q: "Compare la topología en 'Estrella' con la 'Malla'.", a: "Estrella es económica pero si falla el nodo central cae todo. Malla es muy fiable pero elevadísimo costo.", tip: "Evaluar siempre presupuesto vs necesidad de disponibilidad." }
                ]
            },
            3: {
                title: "Nivel 3: Difícil",
                resumen: `
                    <div class="mb-4"><h5 class="text-danger fw-bold border-bottom border-secondary pb-2"><i class="fa-solid fa-table me-2"></i>1. Relacional vs NoSQL</h5><ul class="text-white-50"><li><b>Normalización (SQL):</b> Elimina redundancia separando entidades (DDL/DML).</li><li><b>NoSQL:</b> Para datos no estructurados y escalabilidad horizontal (JSON).</li></ul></div>
                    <div class="mb-4"><h5 class="text-danger fw-bold border-bottom border-secondary pb-2"><i class="fa-solid fa-fingerprint me-2"></i>2. Autenticación Fuerte (MFA)</h5><p class="text-white-50">Combina al menos dos: Algo que Sabes, Algo que Tienes, Algo que Eres.</p></div>
                    <div class="mb-4"><h5 class="text-danger fw-bold border-bottom border-secondary pb-2"><i class="fa-solid fa-globe me-2"></i>3. Protocolos (TCP/IP)</h5><ul class="text-white-50 mb-0"><li><b>IPv4 vs IPv6:</b> Migración por falta de IPs. IPv6 ofrece 128 bits y seguridad nativa.</li><li><b>TCP Handshake:</b> SYN -> SYN-ACK -> ACK.</li></ul></div>
                `,
                simulador: [
                    { q: "¿En qué consiste la 'Normalización'? Distinga DDL y DML.", a: "Evita redundancia separando en tablas conectadas por llaves. DDL (CREATE) define estructura, DML (INSERT) manipula datos.", tip: "Protege la integridad al borrar/actualizar." },
                    { q: "¿Qué se considera MFA? Dé un ejemplo fuerte.", a: "Combinar dos categorías distintas. Ej: Huella dactilar (Ser) + PIN (Saber).", tip: "Dos contraseñas distintas no es MFA." },
                    { q: "Compare IPv4 con IPv6.", a: "IPv4 (32 bits) se agotó. IPv6 (128 bits) tiene direcciones ilimitadas, autoconfiguración y encriptación nativa.", tip: "El IoT aceleró la extinción de IPv4." }
                ]
            }
        };

        let activeSimIntervals = [];

        function clearSimIntervals() {
            activeSimIntervals.forEach(clearInterval);
            activeSimIntervals = [];
        }

        function openIntelligentModal(key) {
            clearSimIntervals();
            if(key.includes('resumen')) {
                let nivel = key.replace('resumen', '');
                renderResumen(nivel);
            } else if (key.includes('modelo')) {
                let nivel = key.replace('modelo', '');
                renderSimulador(nivel);
            }
        }

        function renderResumen(nivel) {
            const data = idsData[nivel];
            document.getElementById('mModalTitle').innerHTML = `<i class="fa-solid fa-book-open me-2"></i>Resumen Oficial // ${data.title}`;
            document.getElementById('mModalBody').innerHTML = data.resumen;
            new bootstrap.Modal(document.getElementById('materialModalPro')).show();
        }

        function renderSimulador(nivel) {
            const data = idsData[nivel];
            document.getElementById('mModalTitle').innerHTML = `<i class="fa-solid fa-laptop-code me-2"></i>Simulador de Parcial // ${data.title}`;
            let html = `<div class="alert border-0 mb-4" style="background: rgba(168, 85, 247, 0.15); color: #d8b4fe; border-radius: 12px;"><i class="fa-solid fa-circle-info me-2"></i> <b>Modo Evaluación:</b> Lee la consigna, redacta tu respuesta y verificá la resolución.</div>`;
            data.simulador.forEach((item, index) => {
                html += `<div class="sim-question-card"><h5 class="mb-3" style="font-size: 1.15rem; color: #f8fafc;"><span class="badge bg-primary me-2">Pregunta ${index + 1}</span> ${item.q}</h5><textarea class="form-control sim-textarea mb-3 shadow-none" rows="3" placeholder="Redacta tu fundamentación aquí..."></textarea><button class="btn btn-sm btn-outline-info rounded-pill fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#ans_${nivel}_${index}"><i class="fa-solid fa-eye me-1"></i> Verificar Resolución</button><div class="collapse mt-3" id="ans_${nivel}_${index}"><div class="ans-box"><h6 class="text-success fw-bold mb-2">Respuesta Esperada:</h6><p class="mb-2" style="color: rgba(255,255,255,0.8);">${item.a}</p>${item.tip ? `<hr class="border-secondary border-opacity-50 my-2"><small class="text-info"><i class="fa-solid fa-lightbulb me-1"></i> <b>Tip para el parcial:</b> ${item.tip}</small>` : ''}</div></div></div>`;
            });
            document.getElementById('mModalBody').innerHTML = html;
            new bootstrap.Modal(document.getElementById('materialModalPro')).show();
        }

        window.simFunctions = {
            checkSql: function() {
                let u = document.getElementById('sqlUser').value;
                let p = document.getElementById('sqlPass').value;
                let c = document.getElementById('sqlConsole');
                c.innerHTML += `<br>> Ejecutando: <span class="text-warning">SELECT * FROM admin WHERE user = '${u}' AND pass = '${p}'</span><br>`;
                c.scrollTop = c.scrollHeight;
                setTimeout(() => {
                    if(u.includes("' OR '1'='1") || p.includes("' OR '1'='1")) {
                        c.innerHTML += `> <span class="text-danger fw-bold">¡VULNERABILIDAD EXPLOTADA (BYPASS)!</span><br>> Evaluando: TRUE = TRUE.<br>> Acceso de Administrador Concedido.<span class="term-cursor"></span><br>`;
                        document.getElementById('sqlApp').innerHTML = `<div class="alert alert-success mt-4 fw-bold"><i class="fa-solid fa-unlock-keyhole me-2"></i>Acceso al Panel Central logrado mediante inyección SQL.</div>`;
                    } else { c.innerHTML += `> <span class="text-secondary">Error: Credenciales inválidas. Acceso denegado.</span><span class="term-cursor"></span><br>`; }
                    c.scrollTop = c.scrollHeight;
                }, 800);
            },
            checkPhishing: function(isSafe) {
                let r = document.getElementById('phishResult');
                if(isSafe) { r.innerHTML = `<div class="alert alert-danger fw-bold"><i class="fa-solid fa-triangle-exclamation me-2"></i>¡INCORRECTO! Acabas de entregar tus credenciales. Fíjate en el remitente y enlace sospechoso.</div>`; } 
                else { r.innerHTML = `<div class="alert alert-success fw-bold"><i class="fa-solid fa-shield-check me-2"></i>¡CORRECTO! Identificaste el engaño de ingeniería social.</div>`; }
            }
        };

        function runSimulator(type) {
            clearSimIntervals();
            let title = "", html = "", postRender = null;

            if(type === 'puertos') {
                title = "Escaneo de Puertos (Nmap)";
                html = `<div class="term-box" id="term-puertos">root@cyberlab:~# nmap -sV target.server.local<br><br></div>`;
                postRender = () => {
                    const logs = ["Starting Nmap 7.92 ( https://nmap.org )", "Host is up (0.0012s latency).", "Not shown: 996 closed tcp ports", "PORT     STATE SERVICE VERSION", "22/tcp   open  ssh     OpenSSH 8.2p1", "80/tcp   open  http    Apache httpd 2.4.41", "443/tcp  open  ssl/http Apache httpd", "3306/tcp open  mysql   MySQL 5.7.33", `<br>Nmap done: 1 IP address scanned in 2.14 seconds.<span class="term-cursor"></span>`];
                    let i = 0, term = document.getElementById('term-puertos');
                    let int = setInterval(() => {
                        if(i < logs.length) { term.innerHTML += logs[i] + "<br>"; term.scrollTop = term.scrollHeight; i++; }
                        else { clearInterval(int); }
                    }, 600);
                    activeSimIntervals.push(int);
                };
            } 
            else if(type === 'ids') {
                title = "Dashboard Detección IDS (Snort)";
                html = `<div class="bg-dark p-3 rounded" style="max-height: 400px; overflow-y: auto;"><table class="table table-dark table-hover ids-table font-monospace" style="font-size: 0.85rem;"><thead><tr><th>Timestamp</th><th>Protocolo</th><th>Origen -> Destino</th><th>Estado</th></tr></thead><tbody id="idsBody"></tbody></table></div>`;
                postRender = () => {
                    let tbody = document.getElementById('idsBody');
                    let count = 0;
                    let int = setInterval(() => {
                        let isAttack = (count === 4 || count === 8);
                        let tr = document.createElement('tr');
                        tr.innerHTML = `<td>${new Date().toLocaleTimeString()}</td><td>${isAttack ? 'TCP' : (Math.random()>0.5?'TCP':'UDP')}</td><td>192.168.1.${Math.floor(Math.random()*255)} -> 10.0.0.5</td><td>${isAttack ? '<span class="badge bg-danger">ALERTA: Posible DoS</span>' : '<span class="text-success">Normal</span>'}</td>`;
                        tbody.prepend(tr);
                        if(tbody.children.length > 8) tbody.lastChild.remove();
                        count++;
                        if(count > 15) clearInterval(int);
                    }, 1000);
                    activeSimIntervals.push(int);
                };
            }
            else if(type === 'trafico') {
                title = "Análisis de Tráfico de Red";
                html = `<div class="term-box" id="term-trafico">Capturando paquetes en eth0...<br></div>`;
                postRender = () => {
                    let term = document.getElementById('term-trafico');
                    let int = setInterval(() => {
                        let t = new Date().toISOString().substring(11,23);
                        let len = Math.floor(Math.random()*1500 + 40);
                        term.innerHTML += `[${t}] IP 10.0.0.${Math.floor(Math.random()*50)} > 8.8.8.8: ICMP echo request, length ${len}<br>`;
                        term.scrollTop = term.scrollHeight;
                    }, 400);
                    activeSimIntervals.push(int);
                };
            }
            else if(type === 'sql') {
                title = "Laboratorio SQL Injection";
                html = `<div class="row"><div class="col-md-5" id="sqlApp"><div class="card bg-dark border-secondary p-4"><h5 class="text-white mb-3">Login Sistema Resto</h5><input type="text" id="sqlUser" class="form-control mb-2 bg-dark text-white border-secondary" placeholder="Usuario"><input type="password" id="sqlPass" class="form-control mb-3 bg-dark text-white border-secondary" placeholder="Contraseña"><button class="btn w-100 fw-bold text-white" style="background: var(--accent-purple);" onclick="window.simFunctions.checkSql()">INGRESAR</button></div><small class="text-white-50 mt-3 d-block"><i class="fa-solid fa-circle-info"></i> Tip: Intenta inyectar código lógica OR en el usuario.</small></div><div class="col-md-7"><div class="term-box" id="sqlConsole">> Consola de Base de Datos iniciada...<span class="term-cursor"></span><br></div></div></div>`;
            }
            else if(type === 'phishing') {
                title = "Simulador de Phishing";
                html = `<div class="bg-white text-dark p-4 rounded"><div class="border-bottom pb-2 mb-3"><small class="text-muted">De: <b>Seguridad Banco &lt;alerta@banco-seguro-login.com&gt;</b></small><br><small class="text-muted">Para: Cliente</small><br><h5 class="mt-2 text-danger fw-bold">ACCIÓN REQUERIDA: Su cuenta ha sido bloqueada temporalmente</h5></div><p>Estimado cliente,</p><p>Hemos detectado actividad sospechosa en su cuenta. Por motivos de seguridad (Ley 25.326), hemos suspendido sus transferencias.</p><p>Para restaurar su acceso inmediatamente, haga clic en el siguiente enlace seguro y valide sus datos:</p><div class="text-center my-4"><a href="#" class="btn btn-primary px-4 py-2" style="text-decoration:none;">Validar Identidad Ahora</a></div><p>Si no realiza este paso en las próximas 24 horas, su cuenta será clausurada permanentemente.</p><hr><div class="d-flex gap-3 mt-4" id="phishResult"><button class="btn btn-outline-success w-50" onclick="window.simFunctions.checkPhishing(true)">Es Seguro (Hacer Clic)</button><button class="btn btn-outline-danger w-50" onclick="window.simFunctions.checkPhishing(false)">Reportar como Phishing</button></div></div>`;
            }
            else if(type === 'fuerza') {
                title = "Ataque de Fuerza Bruta (Hydra)";
                html = `<div class="row"><div class="col-md-12"><div class="term-box text-warning" id="term-fuerza">root@cyberlab:~# hydra -l admin -P dic_passwords.txt ssh://server.local<br><br></div></div></div>`;
                postRender = () => {
                    let term = document.getElementById('term-fuerza');
                    let count = 0;
                    let int = setInterval(() => {
                        for(let j=0; j<5; j++) {
                            count++;
                            term.innerHTML += `[ATTEMPT] ssh - login: admin / pass: pwd${Math.floor(Math.random()*9999)}<br>`;
                        }
                        term.scrollTop = term.scrollHeight;
                        if(count > 100) {
                            clearInterval(int);
                            term.innerHTML += `<br><span class="text-success fw-bold">[SUCCESS] Host: server.local | Login: admin | Password: admin123</span><br><span class="text-white">Ataque finalizado. 1.000 intentos realizados en 4.2 segundos.</span><span class="term-cursor"></span>`;
                            term.scrollTop = term.scrollHeight;
                        }
                    }, 100);
                    activeSimIntervals.push(int);
                };
            }

            document.getElementById('mModalTitle').innerHTML = `<i class="fa-solid fa-terminal me-2"></i>${title}`;
            document.getElementById('mModalBody').innerHTML = html;
            new bootstrap.Modal(document.getElementById('materialModalPro')).show();
            if(postRender) setTimeout(postRender, 300);
        }

        // LÓGICA DE RED Y CHAT
        function syncNetwork() {
            const escapeHTML = (s) => String(s ?? '').replace(/[&<>'"]/g, t => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[t]));
            const currentUser = <?php echo json_encode((string)($_SESSION['nombre'] ?? 'Analista'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
            
            fetch('../api_usuarios.php')
                .then(r => r.json())
                .then(data => {
                    let output = '';
                    (data.usuarios || []).forEach(u => {
                        output += `
                            <div class="analyst-tag border-success bg-success bg-opacity-10 text-success fw-bold px-3 py-2 m-0 w-100 justify-content-center">
                                <span class="pulse-dot dot-online"></span>${escapeHTML(u.nombre)} (En línea)
                            </div>
                        `;
                    });
                    if (!output) {
                        output = `
                            <div class="analyst-tag border-success bg-success bg-opacity-10 text-success fw-bold px-3 py-2 m-0 w-100 justify-content-center">
                                <span class="pulse-dot dot-online"></span>${escapeHTML(currentUser)} (En línea)
                            </div>
                        `;
                    }
                    document.getElementById('activeAnalysts').innerHTML = output;
                })
                .catch(() => {
                    document.getElementById('activeAnalysts').innerHTML = `
                        <div class="analyst-tag border-success bg-success bg-opacity-10 text-success fw-bold px-3 py-2 m-0 w-100 justify-content-center">
                            <span class="pulse-dot dot-online"></span>${escapeHTML(currentUser)} (En línea)
                        </div>
                    `;
                });
        }

        async function syncFeed() {
            try {
                const r = await fetch('../chat_api.php?action=read&materia=ids');
                const msgs = await r.json();
                let html = '';
                const escapeHTML = (s) => s.replace(/[&<>'"]/g, t => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[t]));
                msgs.forEach(m => {
                    let msgProc = escapeHTML(m.mensaje).replace(/@(\w+)/g, '<span class="mention">@$1</span>');
                    html += `<div class="log-card"><span class="log-user">${escapeHTML(m.nombre)} //</span><span class="text-white opacity-75">${msgProc}</span></div>`;
                });
                const feed = document.getElementById('intelFeed');
                const isScrolledToBottom = feed.scrollHeight - feed.clientHeight <= feed.scrollTop + 1;
                feed.innerHTML = html;
                if (isScrolledToBottom) feed.scrollTop = feed.scrollHeight;
            } catch(e) {}
        }

        document.getElementById('intelForm').onsubmit = async (e) => {
            e.preventDefault();
            const input = document.getElementById('intelInput');
            const msg = input.value;
            if(!msg.trim()) return;
            const fd = new FormData();
            fd.append('mensaje', msg);
            fd.append('csrf_token', CYBERLAB_CSRF_TOKEN);
            await fetch('../chat_api.php?action=send&materia=ids', { method: 'POST', body: fd });
            input.value = '';
            syncFeed();
        };

        setInterval(syncNetwork, 5000);
        setInterval(syncFeed, 2000);
        syncNetwork(); syncFeed();

        // SEGURIDAD ORIGINAL
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = (e) => {
            if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode)) || (e.ctrlKey && e.keyCode == 85)) return false;
        };
    </script>
</body>
</html>