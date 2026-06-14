<?php
$seccion = $_GET["seccion"] ?? "";
$nombre = $_POST["nombre"] ?? "";
$correo = $_POST["correo"] ?? "";
$celular = $_POST["celular"] ?? "";
$mensaje = $_POST["mensaje"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">  <!-- lenguaje -->
<head>
    <meta charset="UTF-8"> <!-- limite de caracteres "include ñ, tildes" -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--TITULO DE LA PAGINA WEB-->
    <title>Página web con PHP - El Precio del Mañana</title>
    <link rel="stylesheet" href="css/style.css" as="style" />
</head>
<body>
   <!--BARRA DE NAVEGACION-->
    <nav >
        <a href="index.php?seccion=Inicio">Inicio</a>
        <a href="index.php?seccion=Unidades">Unidades</a>
        <a href="index.php?seccion=Contacto">Contacto</a>
    </nav>

    <?php if ($seccion): ?>
    <section class="mensaje-get">
        <h2>Sección seleccionada</h2>
        <p>Se ha seleccionado la sección: <strong><?= htmlspecialchars($seccion) ?></strong></p>
    </section>
    <?php endif; ?>

    <!--TITULO-->
    <header><!---->
        <img src="Imagenes/PortadaPm2.jpg" alt="Portada de la película">
        <h1 class= "Titulo"> 
        EL PRECIO <br> DEL <br> MAÑANA</h1> 
    <!-- Utilizar un h1 por documento html-->  
    </header>
     

    <!--Datos Personales-->
    <section id="SOBRE LA PELICULA">  
        <!--SOBRE MI-->
        <h2 class="SOBRELAPELICULA"> SOBRE LA PELICULA </h2>
        <p>La historia se desarrolla en un futuro distópico donde 
            el tiempo es la moneda. Los humanos fueron modificados genéticamente para dejar de envejecer a los 25 años, pero desde ese momento tienen solo un año más de vida marcado en su brazo.
            Para seguir viviendo,  necesitan ganar, robar o que alguien les regale tiempo.
            Los ricos pueden vivir siglos porque acumulan miles de años en su cuenta. Los pobres, en cambio, viven al día literalmente, 
            y si se quedan sin tiempo... mueren en el instante.</p>

        <p>Will Salas (Timberlake) es un joven pobre que un día se encuentra con un hombre millonario que está cansado de vivir. Ese hombre le transfiere más de un siglo de tiempo antes de morir. Will decide usar ese tiempo para ir a la zona de los ricos y desafiar al sistema.
            Ahí conoce a Sylvia (Seyfried), la hija de uno de los hombres más poderosos. Juntos terminan convirtiéndose en una especie de Robin Hood modernos, robando tiempo a los ricos para dárselo a los pobres.
            Todo mientras un agente de la ley (Timekeeper) los persigue sin descanso.</p>

        <p>La película es básicamente una crítica al capitalismo y la desigualdad social: unos pocos tienen todo el tiempo del mundo 
            mientras otros mueren por falta de recursos. Es una metáfora bastante directa sobre la distribución de la riqueza.</p>
    </section>

    <!--GALERIA DE IMAGENES-->
    <section id="ESCENAS">
        <h2 class="Galeria">ESCENAS IMPACTANTES</h2>
        <img src="Imagenes/ESC1.webp" alt="Escena 1" width="400" height="300">
        <img src="Imagenes/ESC2.jpg" alt="Escena 2" width="400" height="300">
        <img src="Imagenes/ESC3.JPG" alt="Escena 3" width="400" height="300">
        <img src="Imagenes/ESC4.jpg" alt="Escena 4" width="450" height="300">
    </section>
    
    <!--INFORMACION-->
    <main>
     <h2 class="Informacion">TRAILER</h2>

     <section id="TRAILER">
        <h4 class="Informacionh4">
        <img src="Imagenes/Trairle.webp" alt="Trailer">
        <div>
        <a href="https://youtu.be/h7DGhxr8xU8?si=c_M8AYpvz7BaHIP-" target="_blank">Ver Trailer</a>
        </div>
        </h4>
    </section>
    </main>

    <!-- CONTACTO PERSONAL-->
    <section id="CONTACTO">
        <h2 class="Contactos">ENTRADAS... COMPRAS ONLINE</h2>

        <div class="contenedor">
            <div class="contacto-icono">
                <img src="Imagenes/Iconos/user.png" alt="usuario" width="120" height="90">
            </div>

            <form method="POST" action="index.php">
                <fieldset>
                    <div>
                        <label for="nombre">Nombre:</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Nombre">
                    </div>
                    <div>
                        <label for="correo">Email:</label>
                        <input type="email" id="correo" name="correo" placeholder="@Email.com">
                    </div>
                    <div>
                        <label for="celular">Celular:</label>
                        <input type="text" id="celular" name="celular" placeholder="0987654321">
                    </div>
                    <div>
                        <label for="mensaje">Mensajes</label>
                        <textarea name="mensaje" id="mensaje"></textarea>
                    </div>
                    <div>
                        <button type="submit" style="background-color: green; color: white; padding: 10px; width: 100%;">Enviar</button>
                    </div>
                </fieldset>
            </form>

            <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
            <section class="mensaje-post">
                <h2>Datos enviados</h2>
                <p><strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?></p>
                <p><strong>Correo:</strong> <?= htmlspecialchars($correo) ?></p>
                <p><strong>Celular:</strong> <?= htmlspecialchars($celular) ?></p>
                <p><strong>Mensaje:</strong> <?= nl2br(htmlspecialchars($mensaje)) ?></p>
            </section>
            <?php endif; ?>
        </div>
    </section>

    <!--PIE DE PAGINA-->
    <footer>
        <p>Página creada por Josue Chichanda (Mi Pelicula Favorita)</p>
    </footer>
   
</body>
</html>

