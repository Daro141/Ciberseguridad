<?php
include '../db.php'; 
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FDC // Taxonomía del Cibercrimen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --bg: #020617; --accent: #38bdf8; --glass: rgba(15, 23, 42, 0.7); }
        body { background: var(--bg); color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; padding-bottom: 80px; }
        .box-glass { background: var(--glass); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 28px; padding: 30px; backdrop-filter: blur(15px); margin-bottom: 25px; }
        .stat-card { background: rgba(56, 189, 248, 0.05); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 20px; padding: 20px; }
        .badge-cyan { background: rgba(56, 189, 248, 0.1); color: var(--accent); border: 1px solid var(--accent); }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <nav class="d-flex justify-content-between align-items-center mb-5">
            <a href="index.php" class="btn btn-outline-info rounded-pill px-4 fw-bold">VOLVER</a>
            <div class="text-end">
                <h2 class="fw-bold mb-0" style="color: var(--accent);">Taxonomía del Cibercrimen</h2>
                <small class="opacity-50 text-uppercase tracking-widest">Fase 2 // Clase 05</small>
            </div>
        </nav>

        <div class="row g-4">
            <!-- CONCEPTOS FUNDAMENTALES -->
            <div class="col-lg-7">
                <div class="box-glass h-100">
                    <h4 class="fw-bold mb-4 text-info"><i class="fas fa-shield-halved me-2"></i>Conceptos de Seguridad</h4>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="stat-card">
                                <h6 class="fw-bold text-info">Amenaza</h6>
                                <p class="small mb-0">Cualquier acción potencial con capacidad de causar daño. Puede ser intencional o accidental[cite: 32].</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="stat-card">
                                <h6 class="fw-bold text-info">Vulnerabilidad</h6>
                                <p class="small mb-0">Debilidad o fallo en diseño, implementación o configuración que permite ser explotado[cite: 32].</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="stat-card">
                                <h6 class="fw-bold text-info">Riesgo</h6>
                                <p class="small mb-0">Probabilidad de que una amenaza explote una vulnerabilidad causando impacto[cite: 32].</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="stat-card">
                                <h6 class="fw-bold text-info">Impacto</h6>
                                <p class="small mb-0">Consecuencia negativa: pérdida financiera, reputacional o divulgación de datos[cite: 32].</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PERFIL DEL ATACANTE -->
            <div class="col-lg-5">
                <div class="box-glass h-100">
                    <h4 class="fw-bold mb-4 text-warning"><i class="fas fa-user-secret me-2"></i>Hacker vs Ciberdelincuente</h4>
                    <p class="small text-secondary"><strong>Hacker:</strong> Busca solventar, paliar e informar sobre problemas en un sistema[cite: 33].</p>
                    <p class="small text-secondary"><strong>Ciberdelincuente:</strong> Busca sacar partido de dichos fallos para beneficio propio[cite: 33].</p>
                    <hr class="opacity-10">
                    <h6 class="fw-bold mb-3">Métodos de Robo de Credenciales:</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge badge-cyan">Phishing</span>
                        <span class="badge badge-cyan">Fuerza Bruta</span>
                        <span class="badge badge-cyan">OSINT</span>
                        <span class="badge badge-cyan">Keyloggers</span>[cite: 33]
                    </div>
                </div>
            </div>

            <!-- TRÍADA DE SEGURIDAD + 1 -->
            <div class="col-12">
                <div class="box-glass">
                    <h4 class="fw-bold mb-4 text-center">Seguridad de la Información (Pilares)</h4>
                    <div class="row text-center g-4">
                        <div class="col-md-3">
                            <i class="fas fa-lock fa-2x mb-2 text-info"></i>
                            <h6 class="fw-bold">Confidencialidad</h6>
                            <p class="small opacity-75">Solo personas autorizadas acceden a la información[cite: 32].</p>
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-database fa-2x mb-2 text-info"></i>
                            <h6 class="fw-bold">Integridad</h6>
                            <p class="small opacity-75">Datos no modificados indebidamente[cite: 32].</p>
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-bolt fa-2x mb-2 text-info"></i>
                            <h6 class="fw-bold">Disponibilidad</h6>
                            <p class="small opacity-75">Acceso cuando es necesario[cite: 32].</p>
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-id-card fa-2x mb-2 text-info"></i>
                            <h6 class="fw-bold">Autenticidad</h6>
                            <p class="small opacity-75">Verifica que usuarios y datos sean genuinos[cite: 32].</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MOTIVACIONES -->
            <div class="col-12">
                <div class="box-glass" style="border-color: rgba(245, 158, 11, 0.3);">
                    <h4 class="fw-bold mb-4 text-warning text-center">Motivaciones del Cibercrimen</h4>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h6 class="fw-bold">Económica</h6>
                                <p class="small">Beneficio directo mediante Ransomware o fraude bancario[cite: 32, 33].</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h6 class="fw-bold">Ideológica (Hacktivismo)</h6>
                                <p class="small">Acción colectiva para visibilidad pública mediante ataques DDoS[cite: 32, 33].</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h6 class="fw-bold">Egolatría</h6>
                                <p class="small">Búsqueda de estatus y reconocimiento de pares mediante desafíos técnicos[cite: 32].</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h6 class="fw-bold">Amenazas Internas</h6>
                                <p class="small">Empleados o proveedores impulsados por venganza o negligencia[cite: 32].</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h6 class="fw-bold">Espionaje Corporativo</h6>
                                <p class="small">Robo de secretos industriales y estrategias de precios[cite: 32].</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stat-card">
                                <h6 class="fw-bold">Patrocinio (CaaS)</h6>
                                <p class="small">Mercenarios digitales financiados por estados u organizaciones[cite: 32].</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>