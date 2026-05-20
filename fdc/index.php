<?php
// FIX 1: Conexión con la raíz
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db.php';
require_login();
$csrfToken = csrf_token(); 

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// FIX 2: Seguridad con redirección a la raíz
if (!isset($_SESSION['user_id'])) { 
    header("Location: ../login.php"); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="manifest" href="site.webmanifest">
    <meta name="theme-color" content="#020617">    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab Cibercrimen // Terminal Operativa v3.2</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-deep: #020617; 
            --glass-base: rgba(15, 23, 42, 0.65); 
            --glass-border: rgba(255, 255, 255, 0.08);
            --accent-cyan: #38bdf8;
            --text-main: #f8fafc;
        }

        body { 
            background-color: var(--bg-deep); 
            color: var(--text-main); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(56, 189, 248, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 85% 30%, rgba(129, 140, 248, 0.05) 0%, transparent 40%);
            background-attachment: fixed;
        }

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

        /* ESTRUCTURA PRINCIPAL DEL DASHBOARD */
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
        
        .area-intel { height: 600px; display: flex; flex-direction: column; }
        .feed-scroll { flex-grow: 1; overflow-y: auto; margin: 15px 0; scroll-behavior: smooth; padding-right: 5px; }
        .feed-scroll::-webkit-scrollbar { width: 6px; }
        .feed-scroll::-webkit-scrollbar-thumb { background: rgba(56, 189, 248, 0.3); border-radius: 10px; }
        
        .log-card { background: rgba(255, 255, 255, 0.03); border-left: 3px solid var(--accent-cyan); border-radius: 8px 12px 12px 8px; padding: 10px 14px; margin-bottom: 12px; font-size: 0.88rem; }
        .log-user { color: var(--accent-cyan); font-weight: 800; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; }

        /* MENCIONES */
        .mention { color: var(--accent-cyan); background: rgba(56, 189, 248, 0.15); padding: 2px 6px; border-radius: 6px; font-weight: bold; border: 1px solid rgba(56, 189, 248, 0.3); }
        .mention-container { position: relative; width: 100%; }
        #mentionBox { position: absolute; bottom: 100%; left: 0; right: 0; margin-bottom: 10px; background: #0f172a; border: 1px solid var(--accent-cyan); border-radius: 12px; max-height: 200px; overflow-y: auto; display: none; z-index: 2000; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .mention-item { padding: 10px 15px; cursor: pointer; font-size: 0.85rem; border-bottom: 1px solid rgba(255,255,255,0.05); transition: 0.2s; }
        .mention-item:hover { background: rgba(56, 189, 248, 0.1); color: var(--accent-cyan); }

        /* ANALISTAS */
        .analyst-tag { display: inline-flex; align-items: center; background: rgba(255, 255, 255, 0.04); border-radius: 50px; padding: 6px 14px; margin: 4px; font-size: 0.75rem; border: 1px solid var(--glass-border); font-weight: 600; }
        .pulse-dot { height: 8px; width: 8px; border-radius: 50%; margin-right: 8px; }
        .dot-online { background: #4ade80; box-shadow: 0 0 10px #4ade80; }

        /* PANEL CENTRAL (HERRAMIENTAS) */
        .panel-central { display: flex; flex-direction: column; gap: 25px; }

        .search-cli { background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 16px; padding: 18px 25px; display: flex; align-items: center; box-shadow: inset 0 2px 10px rgba(0,0,0,0.5); transition: 0.3s; }
        .search-cli:focus-within { border-color: var(--accent-cyan); box-shadow: 0 0 20px rgba(56, 189, 248, 0.15), inset 0 2px 10px rgba(0,0,0,0.5); }
        .search-cli input { background: transparent; border: none; color: white; width: 100%; outline: none; font-size: 1.1rem; font-family: 'Plus Jakarta Sans', sans-serif; }
        .search-cli input::placeholder { color: rgba(255,255,255,0.3); }

        /* GRILLA DE MÓDULOS */
        .modules-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        
        .cat-btn { background: rgba(255, 255, 255, 0.02); border: 1px solid var(--glass-border); border-radius: 20px; padding: 20px; text-decoration: none; color: white; display: flex; align-items: center; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); height: 100%; }
        .cat-btn:hover { background: rgba(56, 189, 248, 0.05); border-color: rgba(56, 189, 248, 0.5); color: white; transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .cat-icon { width: 55px; height: 55px; min-width: 55px; border-radius: 16px; background: linear-gradient(135deg, rgba(56, 189, 248, 0.15), rgba(129, 140, 248, 0.15)); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--accent-cyan); margin-right: 18px; border: 1px solid rgba(56, 189, 248, 0.2); }

        /* Estilos Especiales para Módulos Destacados */
        .cat-btn.highlight-tax { border: 1px solid rgba(56, 189, 248, 0.4); background: rgba(56, 189, 248, 0.08); grid-column: 1 / -1; }
        .cat-btn.highlight-biblio { border: 1px dashed rgba(56, 189, 248, 0.4); background: rgba(56, 189, 248, 0.02); grid-column: 1 / -1; }
        .cat-btn.highlight-exam { border: 1px solid rgba(74, 222, 128, 0.3); }

        /* MODALES Y NODOS */
        .modal-glass { background: rgba(15, 23, 42, 0.95); border: 1px solid var(--accent-cyan); backdrop-filter: blur(25px); border-radius: 24px; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
        .btn-nodo { transition: 0.3s; border: 1px solid rgba(255, 255, 255, 0.08); background: rgba(255, 255, 255, 0.02); }
        .btn-nodo:hover { transform: translateY(-5px); background: rgba(56, 189, 248, 0.1); border-color: var(--accent-cyan); box-shadow: 0 10px 20px rgba(0,0,0,0.3); }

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
                <div class="bg-info bg-opacity-10 p-2 rounded-3 me-3 border border-info border-opacity-25 d-flex align-items-center justify-content-center">
                    <i class="fas fa-fingerprint text-info"></i>
                </div>
                CyberLab<span class="fw-light opacity-50 ms-2">Cibercrimen</span>
            </a>
            <div class="d-flex align-items-center">
                <div class="text-end me-4 pe-4 border-end border-secondary border-opacity-25 d-none d-md-block">
                    <div class="small fw-bold text-white-50">Cátedra Prof. Winkler</div>
                    <div class="text-info" style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800;">Fase 2: Taxonomía Operativa</div>
                </div>
                
                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-4 py-2 me-3 fw-bold d-flex align-items-center transition" data-bs-toggle="modal" data-bs-target="#modalDonar" style="box-shadow: 0 0 15px rgba(245, 158, 11, 0.15);">
                    <i class="fas fa-hand-holding-heart me-2"></i>DONAR
                </button>

                <a href="../index.php" class="btn btn-sm btn-outline-light rounded-pill px-3 me-2 fw-bold"><i class="fas fa-th-large me-2"></i>Portal</a>
                <?php if($_SESSION['rol'] == 'admin'): ?>
                    <a href="admin.php" class="btn btn-sm btn-info text-dark rounded-pill px-3 me-3 fw-bold shadow-sm">ADMIN</a>
                <?php endif; ?>
                
                <div class="d-flex align-items-center ms-2 ps-3 border-start border-secondary border-opacity-25">
                    <span class="text-white-50 small me-3 fw-bold d-none d-sm-block"><?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                    <a href="../perfil.php" class="text-info me-3 transition" title="Perfil"><i class="fas fa-user-shield fs-5"></i></a>
                    <a href="../logout.php" class="text-danger opacity-75 hover-opacity-100 transition" title="Desconectar"><i class="fas fa-power-off fs-5"></i></a>
                </div>
            </div>
        </div>
    </nav>

    <div class="dashboard-wrapper">
        
        <aside class="panel-lateral">
            <div class="box-glass area-intel">
                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom border-secondary border-opacity-25 pb-3">
                    <h6 class="fw-bold text-uppercase small text-white mb-0">
                        <i class="fas fa-satellite-dish text-info me-2"></i>Red FDC
                    </h6>
                    <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-25 rounded-pill" style="font-size: 0.65rem;">EN LÍNEA</span>
                </div>
                
                <div class="feed-scroll" id="intelFeed"></div>
                
                <div class="mention-container mt-auto">
                    <div id="mentionBox"></div>
                    <form id="intelForm" class="d-flex gap-2">
                        <input type="text" id="intelInput" class="form-control bg-dark bg-opacity-50 border border-secondary border-opacity-25 text-white shadow-none" style="border-radius: 12px;" placeholder="Reportar evento (usa @)..." autocomplete="off">
                        <button class="btn btn-info px-3" style="border-radius: 12px;" type="submit" title="Enviar">
                            <i class="fas fa-paper-plane text-dark"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="box-glass">
                <h6 class="fw-bold text-uppercase small text-secondary mb-3"><i class="fas fa-network-wired me-2"></i>Analistas Operativos</h6>
                <div id="activeAnalysts" class="d-flex flex-wrap"></div>
            </div>
        </aside>

        <main class="panel-central">
            
            <div class="box-glass p-0 overflow-hidden">
                <div class="search-cli">
                    <span class="me-3 text-info opacity-75 fw-bold" style="font-family: 'Fira Code', monospace;">root@cyblab:~#</span>
                    <form action="buscar.php" method="GET" class="w-100 m-0">
                        <input type="text" name="query" placeholder="Buscar inteligencia jurídica (Ej: Ley 26.388, Art. 153 bis)..." required autocomplete="off">
                    </form>
                    <i class="fas fa-search fs-5 text-info ms-3 opacity-75"></i>
                </div>
            </div>

            <div class="modules-grid">
                <a href="taxonomia.php" class="cat-btn highlight-tax">
                    <div class="cat-icon"><i class="fas fa-diagram-project"></i></div>
                    <div>
                        <h6 class="mb-1 fw-bold" style="color: var(--accent-cyan);">Fase 2: Taxonomía y Motivaciones</h6>
                        <p class="small text-white-50 mb-0">Comprendiendo el "Por Qué" y el "Cómo" del atacante.</p>
                    </div>
                </a>

                <a href="leyes.php" class="cat-btn">
                    <div class="cat-icon"><i class="fas fa-scale-balanced"></i></div>
                    <div><h6 class="mb-1 fw-bold text-white">Plexo Jurídico</h6><p class="small text-secondary mb-0">Normativa Nacional.</p></div>
                </a>
                
                <a href="Parcial_1/ejercicios.php" class="cat-btn">
                    <div class="cat-icon"><i class="fas fa-microscope"></i></div>
                    <div><h6 class="mb-1 fw-bold text-white">Laboratorio</h6><p class="small text-secondary mb-0">Práctica e investigación.</p></div>
                </a>

                <a href="foro.php" class="cat-btn">
                    <div class="cat-icon"><i class="fas fa-brain"></i></div>
                    <div><h6 class="mb-1 fw-bold text-white">Foro de Debate</h6><p class="small text-secondary mb-0">Análisis técnico colectivo.</p></div>
                </a>
                
                <a href="normas_iso.php" class="cat-btn">
                    <div class="cat-icon"><i class="fas fa-server"></i></div>
                    <div><h6 class="mb-1 fw-bold text-white">Normas ISO</h6><p class="small text-secondary mb-0">Gestión de Riesgo.</p></div>
                </a>

                <a href="parciales.php" class="cat-btn highlight-exam">
                    <div class="cat-icon" style="background: rgba(74, 222, 128, 0.1); border-color: rgba(74, 222, 128, 0.3);"><i class="fas fa-graduation-cap text-success"></i></div>
                    <div><h6 class="mb-1 fw-bold text-success">Simulador de Parciales</h6><p class="small text-secondary mb-0">Evaluación oficial FDC.</p></div>
                </a>

                <a href="mis_notas.php" class="cat-btn">
                    <div class="cat-icon" style="background: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.3);"><i class="fas fa-chart-line text-warning"></i></div>
                    <div><h6 class="mb-1 fw-bold text-warning">Ranking FDC</h6><p class="small text-secondary mb-0">Desempeño y promedios.</p></div>
                </a>
<div class="modules-grid">
                    <a href="foro.php" class="cat-btn" style="border-color: rgba(168, 85, 247, 0.3);">
                        <div class="cat-icon" style="color: #a855f7; background: rgba(168, 85, 247, 0.1);"><i class="fas fa-comments"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #a855f7;">Foro y Debates</h6>
                            <p class="small text-secondary mb-0">Discusión y consultas.</p>
                        </div>
                    </a>
                </div>

                
                <a href="biblioteca.php" class="cat-btn highlight-biblio">
                    <div class="cat-icon" style="background: rgba(56, 189, 248, 0.15);"><i class="fas fa-book-journal-whills"></i></div>
                    <div><h6 class="mb-1 fw-bold text-info">Biblioteca y Videoteca</h6><p class="small text-secondary mb-0">Apuntes oficiales, papers y videos explicativos.</p></div>
                </a>
            </div>

            <div class="box-glass mt-2 border-info border-opacity-25">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold text-white mb-1"><i class="fas fa-folder-tree me-2 text-info"></i>Archivos de Cátedra</h5>
                        <p class="text-white-50 small mb-0">Material de estudio rápido para Taxonomía y Operaciones.</p>
                    </div>
                    <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-50 px-3 py-2 rounded-pill fw-bold" style="letter-spacing: 1px;">PROF. WINKLER</span>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <button class="btn w-100 text-start btn-nodo p-4 rounded-4 h-100" data-bs-toggle="modal" data-bs-target="#modalNodo1">
                            <i class="fas fa-crosshairs text-warning fs-3 mb-3 d-block"></i>
                            <h6 class="fw-bold text-white mb-1">Motivaciones y Tríada</h6>
                            <small class="text-white-50 d-block">Criminología del atacante</small>
                        </button>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <button class="btn w-100 text-start btn-nodo p-4 rounded-4 h-100" data-bs-toggle="modal" data-bs-target="#modalNodo2">
                            <i class="fas fa-laptop-code text-success fs-3 mb-3 d-block"></i>
                            <h6 class="fw-bold text-white mb-1">TIC como Medio</h6>
                            <small class="text-white-50 d-block">Ingeniería Social e Identidad</small>
                        </button>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <button class="btn w-100 text-start btn-nodo p-4 rounded-4 h-100" data-bs-toggle="modal" data-bs-target="#modalNodo3">
                            <i class="fas fa-network-wired text-info fs-3 mb-3 d-block"></i>
                            <h6 class="fw-bold text-white mb-1">TIC como Fin</h6>
                            <small class="text-white-50 d-block">Ataque a Conexiones y DNS</small>
                        </button>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <button class="btn w-100 text-start btn-nodo p-4 rounded-4 h-100" data-bs-toggle="modal" data-bs-target="#modalNodo4">
                            <i class="fas fa-bug text-danger fs-3 mb-3 d-block"></i>
                            <h6 class="fw-bold text-white mb-1">Evolución del Malware</h6>
                            <small class="text-white-50 d-block">Troyanos, Gusanos y Rootkits</small>
                        </button>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <div class="modal fade" id="modalDonar" tabindex="-1" aria-labelledby="modalDonarLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-glass">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white" id="modalDonarLabel"><i class="fas fa-rocket text-warning me-2"></i>Apoyar al Proyecto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-5 pt-4">
                    <p class="text-white-50 small mb-4 px-3">Si el CyberLab te ayudó a estudiar o te salvó las papas en un parcial, podés invitarnos un café para mantener los servidores activos. ¡Todo suma!</p>
                    <div class="bg-white p-3 rounded-4 d-inline-block mb-3" style="border: 4px solid var(--accent-cyan); box-shadow: 0 10px 25px rgba(56, 189, 248, 0.2);">
                        <img src="../img/qr_donacion.png" alt="QR Mercado Pago" width="180" height="180">
                    </div>
                    <div class="text-white mt-2">
                        <span class="opacity-50 small text-uppercase tracking-widest">O transferí al Alias:</span><br>
                        <span class="fw-bold fs-4 text-info user-select-all" style="font-family: 'Fira Code', monospace;">cyberlab.mp</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalNodo1" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-glass text-white p-2">
                <div class="modal-header border-secondary border-opacity-25">
                    <h5 class="modal-title fw-bold"><i class="fas fa-crosshairs text-warning me-2"></i>1. Criminología: Motivaciones y Tríada de Seguridad</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body lh-lg">
                    <p class="text-info fw-bold mb-2">1. Criminología vs Criminalística</p>
                    <p class="text-white-50 mb-4">La criminalística estudia <em>cómo</em> se comete el delito (Modus Operandi), mientras que la criminología estudia el <em>por qué</em> (comportamiento y motivación). Entender la motivación es el primer paso para estructurar la defensa y predecir vectores.</p>

                    <p class="text-info fw-bold mb-2">2. Las 6 Motivaciones del Ciberdelincuente</p>
                    <ul class="text-white-50 mb-4">
                        <li><strong class="text-white">Económica:</strong> Interés directo en dinero. Utiliza ingeniería social, ransomware, fishing y fraude bancario.</li>
                        <li><strong class="text-white">Hacktivismo:</strong> Motivación ideológica/política. Buscan visibilidad mediática o disrupción social (ej. DDoS, Defacements por grupos como Anonymous).</li>
                        <li><strong class="text-white">Egolatría:</strong> Autosuperación y búsqueda de respeto/estatus dentro de la comunidad (ej. competiciones CTF - Capture The Flag, o vulnerar sistemas de alto perfil por orgullo).</li>
                        <li><strong class="text-white">Amenaza Interna:</strong> Acceso privilegiado legítimo utilizado maliciosamente. Puede ser intencional (venganza, ex empleados) o no intencional (negligencia, errores humanos).</li>
                        <li><strong class="text-white">Espionaje Corporativo:</strong> Monitoreo de competencia para robar secretos industriales, bases de datos o ventajas comerciales.</li>
                        <li><strong class="text-white">Patrocinio / CaaS (Cybercrime as a Service):</strong> Atacante a sueldo. Su mayor interés no es el objetivo de la víctima, sino <em>blindarse legalmente</em> (anonimato mutuo) para cobrar su pago. Es el de mayor crecimiento global.</li>
                    </ul>

                    <p class="text-info fw-bold mb-2">3. Tríada CIA + Autenticidad (Superficies de Impacto)</p>
                    <ul class="text-white-50 mb-0">
                        <li><strong class="text-warning">Interrupción:</strong> Afecta la <strong class="text-white">Disponibilidad</strong>. Detiene un servicio bloqueando el acceso a recursos legítimos (Ej. DDoS, sabotaje físico).</li>
                        <li><strong class="text-warning">Interceptación:</strong> Afecta la <strong class="text-white">Confidencialidad</strong>. Acceso silencioso y no autorizado a la información en tránsito (Ej. Man-in-the-Middle). No deja rastro evidente.</li>
                        <li><strong class="text-warning">Modificación:</strong> Afecta la <strong class="text-white">Integridad</strong>. Alteración maliciosa en bases de datos (Ej. Inyección SQL, corrupción de archivos).</li>
                        <li><strong class="text-warning">Suplantación:</strong> Afecta la <strong class="text-white">Autenticidad</strong>. Falsificar identidades o entidades para eludir controles (Ej. Spoofing, robo de credenciales).</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalNodo2" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-glass text-white p-2">
                <div class="modal-header border-secondary border-opacity-25">
                    <h5 class="modal-title fw-bold"><i class="fas fa-laptop-code text-success me-2"></i>2. TIC como Medio: Identidad e Ingeniería Social</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body lh-lg">
                    <p class="text-white-50 mb-4">La tecnología actúa como un <strong>vehículo o canal simbólico</strong>. El objetivo real (bien jurídico protegido) es otro, como el patrimonio económico o la integridad de un menor. La evidencia digital queda en el medio para probar el ilícito.</p>

                    <p class="text-info fw-bold mb-2">1. Ingeniería Social y Phishing</p>
                    <ul class="text-white-50 mb-4">
                        <li><strong class="text-white">Phishing:</strong> Email masivo engañoso con un link malicioso.</li>
                        <li><strong class="text-white">Spear Phishing:</strong> Phishing altamente dirigido. Requiere investigación previa de la víctima (gustos, entorno).</li>
                        <li><strong class="text-white">Whale Phishing:</strong> Dirigido a peces gordos (CEOs, administradores corporativos).</li>
                        <li><strong class="text-white">Vishing:</strong> Estafas telefónicas o por notas de voz (Voice/WhatsApp).</li>
                        <li><strong class="text-white">Smishing:</strong> Enlace fraudulento enviado vía SMS (ej. "Paquete retenido en aduana").</li>
                    </ul>

                    <p class="text-info fw-bold mb-2">2. Ataques Físicos y de Claves</p>
                    <ul class="text-white-50 mb-4">
                        <li><strong class="text-white">Ataque a contraseñas:</strong> Vía <em>Diccionario</em> (palabras comunes/datos biográficos) o <em>Fuerza Bruta</em> (pruebas matemáticas sistemáticas). <em>Nota Forense:</em> Usando el bootloader del dispositivo se pueden bypassear los límites de intentos (Rate Limits) del sistema operativo.</li>
                        <li><strong class="text-white">Baiting:</strong> Señuelos físicos. Dejar pendrives infectados estratégicamente (exposiciones, calle) esperando que la víctima los conecte.</li>
                        <li><strong class="text-white">Dumpster Diving:</strong> Revisar basura física de una oficina buscando Post-its con contraseñas o registros sin triturar.</li>
                        <li><strong class="text-white">Jackpotting:</strong> Conectar hardware (USB) a cajeros automáticos (ATMs) para explotar vulnerabilidades de OS viejos (ej. Win 7) y vaciarlos.</li>
                    </ul>

                    <p class="text-info fw-bold mb-2">3. Clonación e Interceptación de Datos</p>
                    <ul class="text-white-50 mb-0">
                        <li><strong class="text-warning">Skimming:</strong> Lector superpuesto para clonar la banda magnética física de una tarjeta.</li>
                        <li><strong class="text-warning">Shimming:</strong> Dispositivo ultraplano que intercepta datos del chip en terminales de pago.</li>
                        <li><strong class="text-warning">Carding:</strong> Uso fraudulento masivo de datos de tarjetas en entornos online.</li>
                        <li><strong class="text-warning">Ataque a Cookies:</strong> Extracción de archivos temporales del navegador que contienen sesiones activas sin cifrar.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalNodo3" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-glass text-white p-2">
                <div class="modal-header border-secondary border-opacity-25">
                    <h5 class="modal-title fw-bold"><i class="fas fa-network-wired text-info me-2"></i>3. TIC como Fin: Infraestructura y Capas de Red</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body lh-lg">
                    <p class="text-white-50 mb-4">La conducta criminal ataca <strong>directamente la infraestructura informática</strong> (hardware, software, bases de datos o el tráfico de red). Su finalidad es tomar el control, inutilizar o corromper el sistema subyacente.</p>

                    <p class="text-info fw-bold mb-2">1. Spoofing (Falsificación de Identidad de Red)</p>
                    <p class="text-white-50 mb-2">Engaño donde un atacante asume la identidad técnica de un componente legítimo de la red:</p>
                    <ul class="text-white-50 mb-4">
                        <li><strong class="text-white">IP Spoofing:</strong> Falsificar una dirección IP para bypassear firewalls e ingresar a un segmento de red restringido.</li>
                        <li><strong class="text-white">MAC Spoofing:</strong> Alterar la dirección física de la placa de red (quemada de fábrica) para burlar filtros MAC en redes corporativas o Wi-Fi.</li>
                        <li><strong class="text-white">DNS Spoofing:</strong> Alterar el servidor DNS para que al escribir una URL legítima (ej. banco.com), el tráfico se redirija a una dirección IP de una web falsa controlada por el atacante.</li>
                        <li><strong class="text-white">Redes Trampa (Rogue Wi-Fi):</strong> Levantar puntos de acceso falsos en zonas públicas con nombres engañosos ("Shopping Free") para interceptar todo el tráfico de quienes se conecten.</li>
                    </ul>

                    <p class="text-info fw-bold mb-2">2. Ataque a Conexiones y Bases de Datos</p>
                    <ul class="text-white-50 mb-4">
                        <li><strong class="text-white">DDoS (Distributed Denial of Service):</strong> Enviar millones de peticiones simultáneas desde una Botnet (red global de equipos zombie) para agotar recursos y colapsar un servidor.</li>
                        <li><strong class="text-white">Inyección SQL:</strong> Insertar código malicioso en formularios web para forzar a la base de datos subyacente a ejecutar comandos no autorizados (alterando la integridad).</li>
                        <li><strong class="text-white">Escaneo de Puertos:</strong> Mapeo sistemático de los puertos abiertos/cerrados de un servidor para identificar servicios vulnerables (es la "verificación de cerraduras").</li>
                    </ul>

                    <p class="text-info fw-bold mb-2">3. Técnicas de Intrusión Avanzada</p>
                    <ul class="text-white-50 mb-0">
                        <li><strong class="text-warning">Sniffing:</strong> Uso de herramientas para escuchar pasivamente el tráfico de una red y capturar paquetes con datos sensibles.</li>
                        <li><strong class="text-warning">Man-in-the-Middle (MitM):</strong> El atacante se sitúa secretamente en medio de la comunicación entre dos partes. A diferencia del sniffing pasivo, puede alterar el tráfico en tiempo real.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalNodo4" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-glass text-white p-2">
                <div class="modal-header border-secondary border-opacity-25">
                    <h5 class="modal-title fw-bold"><i class="fas fa-bug text-danger me-2"></i>4. Taxonomía del Malware</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body lh-lg">
                    <p class="text-white-50 mb-4">El Software Malicioso se divide por comportamiento y motivación operativa. No todo archivo malicioso es un "virus".</p>

                    <p class="text-info fw-bold mb-2">1. Código Autorreplicante (Objetivo: Destrucción/Daño)</p>
                    <ul class="text-white-50 mb-4">
                        <li><strong class="text-white">Virus:</strong> Requiere indispensablemente la <em>intervención del usuario</em> (ejecutar un archivo, abrir un adjunto) para infectar y propagarse.</li>
                        <li><strong class="text-white">Gusano (Worm):</strong> Es autónomo. Se replica a sí mismo a través de la red sin necesidad de que el usuario haga clic.</li>
                        <li><strong class="text-white">Bomba Lógica:</strong> Código fragmentado y silencioso que detona su carga útil únicamente al cumplirse una condición específica (fecha, evento del sistema).</li>
                    </ul>

                    <p class="text-info fw-bold mb-2">2. Software Engañoso</p>
                    <ul class="text-white-50 mb-4">
                        <li><strong class="text-warning">Troyano:</strong> No busca dañar. Se camufla como programa legítimo, pero al ejecutarse <em>abre un puerto de red (backdoor)</em> para permitir el acceso remoto del atacante (referencia al Caballo de Troya).</li>
                        <li><strong class="text-white">Adware:</strong> Rastrea hábitos de navegación para forzar publicidad intrusiva.</li>
                        <li><strong class="text-white">Scareware:</strong> Falsas alertas hiperbólicas (ej. "¡Tiene 452 virus!") para asustar a la víctima y obligarla a comprar un software o hacer clic.</li>
                        <li><strong class="text-white">Rogueware:</strong> Falso programa de seguridad o asistente que, bajo la promesa de protegerte, instala la amenaza.</li>
                    </ul>

                    <p class="text-info fw-bold mb-2">3. Vigilancia y Extracción</p>
                    <ul class="text-white-50 mb-4">
                        <li><strong class="text-white">Spyware:</strong> Monitoreo constante del sistema. Suele ser la "carga útil" que viaja a través del puerto que dejó abierto un troyano.</li>
                        <li><strong class="text-white">Keylogger:</strong> Registra y envía cada pulsación de las teclas físicas o virtuales.</li>
                        <li><strong class="text-white">Cryptojacking:</strong> Secuestra el CPU/GPU para minar criptomonedas en segundo plano para el atacante, ralentizando el equipo crítico.</li>
                        <li><strong class="text-white">Stalkerware:</strong> Aplicaciones de acoso usadas en contextos de violencia doméstica para rastrear GPS, mensajes y llamadas sin consentimiento.</li>
                    </ul>

                    <p class="text-info fw-bold mb-2">4. Secuestro, Control y Persistencia</p>
                    <ul class="text-white-50 mb-0">
                        <li><strong class="text-danger">Ransomware:</strong> Cifra la totalidad de los datos con una llave criptográfica externa y exige un pago (rescate) por la liberación.</li>
                        <li><strong class="text-danger">Rootkit:</strong> Herramientas diseñadas para ocultar procesos y escalar privilegios hasta nivel de Administrador/Root. Poseen altísima persistencia, incluso ocultándose en el firmware o BIOS.</li>
                        <li><strong class="text-danger">Stealers:</strong> Malware hiperespecializado moderno que no reside en el sistema operativo central, sino que se inyecta directamente en los navegadores (ej. Chrome) para extraer las sesiones Cloud activas y credenciales maestras.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const CYBERLAB_CSRF_TOKEN = <?php echo json_encode($csrfToken, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
        let analistasMemoria = []; 

        function escapeHTML(s) {
            return String(s ?? '').replace(/[&<>'"]/g, t => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[t]));
        }

        function syncNetwork() {
            fetch('../api_usuarios.php')
                .then(r => r.json())
                .then(data => {
                    analistasMemoria = [];
                    let output = '';
                    (data.usuarios || []).forEach(u => {
                        const name = String(u.nombre || 'Analista');
                        analistasMemoria.push(name);
                        output += `<div class="analyst-tag border-success text-success bg-success bg-opacity-10"><span class="pulse-dot dot-online"></span>${escapeHTML(name)}</div>`;
                    });
                    if(output === '') {
                        output = `<span class="small text-white-50 fst-italic">No hay analistas conectados en este momento.</span>`;
                    }
                    document.getElementById('activeAnalysts').innerHTML = output;
                })
                .catch(() => {});
        }

        const input = document.getElementById('intelInput');
        const box = document.getElementById('mentionBox');

        input.addEventListener('input', (e) => {
            const val = e.target.value;
            const lastAt = val.lastIndexOf('@');
            if (lastAt !== -1) {
                const query = val.substring(lastAt + 1).toLowerCase();
                const matches = analistasMemoria.filter(a => a.toLowerCase().startsWith(query));
                if (matches.length > 0) {
                    box.innerHTML = matches.map((m, idx) => `<div class=\"mention-item\" data-mention-index=\"${idx}\">${escapeHTML(m)}</div>`).join('');
                    box.querySelectorAll('.mention-item').forEach((el, idx) => { el.onclick = () => insertMention(matches[idx], lastAt); });
                    box.style.display = 'block';
                } else { box.style.display = 'none'; }
            } else { box.style.display = 'none'; }
        });

        function insertMention(name, index) {
            const val = input.value;
            input.value = val.substring(0, index) + '@' + name + ' ';
            box.style.display = 'none';
            input.focus();
        }

        async function syncFeed() {
            try {
                const r = await fetch('../chat_api.php?action=read&materia=fdc');
                const msgs = await r.json();
                let html = '';

                const escapeHTML = (str) => {
                    if (!str) return '';
                    return str.replace(/[&<>'"]/g, tag => ({
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        "'": '&#39;',
                        '"': '&quot;'
                    }[tag]));
                };

                msgs.forEach(m => {
                    let safeNombre = escapeHTML(m.nombre);
                    let safeMensaje = escapeHTML(m.mensaje);
                    let msgProc = safeMensaje.replace(/@(\w+)/g, '<span class="mention">@$1</span>');
                    
                    html += `<div class="log-card"><span class="log-user">${safeNombre} // </span><span class="text-white opacity-75">${msgProc}</span></div>`;
                });
                
                const feed = document.getElementById('intelFeed');
                feed.innerHTML = html;
                feed.scrollTop = feed.scrollHeight;
            } catch(e) {}
        }

        document.getElementById('intelForm').onsubmit = async (e) => {
            e.preventDefault();
            const input = document.getElementById('intelInput');
            const btn = document.querySelector('#intelForm button[type="submit"]');
            const msg = input.value;
            
            if(!msg.trim()) return;

            input.disabled = true;
            btn.disabled = true;
            
            let originalIcon = btn.innerHTML; 
            let timeLeft = 5;
            btn.innerHTML = `<span style="font-family: 'Fira Code', monospace; font-weight: bold;">${timeLeft}s</span>`;
            
            const countdown = setInterval(() => {
                timeLeft--;
                if(timeLeft > 0) {
                    btn.innerHTML = `<span style="font-family: 'Fira Code', monospace; font-weight: bold;">${timeLeft}s</span>`;
                } else {
                    clearInterval(countdown);
                    input.disabled = false;
                    btn.disabled = false;
                    btn.innerHTML = originalIcon;
                    input.focus();
                }
            }, 1000);

            const fd = new FormData();
            fd.append('mensaje', msg);
            fd.append('csrf_token', CYBERLAB_CSRF_TOKEN);
            await fetch('../chat_api.php?action=send&materia=fdc', { method: 'POST', body: fd });
            
            input.value = '';
            syncFeed();
        };

        setInterval(syncNetwork, 5000);
        setInterval(syncFeed, 2000);
        syncNetwork(); syncFeed();

        document.addEventListener('contextmenu', e => e.preventDefault());
        document.onkeydown = (e) => {
            if (e.keyCode == 123 || (e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 67 || e.keyCode == 74)) || (e.ctrlKey && e.keyCode == 85)) return false;
        };
    </script>
    
</body>
</html>