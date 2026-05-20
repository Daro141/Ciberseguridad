<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) { header("Location: ../login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML Desde Cero // CyberLab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root { --bg-deep: #020617; --glass-base: rgba(15, 23, 42, 0.65); --glass-border: rgba(255, 255, 255, 0.08); --accent-html: #f97316; --text-main: #f8fafc; }
        body { background-color: var(--bg-deep); color: var(--text-main); font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.7; }
        .box-glass { background: var(--glass-base); border: 1px solid var(--glass-border); border-radius: 20px; padding: 40px; backdrop-filter: blur(16px); margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .code-box { background: #0d1117; border: 1px solid #30363d; padding: 20px; border-radius: 12px; font-family: 'Fira Code', monospace; color: #e6edf3; font-size: 1rem; margin: 20px 0; overflow-x: auto; box-shadow: inset 0 0 15px rgba(0,0,0,0.5); }
        .keyword { color: #ff7b72; } /* etiquetas de apertura/cierre */
        .attribute { color: #79c0ff; } /* atributos como href, src */
        .string { color: #a5d6ff; } /* valores entre comillas */
        .comment { color: #8b949e; font-style: italic; } /* comentarios */
        
        .concept-badge { display: inline-block; background: rgba(249, 115, 22, 0.15); color: #fdba74; padding: 5px 12px; border-radius: 50px; font-size: 0.8rem; font-weight: bold; border: 1px solid rgba(249, 115, 22, 0.3); margin-bottom: 15px; }
        .tip-box { background: rgba(249, 115, 22, 0.1); border-left: 4px solid #f97316; padding: 15px 20px; border-radius: 0 8px 8px 0; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container py-5 max-w-4xl">
        
        <div class="d-flex justify-content-between align-items-center mb-5 pb-3 border-bottom border-secondary border-opacity-25">
            <div>
                <h2 class="fw-bold m-0" style="color: var(--accent-html);"><i class="fab fa-html5 me-3"></i>Curso: HTML Absoluto Desde Cero</h2>
                <p class="text-white-50 mt-2 mb-0">El primer paso obligado para crear cualquier página web.</p>
            </div>
            <a href="index.php" class="btn btn-outline-light rounded-pill px-4"><i class="fas fa-home me-2"></i>Ir al Panel</a>
        </div>

        <div class="box-glass">
            <span class="concept-badge"><i class="fas fa-building me-2"></i>MÓDULO 1: ¿Qué es HTML?</span>
            <h3 class="fw-bold mb-4">Los ladrillos de Internet</h3>
            
            <p>Si una página web fuera una casa, <strong>HTML sería los ladrillos, las paredes y los cimientos</strong>. No le da color (de eso se encarga CSS) y no le da electricidad ni agua (de eso se encarga PHP), solo arma la estructura vacía.</p>
            
            <p><strong>Dato importantísimo:</strong> HTML <em>no es</em> un lenguaje de programación. No sabe hacer cálculos matemáticos ni tomar decisiones lógicas. Es un lenguaje de <strong>marcado</strong>. Su único trabajo es decirle al navegador: <em>"Esto es un título, esto es un párrafo, y esto es una imagen"</em>.</p>

            <div class="tip-box">
                <i class="fas fa-lightbulb text-warning me-2"></i><strong>El concepto de Etiqueta (Tag):</strong> HTML funciona encerrando el texto entre "etiquetas". Casi todas las etiquetas tienen un inicio <code>&lt;etiqueta&gt;</code> y un final con una barrita inclinada <code>&lt;/etiqueta&gt;</code>.
            </div>

            <h5 class="fw-bold mt-4 mb-3">La estructura de TODO archivo web:</h5>
            <div class="code-box">
<span class="keyword">&lt;!DOCTYPE html&gt;</span> <span class="comment">&lt;!-- Le avisa al navegador que esto es HTML5 moderno --&gt;</span><br>
<span class="keyword">&lt;html&gt;</span><br><br>

&nbsp;&nbsp;<span class="keyword">&lt;head&gt;</span><br>
&nbsp;&nbsp;&nbsp;&nbsp;<span class="comment">&lt;!-- El HEAD es el cerebro. Acá va info oculta, como el título de la pestaña --&gt;</span><br>
&nbsp;&nbsp;&nbsp;&nbsp;<span class="keyword">&lt;title&gt;</span>Mi Primera Web<span class="keyword">&lt;/title&gt;</span><br>
&nbsp;&nbsp;<span class="keyword">&lt;/head&gt;</span><br><br>

&nbsp;&nbsp;<span class="keyword">&lt;body&gt;</span><br>
&nbsp;&nbsp;&nbsp;&nbsp;<span class="comment">&lt;!-- El BODY es el cuerpo. TODO lo que pongas acá se va a ver en la pantalla --&gt;</span><br>
&nbsp;&nbsp;&nbsp;&nbsp;<span class="keyword">&lt;h1&gt;</span>¡Hola Mundo!<span class="keyword">&lt;/h1&gt;</span><br>
&nbsp;&nbsp;<span class="keyword">&lt;/body&gt;</span><br><br>

<span class="keyword">&lt;/html&gt;</span>
            </div>
        </div>

        <div class="box-glass">
            <span class="concept-badge"><i class="fas fa-font me-2"></i>MÓDULO 2: Textos y Títulos</span>
            <h3 class="fw-bold mb-4">Escribiendo nuestro contenido</h3>
            
            <p>Para que el texto no aparezca todo pegado, usamos etiquetas específicas que le dan significado a las palabras.</p>

            <div class="code-box">
<span class="comment">&lt;!-- Encabezados: Van del h1 (más grande e importante) al h6 (más chico) --&gt;</span><br>
<span class="keyword">&lt;h1&gt;</span>Este es el título principal de la noticia<span class="keyword">&lt;/h1&gt;</span><br>
<span class="keyword">&lt;h2&gt;</span>Este es un subtítulo<span class="keyword">&lt;/h2&gt;</span><br><br>

<span class="comment">&lt;!-- Párrafos: La letra "p" separa bloques de texto largo --&gt;</span><br>
<span class="keyword">&lt;p&gt;</span>Este es un párrafo común y corriente. Si escribo mucho texto, la etiqueta p se encarga de darle espacio arriba y abajo para que no se pegue con lo demás.<span class="keyword">&lt;/p&gt;</span><br><br>

<span class="comment">&lt;!-- Destacados: Negritas y Cursivas --&gt;</span><br>
<span class="keyword">&lt;p&gt;</span>Cuidado, esto es <span class="keyword">&lt;strong&gt;</span>MUY IMPORTANTE<span class="keyword">&lt;/strong&gt;</span> y esto está en <span class="keyword">&lt;em&gt;</span>cursiva<span class="keyword">&lt;/em&gt;</span>.<span class="keyword">&lt;/p&gt;</span>
            </div>
        </div>

        <div class="box-glass">
            <span class="concept-badge"><i class="fas fa-link me-2"></i>MÓDULO 3: Enlaces e Imágenes</span>
            <h3 class="fw-bold mb-4">Conectando internet</h3>
            
            <p>Hasta ahora solo tenemos texto aburrido. Lo que hizo famoso a internet fue la capacidad de hacer "clic" e ir a otro lado (los famosos hipervínculos).</p>

            <div class="tip-box border-warning" style="background: rgba(250, 204, 21, 0.1);">
                <i class="fas fa-tag text-warning me-2"></i><strong>El concepto de Atributo:</strong> Algunas etiquetas necesitan información extra para funcionar. A esa info se le llama "atributo" y va siempre <em>dentro</em> de la etiqueta de apertura.
            </div>

            <div class="code-box">
<span class="comment">&lt;!-- ENLACES: Usamos la etiqueta 'a' (de anchor). Necesita el atributo 'href' para saber a dónde ir --&gt;</span><br>
<span class="keyword">&lt;a</span> <span class="attribute">href=</span><span class="string">"https://google.com"</span><span class="keyword">&gt;</span>Hacé clic acá para ir a Google<span class="keyword">&lt;/a&gt;</span><br><br>

<span class="comment">&lt;!-- IMÁGENES: Usamos la etiqueta 'img'. Necesita el atributo 'src' para saber de dónde sacar la foto. --&gt;</span><br>
<span class="comment">&lt;!-- ATENCIÓN: ¡La etiqueta img es especial y NO tiene etiqueta de cierre! --&gt;</span><br>
<span class="keyword">&lt;img</span> <span class="attribute">src=</span><span class="string">"mifoto.jpg"</span> <span class="attribute">alt=</span><span class="string">"Una foto de mi perro"</span><span class="keyword">&gt;</span>
            </div>
        </div>

        <div class="box-glass border-info">
            <span class="concept-badge text-info border-info" style="background: rgba(14, 165, 233, 0.1);"><i class="fas fa-keyboard me-2"></i>MÓDULO 4: Formularios (El puente a PHP)</span>
            <h3 class="fw-bold mb-4">Recolectando datos del usuario</h3>
            
            <p>Los formularios son cruciales en Ciberseguridad y Desarrollo. Es la forma en la que el usuario escribe un dato (ej. una contraseña) para enviárselo a la cocina (nuestro servidor PHP).</p>

            <div class="code-box">
<span class="comment">&lt;!-- Todo el formulario va dentro de la etiqueta form --&gt;</span><br>
<span class="keyword">&lt;form&gt;</span><br><br>

&nbsp;&nbsp;<span class="comment">&lt;!-- Un campo de texto normal para el usuario --&gt;</span><br>
&nbsp;&nbsp;<span class="keyword">&lt;label&gt;</span>Nombre:<span class="keyword">&lt;/label&gt;</span><br>
&nbsp;&nbsp;<span class="keyword">&lt;input</span> <span class="attribute">type=</span><span class="string">"text"</span> <span class="attribute">placeholder=</span><span class="string">"Escribí tu nombre..."</span><span class="keyword">&gt;</span><br><br>

&nbsp;&nbsp;<span class="comment">&lt;!-- Un campo tipo password (oculta las letras con puntitos) --&gt;</span><br>
&nbsp;&nbsp;<span class="keyword">&lt;label&gt;</span>Contraseña:<span class="keyword">&lt;/label&gt;</span><br>
&nbsp;&nbsp;<span class="keyword">&lt;input</span> <span class="attribute">type=</span><span class="string">"password"</span><span class="keyword">&gt;</span><br><br>

&nbsp;&nbsp;<span class="comment">&lt;!-- El botón para enviar los datos --&gt;</span><br>
&nbsp;&nbsp;<span class="keyword">&lt;button</span> <span class="attribute">type=</span><span class="string">"submit"</span><span class="keyword">&gt;</span>Ingresar<span class="keyword">&lt;/button&gt;</span><br><br>

<span class="keyword">&lt;/form&gt;</span>
            </div>
        </div>

        <div class="text-center mt-5 mb-5">
            <h4 class="fw-bold text-warning mb-3"><i class="fas fa-check-circle me-2"></i>¡Primera etapa superada!</h4>
            <p class="text-white-50 mb-4">Ahora que ya sabés cómo construir la estructura de una web con HTML, estás listo para darle vida e inteligencia en el servidor.</p>
            <a href="tutorial_php.php" class="btn btn-outline-warning fw-bold text-warning px-5 py-3 rounded-pill shadow-lg" style="letter-spacing: 1px;">IR AL CURSO DE PHP <i class="fas fa-arrow-right ms-2"></i></a>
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