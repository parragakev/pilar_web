<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Euphoria — Trama</title>
    <link rel="stylesheet" href="../css/styles.css" />

    <style>
      .trama-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        width: 100%;
        align-items: start;
      }

      .left-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
      }

      .left-row figure,
      .right-col .panel {
        margin: 0;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid var(--line, #2a2d47);
      }

      .left-row img,
      .right-col img {
        width: 100%;
        height: 100%;
        object-fit: scale-down; /* evita deformaciones */
      }

      .right-col {
        display: grid;
        grid-template-rows: auto auto;
        gap: 24px;
      }

      .right-col .panel {
        display: flex;
        flex-direction: column;
        padding: 16px;
      }

      .media {
        margin-bottom: 10px;
        border-radius: 12px;
        overflow: hidden;
      }

      .media img {
        width: 100%;
        height: auto;
        object-fit: scale-down;
      }

      .left-row figure,
      .right-col .media {
        height: 100%; /* el contenedor siempre tiene alto */
        display: flex;
      }

      .left-row img,
      .right-col .media img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* se recorta para llenar, sin deformar */
      }

      @media (max-width: 980px) {
        .trama-grid {
          grid-template-columns: 1fr;
        }
        .left-row {
          grid-template-columns: 1fr;
        }
      }
    </style>
  </head>
  <body>
    <!-- HEADER -->
    <header>
      <div class="container-nb topbar">
        <div class="logo">
          <a href="http://localhost/web/index.php">
            <img
              src="../assets/imagenes.jpg/logo.png"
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
        <form action="../php/buscador.php" method="GET" class="form-busqueda">
          <label for="busqueda" class="sr-only">Buscar personaje:</label> 
          <input type="search" id="busqueda" name="q" placeholder="Buscar personajes..." required>
          <button type="submit">Buscar</button>
        </form>
        <!--Fin busqueda-->
      </div>
    </header>

    <main class="fullwidth">
      <h1 class="h1" style="padding: 16px"></h1>

      <div class="trama-grid">
     
        </div>

     <!-- Slider -->
     <section class="panel slider" id="momentos">
      <button class="slider-nav prev" aria-label="Anterior">‹</button>
    
      <div class="slides">
        <img src="../assets/imagenes.jpg/slider1.jpg" alt="Momento 1" class="slide is-active">
        <img src="../assets/imagenes.jpg/slider2.jpg" alt="Momento 2" class="slide">
        <img src="../assets/imagenes.jpg/slider3.jpg" alt="Momento 3" class="slide">
        <img src="../assets/imagenes.jpg/slider4.jpg" alt="Momento 4" class="slide">
        <img src="../assets/imagenes.jpg/slider5.jpg" alt="Momento 5" class="slide">
        <img src="../assets/imagenes.jpg/slider6.jpg" alt="Momento 6" class="slide">
      </div>
    
      <button class="slider-nav next" aria-label="Siguiente">›</button>
    
      <div class="slider-dots"></div>
    </section>

        <!-- Columna derecha -->
      <!-- ====== Historia + Conflictos lado a lado ====== -->
<section class="historia-conflictos">
  <div class="panel">
    <img src="../assets/imagenes.jpg/ruetrama.jpg" alt="Historia — imagen" />
    <div class="texto">
      <h3>HISTORIA</h3>
      <p>
        <strong>Euphoria</strong> sigue a Rue Bennett y a un grupo de adolescentes de East Highland
        en su tránsito hacia la adultez, un camino atravesado por la búsqueda de identidad,
        la fragilidad emocional y la necesidad de pertenencia. La historia explora cómo cada
        personaje enfrenta sus propios conflictos —desde el amor y la amistad hasta la presión
        social y los vínculos familiares— en un entorno dominado por excesos, silencios incómodos
        y expectativas imposibles de cumplir.
      </p>
    </div>
  </div>

  <div class="panel">
    <img src="../assets/imagenes.jpg/momruetrama.jpg" alt="Conflictos — imagen" />
    <div class="texto">
      <h3>CONFLICTOS</h3>
      <p>
        El eje central del conflicto en <em>Euphoria</em> pasa por la adicción de Rue y las consecuencias
        que esta acarrea en su vida y en la de quienes la rodean. Sus recaídas constantes generan un
        clima de tensión permanente dentro de su familia, especialmente con su madre Leslie. Más allá
        del núcleo familiar, la serie refleja cómo la dependencia afecta su amistad con Jules y su
        capacidad de sostener relaciones sanas. Cada intento de recuperación está acompañado de tropiezos,
        mentiras y culpas que hacen aún más difícil el proceso de sanación.
      </p>
    </div>
  </div>
</section>


    <!-- FOOTER -->
    <footer>
      <div class="footer-wrap">
        <!-- Columna izquierda: logo + tagline -->
        <div class="footer-brand">
          <img
            src="../assets/imagenes.jpg/logo.png"
            alt="Logo Euphoria"
            style="height: 48px"
          />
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

