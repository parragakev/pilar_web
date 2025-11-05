<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Euphoria — Home</title>
    <link rel="stylesheet" href="./css/styles.css" />
  </head>
  <body id="top">
    <header>
      <div class="container-nb topbar">
        <div class="logo">
          <a href="http://localhost/web/index.php">
            <img
              src="./assets/imagenes.jpg/logo.png"
              alt="Logo Euphoria"
              style="height: 90px"
            />
          </a>
        </div>
        <nav aria-label="Navegación principal">
          <ul>
            <li><a href="http://localhost/web/index.php">Home</a></li>
            <li><a href="http://localhost/web/pages/trama.php">Trama</a></li>
            <li><a href="http://localhost/web/pages/personajes.php">Personajes</a></li>
            <li><a href="http://localhost/web/pages/estetica.php">Estética</a></li>
            <li><a href="http://localhost/web/pages/musica.php">Música</a></li>
            <li><a href="http://localhost/web/pages/fans.php">Fans</a></li>
            <!-- En el header -->
            <?php if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true): ?>
        
            <!-- Si está logueado -->
            <li><strong>Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></strong></li>
            <li><a href="/web/php/logout.php">Cerrar Sesión</a></li>

            <?php else: ?>

            <!-- Si NO está logueado -->
            <li><a class="login-button" href="http://localhost/web/pages/contacto.php">Registrate</a></li>
            <li><a href="http://localhost/web/pages/login.php">Login</a></li>

          <?php endif; ?>
          </ul>
        </nav>
        <!--Comienzo busqueda-->
        <form action="php/buscador.php" method="GET" class="form-busqueda">
          <label for="busqueda" class="sr-only">Buscar personaje:</label> 
          <input type="search" id="busqueda" name="q" placeholder="Buscar personajes..." required>
          <button type="submit">Buscar</button>
        </form>
        <!--Fin busqueda-->
      </div>
    </header>

    <!-- HERO -->
    <section class="hero" aria-label="Imagen principal">
      <div
        class="hero-fig"
        style="background-image: url('./assets/imagenes.jpg/ruenueva.jpg')"
        role="img"
        aria-label="Rue en una fiesta, luz azul"
      ></div>
    </section>

    <!-- INTRO -->
    <section class="intro">
      <div class="container">
        <div class="intro-text">
          <p>
            <strong>EUPHORIA</strong> es una serie que retrata la intensidad de
            la adolescencia con una mirada cruda y visualmente impactante. Entre
            luces de neón, fiestas y silencios dolorosos, acompaña a Rue y a un
            grupo de jóvenes que buscan identidad, amor y escape en un mundo
            marcado por excesos, vulnerabilidad y sueños rotos. Un viaje
            emocional donde cada escena combina estética, música y emociones al
            límite.
          </p>
        </div>
      </div>
    </section>

    <section class="thumbs" aria-label="Acceso a momentos icónicos">
      <div class="row">
        <!-- Primer fila -->
        <a
          class="thumb"
          style="background-image: url('./assets/imagenes.jpg/fighthome.jpg')"
          href="./pages/trama.html#momentos"
          aria-label="Ir a momentos icónicos: Maddy vs Cassie"
        ></a>

        <a
          class="thumb"
          style="background-image: url('./assets/imagenes.jpg/juleshome.jpg')"
          href="./pages/trama.html#momentos"
          aria-label="Ir a momentos icónicos: Jules look"
        ></a>

        <!-- Segunda fila -->
        <a
          class="thumb"
          style="background-image: url('./assets/imagenes.jpg/home2.jpg')"
          href="./pages/trama.html#momentos"
          aria-label="Ir a momentos icónicos: Maquillaje icónico"
        ></a>

        <a
          class="thumb"
          style="
            background-image: url('./assets/imagenes.jpg/bathroomhome.jpg');
          "
          href="./pages/trama.html#momentos"
          aria-label="Ir a momentos icónicos: Escena del tren"
        ></a>
      </div>

      <div class="caption">
        Click acá para ver momentos icónicos de la serie
      </div>
    </section>

    <!-- seccion comentarios -->
    <?php
// Pega este bloque de código donde quieras que aparezca el formulario
// (Asegúrate de que session_start() ya fue llamado al inicio de la página)

// Comprobamos si el usuario está logueado
if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true):
?>

  <!-- Si ESTÁ logueado, muestra el formulario -->
    <div class="form-comentario-container">
      <h3>¡Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>! Dejá tu comentario:</h3>
      
      <form class="form-comentario" action="/web/php/enviar-comentario.php" method="POST">
        
        <label for="comentario" class="sr-only">Tu comentario:</label>
        <textarea 
          id="comentario" 
          name="comentario" 
          rows="5" 
          placeholder="Escribí tu opinión sobre la serie..." 
          required></textarea>
          
        <button type"submit">Enviar Comentario</button>
      </form>
    </div>

    <?php
    else:
    ?>

      <!-- Si NO está logueado, muestra un mensaje para que inicie sesión -->
      <div class="form-comentario-login">
        <p>
          <a href="http://localhost/web/pages/login.php">Iniciá sesión</a> para dejar tu comentario.
        </p>
      </div>

    <?php
    endif;
    ?>
  <!-- Fin seccion Comentarios  -->

    <footer>
      <div class="footer-wrap">
        <!-- Columna izquierda: logo + tagline -->
        <div class="footer-brand">
    
          <p>
            Serie de HBO que retrata adolescencia, identidad y vínculos con una
            estética audaz. Este sitio académico invita a analizar su
            <em>trama</em>, <em>estética</em> y <em>banda sonora</em>
            como recursos narrativos para comprender emociones, decisiones y
            consecuencias.
          </p>
        </div>

        <!-- Columna central: navegación -->
        <div class="footer-links">
          <h4>Explorar</h4>
          <ul>
            <li><a href="../pages/trama.html">Trama</a></li>
            <li><a href="../pages/personajes.html">Personajes</a></li>
            <li><a href="../pages/estetica.html">Estética</a></li>
            <li><a href="../pages/musica.html">Música</a></li>
            <li><a href="../pages/fans.html">Fans</a></li>
          </ul>
        </div>

        <!-- Columna derecha: redes -->
        <div class="footer-social">
          <h4>Seguí a Euphoria:</h4>
          <ul>
            <li>
              <a href="https://www.instagram.com/euphoria/" target="_blank"
                >Instagram</a
              >
            </li>
            <li>
              <a href="https://twitter.com/euphoriaHBO" target="_blank"
                >Twitter / X</a
              >
            </li>
            <li>
              <a href="https://www.youtube.com/@hbomax" target="_blank"
                >YouTube</a
              >
            </li>
            <li>
              <a href="https://www.hbomax.com" target="_blank">HBO Max</a>
            </li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>
          &copy; 2025 HBO. Todos los derechos reservados. | Fanpage creada con
          fines educativos
        </p>
      </div>
    </footer>
  </body>
</html>
