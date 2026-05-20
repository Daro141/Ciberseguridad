<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Desde Cero // CyberLab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root { --bg-deep: #020617; --glass-base: rgba(15, 23, 42, 0.65); --glass-border: rgba(255, 255, 255, 0.08); --accent-php: #8b5cf6; --text-main: #f8fafc; }
        body { background-color: var(--bg-deep); color: var(--text-main); font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.7; }
        .box-glass { background: var(--glass-base); border: 1px solid var(--glass-border); border-radius: 20px; padding: 40px; backdrop-filter: blur(16px); margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .code-box { background: #0d1117; border: 1px solid #30363d; padding: 20px; border-radius: 12px; font-family: 'Fira Code', monospace; color: #e6edf3; font-size: 1rem; margin: 20px 0; overflow-x: auto; box-shadow: inset 0 0 15px rgba(0,0,0,0.5); }
        .keyword { color: #ff7b72; } /* tags y keywords */
        .string { color: #a5d6ff; } /* strings */
        .variable { color: #79c0ff; } /* variables */
        .comment { color: #8b949e; font-style: italic; } /* comentarios */
        
        .concept-badge { display: inline-block; background: rgba(139, 92, 246, 0.15); color: #c4b5fd; padding: 5px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: bold; border: 1px solid rgba(139, 92, 246, 0.3); margin-bottom: 15px; }
        .tip-box { background: rgba(59, 130, 246, 0.1); border-left: 4px solid #3b82f6; padding: 15px 20px; border-radius: 0 8px 8px 0; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container py-5 max-w-4xl">
        
        <div class="d-flex justify-content-between align-items-center mb-5 pb-3 border-bottom border-secondary border-opacity-25">
            <div>
                <h2 class="fw-bold m-0" style="color: var(--accent-php);"><i class="fab fa-php me-3"></i>Curso: PHP Absoluto Desde Cero</h2>
                <p class="text-white-50 mt-2 mb-0">No necesitás conocimientos previos. Vamos paso a paso.</p>
            </div>
            <a href="index.php" class="btn btn-outline-light rounded-pill px-4"><i class="fas fa-home me-2"></i>Ir al Panel</a>
        </div>

        <div class="box-glass">
            <span class="concept-badge"><i class="fas fa-server me-2"></i>MÓDULO 1: ¿Qué es PHP?</span>
            <h3 class="fw-bold mb-4">El Cerebro Detrás de la Web</h3>
            
            <p>Imaginá que un sitio web es un restaurante. <strong>HTML</strong> es el menú y la decoración que ven los clientes (lo que llamamos <em>Frontend</em>). Pero <strong>PHP</strong> es el cocinero que está escondido en la cocina (el <em>Servidor</em> o <em>Backend</em>).</p>
            
            <p>PHP recibe los pedidos (ej. cuando hacés clic en "Iniciar Sesión"), revisa los ingredientes en la despensa (la Base de Datos), prepara la respuesta y se la entrega al cliente. <strong>El cliente nunca ve a PHP trabajar, solo recibe el resultado final.</strong></p>

            

            <div class="tip-box">
                <i class="fas fa-lightbulb text-info me-2"></i><strong>Regla de Oro:</strong> Para que el servidor sepa que debe empezar a "cocinar" (procesar código), TODO nuestro código PHP debe estar encerrado entre dos etiquetas especiales.
            </div>

            <h5 class="fw-bold mt-4 mb-3">Tu primer código:</h5>
            <div class="code-box">
<span class="keyword">&lt;?php</span><br>
<span class="comment">&nbsp;&nbsp;// Todo lo que escribas acá adentro es procesado por PHP.</span><br>
<span class="comment">&nbsp;&nbsp;// La instrucción 'echo' sirve para escupir o imprimir un texto en pantalla.</span><br><br>
&nbsp;&nbsp;<span class="keyword">echo</span> <span class="string">"¡Hola Mundo, estoy programando!"</span>;<br>
<span class="keyword">?&gt;</span>
            </div>
            <p class="small text-white-50"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Nota: Fijate que al final de la instrucción <code>echo</code> pusimos un punto y coma (<code>;</code>). En PHP, <strong>siempre</strong> debés terminar una orden con punto y coma. Es como el punto final de una oración.</p>
        </div>

        <div class="box-glass">
            <span class="concept-badge"><i class="fas fa-memory me-2"></i>MÓDULO 2: Variables y Memoria RAM</span>
            <h3 class="fw-bold mb-4">Guardando información en cajitas</h3>
            
            <p>En programación, una <strong>Variable</strong> es como una caja vacía donde podemos guardar datos (un número, una palabra, una contraseña). Cuando creamos una variable, PHP le pide prestado un pedacito de la <strong>Memoria RAM</strong> de la computadora para guardar ese dato temporalmente.</p>
            
            <p>Para crear una caja (variable) en PHP, solo tenés que inventar un nombre y ponerle el signo de dólar (<code>$</code>) adelante.</p>

            <div class="code-box">
<span class="keyword">&lt;?php</span><br>
&nbsp;&nbsp;<span class="comment">// 1. Guardamos texto (se llama String y va entre comillas)</span><br>
&nbsp;&nbsp;<span class="variable">$nombre</span> = <span class="string">"Messi"</span>;<br><br>

&nbsp;&nbsp;<span class="comment">// 2. Guardamos números enteros (se llaman Integer, sin comillas)</span><br>
&nbsp;&nbsp;<span class="variable">$edad</span> = <span class="keyword">36</span>;<br><br>

&nbsp;&nbsp;<span class="comment">// 3. Mostrar el contenido de las cajitas</span><br>
&nbsp;&nbsp;<span class="keyword">echo</span> <span class="variable">$nombre</span>;<br>
<span class="keyword">?&gt;</span>
            </div>

            <div class="tip-box border-warning">
                <i class="fas fa-link text-warning me-2"></i><strong>Unir cajitas (Concatenación)</strong><br>
                A veces queremos imprimir un texto mezclado con el valor de una variable. En PHP usamos el <strong>Punto (.)</strong> para pegar cosas.
                <br><br>
                <code><span class="keyword">echo</span> <span class="string">"El mejor jugador es "</span> . <span class="variable">$nombre</span>;</code>
                <br><em>Resultado en pantalla: El mejor jugador es Messi</em>
            </div>
        </div>

        <div class="box-glass">
            <span class="concept-badge"><i class="fas fa-calculator me-2"></i>MÓDULO 3: Matemáticas Básicas</span>
            <h3 class="fw-bold mb-4">Haciendo que la PC trabaje por nosotros</h3>
            
            <p>PHP es excelente calculando. Podemos usar los operadores matemáticos clásicos: suma (<code>+</code>), resta (<code>-</code>), multiplicación (<code>*</code>) y división (<code>/</code>).</p>

            <div class="code-box">
<span class="keyword">&lt;?php</span><br>
&nbsp;&nbsp;<span class="variable">$precio_producto</span> = <span class="keyword">1000</span>;<br>
&nbsp;&nbsp;<span class="variable">$impuesto</span> = <span class="keyword">210</span>;<br><br>
&nbsp;&nbsp;<span class="comment">// Creamos una nueva variable que guarda el resultado de la suma</span><br>
&nbsp;&nbsp;<span class="variable">$total_a_pagar</span> = <span class="variable">$precio_producto</span> + <span class="variable">$impuesto</span>;<br><br>
&nbsp;&nbsp;<span class="keyword">echo</span> <span class="string">"Tenés que pagar: $"</span> . <span class="variable">$total_a_pagar</span>;<br>
<span class="keyword">?&gt;</span>
            </div>
        </div>

        <div class="box-glass border-info">
            <span class="concept-badge text-info border-info" style="background: rgba(14, 165, 233, 0.1);"><i class="fas fa-code-branch me-2"></i>MÓDULO 4: Tomando Decisiones (If / Else)</span>
            <h3 class="fw-bold mb-4">Dándole inteligencia al programa</h3>
            
            <p>Un algoritmo tiene que saber tomar decisiones. Por ejemplo: <em>"Si el usuario es mayor de edad, dejalo entrar; si no, echalo"</em>. Para esto usamos la estructura <strong>if</strong> (que en inglés significa "Si pasa esto...") y <strong>else</strong> ("Sino...").</p>

            <div class="code-box">
<span class="keyword">&lt;?php</span><br>
&nbsp;&nbsp;<span class="variable">$edad_usuario</span> = <span class="keyword">16</span>;<br><br>
&nbsp;&nbsp;<span class="comment">// Evaluamos una condición entre paréntesis</span><br>
&nbsp;&nbsp;<span class="keyword">if</span> (<span class="variable">$edad_usuario</span> >= <span class="keyword">18</span>) {<br>
&nbsp;&nbsp;&nbsp;&nbsp;<span class="comment">// Si es verdadero, entra acá</span><br>
&nbsp;&nbsp;&nbsp;&nbsp;<span class="keyword">echo</span> <span class="string">"Bienvenido, podés entrar."</span>;<br>
&nbsp;&nbsp;} <span class="keyword">else</span> {<br>
&nbsp;&nbsp;&nbsp;&nbsp;<span class="comment">// Si es falso, entra acá</span><br>
&nbsp;&nbsp;&nbsp;&nbsp;<span class="keyword">echo</span> <span class="string">"Acceso denegado. Sos menor de edad."</span>;<br>
&nbsp;&nbsp;}<br>
<span class="keyword">?&gt;</span>
            </div>
            
            <h5 class="mt-4">Operadores de Comparación más usados:</h5>
            <ul class="text-white-75">
                <li><code>==</code> (Igual a)</li>
                <li><code>!=</code> (Distinto a)</li>
                <li><code>></code> (Mayor que)</li>
                <li><code><</code> (Menor que)</li>
            </ul>
        </div>

        <div class="text-center mt-5 mb-5">
            <h4 class="fw-bold text-warning mb-3"><i class="fas fa-dumbbell me-2"></i>¡Hora de practicar!</h4>
            <p class="text-white-50 mb-4">Ya sabés crear variables, sumar y tomar decisiones. Usá la Terminal Sandbox en el panel principal para probar tu propio código.</p>
            <a href="index.php" class="btn btn-warning fw-bold text-dark px-5 py-3 rounded-pill shadow-lg" style="letter-spacing: 1px;">IR A LA TERMINAL DE CÓDIGO</a>
        </div>

    </div>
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