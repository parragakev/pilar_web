<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Euphoria — Fans</title>
    <!-- CSS común -->
    <link rel="stylesheet" href="../css/styles.css" />
  </head>
  <body>
    <!-- HEADER unificado -->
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

    <!-- CONTENIDO -->
    <main class="fullwidth">
      <h1 style="margin-bottom: 24px">Fans & Comunidad</h1>

      <!-- Sección Crítica -->
      <section style="margin-bottom: 48px">
        <h2>Crítica</h2>
        <div
          style="
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 16px;
          "
        >
          <article class="panel" style="padding: 16px">
            <h3>The New York Times</h3>
            <p>
              El prestigioso diario estadounidense destacó la crudeza con la que
              <em>Euphoria</em> retrata la adolescencia contemporánea. Según la
              crítica, la serie se atreve a mostrar con una honestidad poco
              frecuente los dilemas de una generación atravesada por la
              adicción, la búsqueda de identidad y la fragilidad emocional. Más
              allá de las controversias, el medio resalta que su mayor virtud
              está en combinar el realismo impactante con una puesta en escena
              estética que nunca suaviza la dureza del relato.
            </p>
          </article>

          <article class="panel" style="padding: 16px">
            <h3>The Guardian</h3>
            <p>
              El periódico británico subrayó la innovación estética de la serie,
              especialmente el uso del maquillaje y vestuario como parte del
              lenguaje narrativo. Para The Guardian, cada delineado, brillo o
              elección de vestuario transmite el estado emocional de los
              personajes y se convierte en un símbolo cultural por derecho
              propio. La crítica enfatiza que
              <em>Euphoria</em> no solo cuenta historias, sino que crea una
              identidad visual que influyó en la moda y la cultura pop de toda
              una generación.
            </p>
          </article>

          <article class="panel" style="padding: 16px">
            <h3>Rolling Stone</h3>
            <p>
              La revista Rolling Stone celebró la potencia de la banda sonora
              creada por Labrinth, capaz de elevar escenas y darles un carácter
              casi espiritual. Además, elogió la interpretación de Zendaya como
              Rue, señalándola como una de las actuaciones más conmovedoras de
              la televisión reciente. Según la publicación,
              <em>Euphoria</em> logra un equilibrio único entre el estilo visual
              exuberante y la profundidad emocional, convirtiéndose en una serie
              que no solo se mira, sino que se siente.
            </p>
          </article>
        </div>
      </section>

      <!-- Sección Fanart -->
      <section style="margin-bottom: 48px">
        <h2>Fanart</h2>
        <p>Galería de creaciones de fans inspiradas en <em>Euphoria</em>.</p>
        <div
          style="
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 18px;
            margin-top: 16px;
          "
        >
          <div class="personaje-card">
            <img
              src="../assets/imagenes.jpg/fans1.jpg"
              alt="Fanart 1"
              style="
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 12px;
              "
            />
          </div>
          <div class="personaje-card">
            <img
              src="../assets/imagenes.jpg/fans2.jpg"
              alt="Fanart 2"
              style="
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 12px;
              "
            />
          </div>
          <div class="personaje-card">
            <img
              src="../assets/imagenes.jpg/fans3.jpg"
              alt="Fanart 3"
              style="
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 12px;
              "
            />
          </div>
          <div class="personaje-card">
            <img
              src="../assets/imagenes.jpg/fans4.jpg"
              alt="Fanart 4"
              style="
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 12px;
              "
            />
          </div>
          <div class="personaje-card">
            <img
              src="../assets/imagenes.jpg/fans5.jpg"
              alt="Fanart 5"
              style="
                width: 100%;
                height: 100%;
                object-fit: cover;
                border-radius: 12px;
              "
            />
          </div>
        </div>
      </section>

      <!-- Sección Links -->
      <section style="margin-bottom: 48px">
        <section class="links-section">

        <h2>Links</h2>
        <ul
          style="
            list-style: none;
            padding: 0;
            margin-top: 16px;
            font-size: 18px;
          "
        >
            <ul style="list-style:none; padding:0; margin-top:16px; font-size:18px; line-height:1.8;">
              <li><a href="https://www.hbo.com/euphoria" target="_blank">HBO — Sitio oficial de Euphoria</a></li>
              <li><a href="https://es.wikipedia.org/wiki/Euphoria_(serie_de_televisi%C3%B3n)" target="_blank">Wikipedia — Información general de la serie</a></li>
              <li><a href="https://euphoria.fandom.com/wiki/Euphoria_Wiki" target="_blank">Fandom Wiki — Comunidad de fans y datos de episodios</a></li>
              <li><a href="https://www.theguardian.com/tv-and-radio/euphoria" target="_blank">The Guardian — Críticas y artículos sobre la serie</a></li>
              <li><a href="https://www.rollingstone.com/tv-movies/tv-movie-reviews/euphoria-review-123456/" target="_blank">Rolling Stone — Reseñas y análisis de temporadas</a></li>
              <li><a href="https://www.nytimes.com/search?query=euphoria" target="_blank">The New York Times — Entrevistas y notas especiales</a></li>
              <li><a href="https://www.instagram.com/euphoria/" target="_blank">Instagram oficial de Euphoria</a></li>
              <li><a href="https://twitter.com/euphoriaHBO" target="_blank">Twitter oficial de Euphoria</a></li>
            </ul>
          </section>
          
        </ul>
      </section>
    </main>

    <!-- FOOTER unificado -->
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
