<?php
// FIX 1: Conexión con la raíz
include '../db.php'; 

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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guía PHP Paso a Paso // CyberLab</title>
    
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
        }

        .navbar-main { 
            padding: 1rem 2rem; 
            border-bottom: 1px solid var(--glass-border); 
            background: rgba(2, 6, 23, 0.85); 
            backdrop-filter: blur(20px); 
        }

        .box-glass { 
            background: var(--glass-base); 
            border: 1px solid var(--glass-border); 
            border-radius: 24px; 
            padding: 30px; 
            backdrop-filter: blur(16px); 
            box-shadow: 0 10px 40px rgba(0,0,0,0.2); 
        }

        .code-box {
            background: #0f172a;
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-left: 4px solid var(--accent-cyan);
            border-radius: 8px;
            padding: 15px;
            font-family: 'Fira Code', monospace;
            font-size: 0.9rem;
            color: #e2e8f0;
            overflow-x: auto;
            margin-bottom: 15px;
            margin-top: 10px;
        }

        .step-title {
            color: var(--accent-cyan);
            font-weight: 800;
            margin-top: 40px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(56, 189, 248, 0.2);
            padding-bottom: 10px;
        }
        
        .step-number {
            background: rgba(56, 189, 248, 0.2);
            color: var(--accent-cyan);
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        /* Estilos para el form de práctica */
        .form-control, .form-select {
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(0,0,0,0.5);
            border-color: var(--accent-cyan);
            color: white;
            box-shadow: 0 0 10px rgba(56, 189, 248, 0.2);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-main mb-4">
        <div class="container-fluid px-lg-3">
            <a href="index.php" class="navbar-brand fw-bold text-white fs-4 d-flex align-items-center text-decoration-none">
                <i class="fas fa-arrow-left text-info me-3 fs-5 transition" title="Volver al inicio"></i>
                <div class="bg-info bg-opacity-10 p-2 rounded-3 me-3 border border-info border-opacity-25 d-flex align-items-center justify-content-center">
                    <i class="fas fa-code text-info"></i>
                </div>
                Laboratorio<span class="fw-light opacity-50 ms-2 d-none d-sm-inline">PHP Paso a Paso</span>
            </a>
        </div>
    </nav>

    <div class="container pb-5" style="max-width: 1400px;">
        <div class="row g-4">
            
            <div class="col-lg-7">
                <div class="box-glass">
                    <h3 class="fw-bold mb-3"><i class="fas fa-rocket text-warning me-2"></i>Tu Primer Sistema en PHP</h3>
                    <p class="text-white-50 lh-lg">¡Hola! Si es tu primera vez escribiendo código, no te preocupes en absoluto. Todos empezamos desde cero. Hoy vamos a construir la lógica de un "Sistema de Ventas de Entradas" juntos, paso a pasito.</p>
                    
                    <div class="p-4 mb-4 mt-4 rounded-4" style="background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.3);">
                        <h5 class="text-warning fw-bold mb-3"><i class="fas fa-star me-2"></i>Las 3 Reglas de Oro de PHP</h5>
                        <ol class="text-white-50 mb-0 lh-lg">
                            <li class="mb-2"><strong class="text-white">Las variables (Cajitas mágicas):</strong> En programación no escribimos números fijos directamente (como "50000"). Guardamos los datos en "cajitas" llamadas variables para poder reutilizarlas. En PHP, <strong>todas las variables empiezan con el símbolo <code>$</code></strong> (Ej: <code>$subtotal</code>).</li>
                            <li class="mb-2"><strong class="text-white">El signo igual (=):</strong> En la escuela significa "resultado". <strong>En PHP NO.</strong> En PHP significa "Guardar adentro de". Si escribís <code>$total = 100</code>, le estás diciendo a la compu: <em>"Guardá el número 100 adentro de la cajita $total"</em>.</li>
                            <li><strong class="text-white">El punto y coma (;):</strong> Es el punto final de una oración. Le avisa a PHP que terminaste de darle esa instrucción. Si te lo olvidás, el sistema tira error.</li>
                        </ol>
                    </div>

                    <h5 class="step-title"><span class="step-number">1</span> Entendiendo la Matemática</h5>
                    <p class="text-white-50">Antes de programar, tenemos que saber qué queremos calcular. Si alguien compra <strong>2 entradas CAMPO ($50.000)</strong>:</p>
                    <ul class="text-white-50">
                        <li><strong>Subtotal:</strong> 2 x $50.000 = $100.000.</li>
                        <li><strong>Neto (Sin IVA):</strong> El precio dividido por 1.21 ($82.644,63).</li>
                        <li><strong>IVA:</strong> La diferencia entre los $100.000 y el Neto ($17.355,37).</li>
                        <li><strong>Fee (5%):</strong> Un recargo del 5% sobre el Subtotal ($5.000).</li>
                        <li><strong>Total a Pagar:</strong> $100.000 + $5.000 = $105.000.</li>
                    </ul>

                    <h5 class="step-title"><span class="step-number">2</span> Atrapando los datos del usuario</h5>
                    <p class="text-white-50">Cuando el usuario llena el formulario y toca "Calcular", los datos viajan ocultos. PHP usa un recolector especial llamado <code>$_POST</code> para atraparlos. Nosotros los agarramos y los guardamos en nuestras "cajitas" (variables).</p>
                    <div class="code-box">
$nombre = $_POST['nombre_asistente'];<br>
$tipo   = $_POST['tipo_entrada'];<br>
$cant   = $_POST['cantidad_entradas'];
                    </div>

                    <h5 class="step-title"><span class="step-number">3</span> ¿Campo o VIP? (La Decisión)</h5>
                    <p class="text-white-50">Usamos la estructura <code>if</code> (que en inglés significa "Si pasa esto...") para que la computadora sepa qué precio cobrar según lo que eligió el cliente.</p>
                    <div class="code-box">
if ($tipo == "CAMPO") {<br>
&nbsp;&nbsp;&nbsp;&nbsp;$precio_unitario = 50000;<br>
} else {<br>
&nbsp;&nbsp;&nbsp;&nbsp;$precio_unitario = 100000;<br>
}
                    </div>

                    <h5 class="step-title"><span class="step-number">4</span> Traducción Humano ➡️ Computadora</h5>
                    <p class="text-white-50 mb-4">Ahora vamos a decirle a PHP que haga las cuentas que hicimos en el Paso 1, usando los símbolos matemáticos de la computadora.</p>

                    <div class="mb-4 p-3 rounded-3" style="background: rgba(255,255,255,0.02); border-left: 3px solid var(--accent-cyan);">
                        <strong class="text-info d-block mb-1">A) "Subtotal: Multiplico el precio por la cantidad"</strong>
                        <span class="text-white-50 small">La computadora usa el asterisco (<code>*</code>) para multiplicar.</span>
                        <div class="code-box">$subtotal = $precio_unitario * $cant;</div>
                        <span class="text-white-50 small fst-italic"><i class="fas fa-robot me-1"></i> "PHP, multiplicá el precio por la cantidad y guardá el resultado en $subtotal".</span>
                    </div>

                    <div class="mb-4 p-3 rounded-3" style="background: rgba(255,255,255,0.02); border-left: 3px solid var(--accent-cyan);">
                        <strong class="text-info d-block mb-1">B) "Neto (Sin IVA): Divido el subtotal por 1.21"</strong>
                        <span class="text-white-50 small">La computadora usa la barra inclinada (<code>/</code>) para dividir.</span>
                        <div class="code-box">$neto = $subtotal / 1.21;</div>
                        <span class="text-white-50 small fst-italic"><i class="fas fa-robot me-1"></i> "PHP, agarrá el $subtotal, dividilo por 1.21 y guardalo en $neto".</span>
                    </div>

                    <div class="mb-4 p-3 rounded-3" style="background: rgba(255,255,255,0.02); border-left: 3px solid var(--accent-cyan);">
                        <strong class="text-info d-block mb-1">C) "IVA: Al subtotal le resto el Neto"</strong>
                        <span class="text-white-50 small">La computadora usa el guion (<code>-</code>) para restar.</span>
                        <div class="code-box">$iva = $subtotal - $neto;</div>
                        <span class="text-white-50 small fst-italic"><i class="fas fa-robot me-1"></i> "PHP, al $subtotal restale el $neto, y guardalo en $iva".</span>
                    </div>

                    <div class="mb-4 p-3 rounded-3" style="background: rgba(255,255,255,0.02); border-left: 3px solid var(--accent-cyan);">
                        <strong class="text-info d-block mb-1">D) "Fee (5%): Saco el 5% del subtotal"</strong>
                        <span class="text-white-50 small">Para sacar un porcentaje, multiplicamos por decimales (5% es 0.05).</span>
                        <div class="code-box">$fee = $subtotal * 0.05;</div>
                        <span class="text-white-50 small fst-italic"><i class="fas fa-robot me-1"></i> "PHP, multiplicá el $subtotal por 0.05, y guardalo en $fee".</span>
                    </div>

                    <div class="mb-4 p-3 rounded-3" style="background: rgba(255,255,255,0.02); border-left: 3px solid var(--accent-cyan);">
                        <strong class="text-info d-block mb-1">E) "Total a Pagar: Sumo el subtotal más el Fee"</strong>
                        <span class="text-white-50 small">La computadora usa el signo más (<code>+</code>) para sumar.</span>
                        <div class="code-box">$total_final = $subtotal + $fee;</div>
                        <span class="text-white-50 small fst-italic"><i class="fas fa-robot me-1"></i> "PHP, sumá el $subtotal y el $fee, y guardá el gran final en $total_final".</span>
                    </div>

                    <h5 class="step-title"><span class="step-number">5</span> Mostrar el resultado</h5>
                    <p class="text-white-50">Por último, usamos la palabra <code>echo</code> para pedirle a PHP que "hable" y muestre el resultado en la pantalla. Usamos <code>number_format()</code> para que los números queden prolijos con puntos de miles y comas de centavos.</p>
                    <div class="code-box">
echo "Total a pagar: $" . number_format($total_final, 2, ',', '.');
                    </div>
                    
                    <div class="alert alert-success bg-success bg-opacity-10 border border-success border-opacity-25 text-white mt-4">
                        <i class="fas fa-check-circle text-success me-2"></i><strong>¡Felicidades!</strong> Acabás de entender la lógica central de la programación de sistemas de ventas.
                    </div>

                </div>
            </div>

            <div class="col-lg-5">
                <div class="box-glass border-info border-opacity-50" style="position: sticky; top: 30px;">
                    <h5 class="fw-bold text-info mb-4"><i class="fas fa-gamepad me-2"></i>Zona de Práctica</h5>
                    <p class="small text-white-50 mb-4">Probá el formulario. Al hacer clic en Calcular, el código PHP de esta misma página atrapará los datos y ejecutará todas las instrucciones que leíste a la izquierda.</p>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label text-white-50 fw-bold small text-uppercase">Nombre del Asistente</label>
                            <input type="text" class="form-control py-2" name="nombre_asistente" placeholder="Ej. Ana Pérez" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-white-50 fw-bold small text-uppercase">Tipo de Entrada</label>
                            <select class="form-select py-2" name="tipo_entrada" required>
                                <option value="CAMPO">Campo ($50.000)</option>
                                <option value="VIP">VIP ($100.000)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white-50 fw-bold small text-uppercase">Cantidad de Entradas</label>
                            <input type="number" class="form-control py-2" name="cantidad_entradas" min="1" value="1" required>
                        </div>

                        <button type="submit" class="btn btn-info w-100 py-3 fw-bold shadow-sm rounded-3" style="letter-spacing: 1px;">
                            <i class="fas fa-cogs me-2"></i>EJECUTAR PHP
                        </button>
                    </form>

                    <?php
                    // Verificamos si alguien apretó el botón del formulario
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        
                        // 1. Atrapamos los datos
                        $nombre = $_POST['nombre_asistente'];
                        $tipo   = $_POST['tipo_entrada'];
                        $cant   = $_POST['cantidad_entradas'];

                        // 2. Averiguamos el precio unitario
                        if ($tipo == "CAMPO") {
                            $precio_unitario = 50000;
                        } else {
                            $precio_unitario = 100000;
                        }

                        // 3. Hacemos las cuentas matemáticas paso a paso
                        $subtotal = $precio_unitario * $cant;
                        $neto = $subtotal / 1.21;
                        $iva  = $subtotal - $neto;
                        $fee = $subtotal * 0.05;
                        $total_final = $subtotal + $fee;

                        // 4. Mostramos el resultado en una cajita linda
                        echo '<div class="mt-4 p-4 rounded-4" style="background: rgba(74, 222, 128, 0.05); border: 1px solid rgba(74, 222, 128, 0.3); box-shadow: 0 10px 30px rgba(0,0,0,0.2);">';
                        echo '<h6 class="text-success fw-bold border-bottom border-success border-opacity-25 pb-3 mb-3"><i class="fas fa-terminal me-2"></i>Resultado de Servidor (PHP):</h6>';
                        echo '<div class="text-white" style="font-family: \'Fira Code\', monospace; font-size: 0.95rem; line-height: 1.8;">';
                        
                        echo 'Asistente: <span class="text-info fw-bold">' . htmlspecialchars($nombre) . '</span><br>';
                        echo 'Ticket: <span class="text-warning fw-bold">' . $cant . 'x ' . $tipo . '</span><br>';
                        echo '<span class="text-secondary">---------------------------</span><br>';
                        
                        echo '<div class="d-flex justify-content-between"><span>Neto (s/IVA):</span> <span>$' . number_format($neto, 2, ',', '.') . '</span></div>';
                        echo '<div class="d-flex justify-content-between"><span>IVA (21%):</span> <span>$' . number_format($iva, 2, ',', '.') . '</span></div>';
                        echo '<div class="d-flex justify-content-between text-warning"><span>Fee (5%):</span> <span>$' . number_format($fee, 2, ',', '.') . '</span></div>';
                        
                        echo '<span class="text-secondary">---------------------------</span><br>';
                        echo '<div class="d-flex justify-content-between text-success mt-2"><strong class="fs-5">TOTAL:</strong> <strong class="fs-5">$' . number_format($total_final, 2, ',', '.') . '</strong></div>';
                        
                        echo '</div></div>';
                    }
                    ?>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // 1. Bloquear el clic derecho (menú contextual)
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    }, false);

    // 2. Bloquear atajos de teclado para herramientas de desarrollador
    document.onkeydown = function(e) {
        // Bloquear F12
        if (e.keyCode == 123) { 
            return false; 
        }
        // Bloquear Ctrl + Shift + I (Inspector), C (Consola), J (Descargas/Consola)
        if (e.ctrlKey && e.shiftKey && [73, 67, 74].includes(e.keyCode)) { 
            return false; 
        }
        // Bloquear Ctrl + U (Ver código fuente)
        if (e.ctrlKey && e.keyCode == 85) { 
            return false; 
        }
    };
</script>
</body>
</html>