<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Euphoria — Música</title>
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
      <!-- BLOQUE 1: Playlist + textos laterales -->
      <section style="width: 100%; padding: 32px">
        <div
          style="
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            align-items: start;
          "
        >
          <!-- Imagen grande de la playlist -->
          <figure
            style="
              margin: 0;
              border: 1px solid var(--line, #2a2d47);
              border-radius: 16px;
              overflow: hidden;
            "
          >
            <img
              src="../assets/imagenes.jpg/principal.jpg"
              alt="Playlist oficial de Euphoria en Spotify"
              style="
                width: 100%;
                height: 420px;
                object-fit: cover;
                display: block;
              "
            />
          </figure>

          <!-- Dos columnas de texto -->
          <div style="display: grid; grid-template-rows: auto auto; gap: 18px">
            <article class="panel" style="padding: 16px; border-radius: 14px">
              <h2 style="margin: 0 0 8px 0; font-size: 1.25rem">
                Labrinth y el sonido de <em>Euphoria</em>
              </h2>
              <p style="margin: 0; line-height: 1.6">
                El compositor y productor <strong>Labrinth</strong> define la
                identidad sonora de la serie con una mezcla de sintetizadores
                etéreos, coros casi espirituales y percusiones profundas. Sus
                temas construyen atmósferas que amplifican la vulnerabilidad de
                los personajes y convierten cada escena en una experiencia
                sensorial.
              </p>
            </article>

            <article class="panel" style="padding: 16px; border-radius: 14px">
              <h3 style="margin: 0 0 8px 0; font-size: 1.1rem">
                La música como narrativa
              </h3>
              <p style="margin: 0; line-height: 1.6">
                Más que acompañar, la música <em>narra</em>: anticipa emociones,
                marca cambios de tono y deja huellas memorables. Entre piezas
                originales y canciones curadas, la banda sonora guía el ritmo
                del relato y conecta a la audiencia con los conflictos internos
                de Rue, Jules y el resto del grupo.
              </p>
            </article>
          </div>
        </div>

        <!-- CTA a Spotify (reemplazá el href cuando tengas el link) -->
        <div style="margin-top: 16px">
          <a
            href="https://open.spotify.com/intl-es/album/6x4UQQ7TVOja89iXV047Zo?si=eaB8bbN2SjGCbsFxqUCB_g"
            target="_blank"
            style="
              display: inline-block;
              padding: 12px 18px;
              border: 1px solid var(--line, #2a2d47);
              border-radius: 10px;
              text-decoration: none;
              color: var(--text, #f2f3f7);
            "
          >
            Abrir playlist en Spotify
          </a>
        </div>
      </section>

      <!-- BLOQUE 2: 8 cards de canciones (cuadradas) -->
      <section style="width: 100%; padding: 0 32px 40px">
        <h2 style="margin: 0 0 14px 0; font-size: 1.6rem">
          Escenas y canciones
        </h2>

        <div
          style="
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            width: 100%;
          "
        >
          <!-- 1 -->
          <article
            class="panel"
            style="
              padding: 0;
              border-radius: 14px;
              overflow: hidden;
              transition: transform 0.3s, box-shadow 0.3s;
            "
          >
            <img
              src="../assets/imagenes.jpg/musica1.jpg"
              alt="All for Us – Labrinth / Zendaya"
              loading="lazy"
              style="
                width: 100%;
                aspect-ratio: 1/1;
                object-fit: cover;
                display: block;
              "
            />
            <div style="padding: 14px">
              <h3 style="margin: 0 0 6px; font-size: 1.05rem">
                “All for Us” – Labrinth (y versión con Zendaya)
              </h3>
              <p
                style="
                  margin: 0;
                  color: var(--muted, #b3b6cf);
                  line-height: 1.5;
                "
              >
                Tema emblema: intensidad emocional y sacrificio; marca momentos
                clave de Rue.
              </p>
            </div>
          </article>

          <!-- 2 -->
          <article
            class="panel"
            style="
              padding: 0;
              border-radius: 14px;
              overflow: hidden;
              transition: transform 0.3s, box-shadow 0.3s;
            "
          >
            <img
              src="../assets/imagenes.jpg/musica2.jpg"
              alt="Mount Everest – Labrinth"
              loading="lazy"
              style="
                width: 100%;
                aspect-ratio: 1/1;
                object-fit: cover;
                display: block;
              "
            />
            <div style="padding: 14px">
              <h3 style="margin: 0 0 6px; font-size: 1.05rem">
                “Mount Everest” – Labrinth
              </h3>
              <p
                style="
                  margin: 0;
                  color: var(--muted, #b3b6cf);
                  line-height: 1.5;
                "
              >
                Beat hipnótico y sensación de poder/escape; sube la adrenalina
                en secuencias visuales.
              </p>
            </div>
          </article>

          <!-- 3 -->
          <article
            class="panel"
            style="
              padding: 0;
              border-radius: 14px;
              overflow: hidden;
              transition: transform 0.3s, box-shadow 0.3s;
            "
          >
            <img
              src="../assets/imagenes.jpg/musica3.jpg"
              alt="I’m Tired – Labrinth & Zendaya"
              loading="lazy"
              style="
                width: 100%;
                aspect-ratio: 1/1;
                object-fit: cover;
                display: block;
              "
            />
            <div style="padding: 14px">
              <h3 style="margin: 0 0 6px; font-size: 1.05rem">
                “I’m Tired” – Labrinth & Zendaya
              </h3>
              <p
                style="
                  margin: 0;
                  color: var(--muted, #b3b6cf);
                  line-height: 1.5;
                "
              >
                Lamento espiritual y catártico; subraya agotamiento, culpa y
                deseo de redención.
              </p>
            </div>
          </article>

          <!-- 4 -->
          <article
            class="panel"
            style="
              padding: 0;
              border-radius: 14px;
              overflow: hidden;
              transition: transform 0.3s, box-shadow 0.3s;
            "
          >
            <img
              src="../assets/imagenes.jpg/musica4.jpg"
              alt="Elliot’s Song – Dominic Fike & Zendaya"
              loading="lazy"
              style="
                width: 100%;
                aspect-ratio: 1/1;
                object-fit: cover;
                display: block;
              "
            />
            <div style="padding: 14px">
              <h3 style="margin: 0 0 6px; font-size: 1.05rem">
                “Elliot’s Song” – Dominic Fike & Zendaya
              </h3>
              <p
                style="
                  margin: 0;
                  color: var(--muted, #b3b6cf);
                  line-height: 1.5;
                "
              >
                Balada íntima de despedida y afecto; vulnerabilidad a flor de
                piel.
              </p>
            </div>
          </article>

          <!-- 5 -->
          <article
            class="panel"
            style="
              padding: 0;
              border-radius: 14px;
              overflow: hidden;
              transition: transform 0.3s, box-shadow 0.3s;
            "
          >
            <img
              src="../assets/imagenes.jpg/musica5.jpg"
              alt="How Long – Tove Lo"
              loading="lazy"
              style="
                width: 100%;
                aspect-ratio: 1/1;
                object-fit: cover;
                display: block;
              "
            />
            <div style="padding: 14px">
              <h3 style="margin: 0 0 6px; font-size: 1.05rem">
                “How Long” – Tove Lo
              </h3>
              <p
                style="
                  margin: 0;
                  color: var(--muted, #b3b6cf);
                  line-height: 1.5;
                "
              >
                Pop melancólico sobre culpa y deseo; vibra nocturna y emocional.
              </p>
            </div>
          </article>

          <!-- 6 -->
          <article
            class="panel"
            style="
              padding: 0;
              border-radius: 14px;
              overflow: hidden;
              transition: transform 0.3s, box-shadow 0.3s;
            "
          >
            <img
              src="../assets/imagenes.jpg/musica6.jpg"
              alt="Never Felt So Alone – Labrinth (con Billie Eilish)"
              loading="lazy"
              style="
                width: 100%;
                aspect-ratio: 1/1;
                object-fit: cover;
                display: block;
              "
            />
            <div style="padding: 14px">
              <h3 style="margin: 0 0 6px; font-size: 1.05rem">
                “Never Felt So Alone” – Labrinth (con Billie Eilish)
              </h3>
              <p
                style="
                  margin: 0;
                  color: var(--muted, #b3b6cf);
                  line-height: 1.5;
                "
              >
                Electrónica emotiva sobre soledad y pérdida; clima de
                suspensión.
              </p>
            </div>
          </article>

          <!-- 7 -->
          <article
            class="panel"
            style="
              padding: 0;
              border-radius: 14px;
              overflow: hidden;
              transition: transform 0.3s, box-shadow 0.3s;
            "
          >
            <img
              src="../assets/imagenes.jpg/musica7.jpg"
              alt="Hold Up – Beyoncé"
              loading="lazy"
              style="
                width: 100%;
                aspect-ratio: 1/1;
                object-fit: cover;
                display: block;
              "
            />
            <div style="padding: 14px">
              <h3 style="margin: 0 0 6px; font-size: 1.05rem">
                “Hold Up” – Beyoncé
              </h3>
              <p
                style="
                  margin: 0;
                  color: var(--muted, #b3b6cf);
                  line-height: 1.5;
                "
              >
                Fuerza y confrontación con aura pop; empodera escenas de
                decisión.
              </p>
            </div>
          </article>

          <!-- 8 -->
          <article
            class="panel"
            style="
              padding: 0;
              border-radius: 14px;
              overflow: hidden;
              transition: transform 0.3s, box-shadow 0.3s;
            "
          >
            <img
              src="../assets/imagenes.jpg/musica8.jpg"
              alt="Can’t Get Used to Losing You – Andy Williams"
              loading="lazy"
              style="
                width: 100%;
                aspect-ratio: 1/1;
                object-fit: cover;
                display: block;
              "
            />
            <div style="padding: 14px">
              <h3 style="margin: 0 0 6px; font-size: 1.05rem">
                “Can’t Get Used to Losing You” – Andy Williams
              </h3>
              <p
                style="
                  margin: 0;
                  color: var(--muted, #b3b6cf);
                  line-height: 1.5;
                "
              >
                Clásico nostálgico que contrasta con la estética moderna; eco de
                despedida.
              </p>
            </div>
          </article>
        </div>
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
