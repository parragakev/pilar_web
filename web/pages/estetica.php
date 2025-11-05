<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Euphoria — Estética</title>
    <link rel="stylesheet" href="../css/styles.css" />

    <style>
      /* Sección estética full width */
      .estetica-contenido {
        width: 100%;
        margin: 0;
        padding: 32px;
      }

      .estetica-contenido h1 {
        font-size: 2.2rem;
        margin-bottom: 12px;
      }

      .estetica-contenido p {
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 28px;
      }

      /* Grid de maquillaje */
      .makeup-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
        width: 100%;
      }

      .makeup-card {
        background: var(--panel, #141626);
        border: 1px solid var(--line, #2a2d47);
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }

      .makeup-card img {
        width: 100%;
        height: 350px;
        object-fit: cover;
      }

      .makeup-card p {
        padding: 12px;
        font-size: 0.95rem;
        color: var(--text, #f2f3f7);
      }

      .makeup-card:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
      }

      /* Responsive */
      @media (max-width: 980px) {
        .makeup-grid {
          grid-template-columns: 1fr 1fr;
        }
      }

      @media (max-width: 640px) {
        .makeup-grid {
          grid-template-columns: 1fr;
        }
      }
    </style>
  </head>

</body>
</html>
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

    <!-- MAIN -->
    <main class="fullwidth">
      <div class="estetica-contenido">
        <h1>Iconic Makeups</h1>
        <p>
          En Euphoria, el maquillaje no fue un simple recurso estético, sino una
          herramienta narrativa diseñada para dar profundidad a los personajes.
          La responsable de este lenguaje visual fue Doniella Davy, la
          maquilladora en jefe de la serie, quien creó cada look pensando en la
          personalidad, emociones y evolución de los protagonistas. A través de
          delineados intensos, brillos estratégicos y colores vibrantes, Davy
          transformó los rostros de Rue, Jules, Maddy y Cassie en un lienzo que
          reflejaba sus conflictos internos y su identidad. Gracias a su
          trabajo, el maquillaje de Euphoria se convirtió en un ícono cultural,
          influyendo en la moda, en redes sociales y en la manera en que los
          jóvenes usan el make up para expresarse.
        </p>

        <!-- Grid -->
        <div class="makeup-grid">
          <div class="makeup-card">
            <img src="../assets/imagenes.jpg/makeup1.jpg" alt="Makeup 1" />
            <p>
              Un maquillaje cargado de energía, con líneas fuertes y colores
              vibrantes que se entrelazan en sombras neón. Este estilo
              representa la intensidad juvenil y el desenfreno de la noche,
              donde cada trazo luminoso habla de euforia, exceso y libertad.
            </p>
          </div>
          <div class="makeup-card">
            <img src="../assets/imagenes.jpg/makeup2.jpg" alt="Makeup 2" />
            <p>
              Un look que llevó el glitter a otro nivel: piedras de brillo
              aplicadas estratégicamente en todo el rostro. Este diseño refuerza
              la idea de vulnerabilidad y resplandor, convirtiendo la piel en
              una superficie estelar que comunica fragilidad, deseo y fantasía.
            </p>
          </div>
          <div class="makeup-card">
            <img src="../assets/imagenes.jpg/makeup3.jpg" alt="Makeup 3" />
            <p>
              Un maquillaje de ojos en tonos celestes intensos, acompañado de un
              delineado que rodea todo el contorno ocular. Para completar,
              pequeñas piedras brillantes iluminan la mirada, generando un
              efecto casi futurista que mezcla dulzura y fuerza.
            </p>
          </div>
          <div class="makeup-card">
            <img src="../assets/imagenes.jpg/makeup4.jpg" alt="Makeup 4" />
            <p>
              Un estilo audaz en el que la sombra de ojos se complementa con
              láminas doradas, creando un acabado único. El oro, símbolo de lujo
              y contraste, potencia la intensidad dramática del personaje y
              aporta un aire casi teatral a la escena
            </p>
          </div>
          <div class="makeup-card">
            <img src="../assets/imagenes.jpg/makeup5.jpg" alt="Makeup 5" />
            <p>
              Un look sofisticado con doble delineado en negro, preciso y
              simétrico, que se acompaña de un sutil detalle de glitter. Este
              estilo representa poder y control, pero también un dejo de
              misterio y sensualidad.
            </p>
          </div>
          <div class="makeup-card">
            <img src="../assets/imagenes.jpg/makeup6.jpg" alt="Makeup 6" />
            <p>
              Un delineado arriesgado que va más allá de lo convencional: trazos
              geométricos que recorren el párpado y el arco de la ceja, como si
              fueran pinceladas sobre un lienzo. Este diseño convierte el rostro
              en una obra de arte, fusionando moda, rebeldía y autoexpresión.
            </p>
          </div>
        </div>
      </div>
      <!-- Looks / Vestuario -->
<section class="looks-wrap" aria-label="Looks de vestuario">
  <h2 class="looks-title">Best Looks</h2>
 
  <p class="looks-intro">
    El vestuario en Euphoria funciona como una extensión de la identidad de cada personaje y un reflejo directo de su mundo interno. Outfits cargados de brillo, transparencias, cortes atrevidos y mezclas inesperadas de texturas no solo marcan tendencias de moda, sino que también revelan cómo los protagonistas enfrentan sus emociones, inseguridades y deseos. Cada prenda se convierte en un lenguaje visual: desde los estilos románticos y vulnerables de Cassie, hasta los looks poderosos y dominantes de Maddy, pasando por la libertad experimental de Jules. La serie transforma la ropa en un recurso narrativo que acompaña los momentos más intensos y vulnerables de los personajes, instalando una estética que traspasa la pantalla para influir en pasarelas, redes sociales y en la forma en que los jóvenes entienden la moda como una herramienta de autoexpresión.
  </p>

  <div class="looks-grid">
    <article class="look-card">
      <img src="../assets/imagenes.jpg/outfit1.jpg" alt="Look 1" loading="lazy" />
    </article>
    <article class="look-card">
      <img src="../assets/imagenes.jpg/outfit2.jpg" alt="Look 2" loading="lazy" />
    </article>
    <article class="look-card">
      <img src="../assets/imagenes.jpg/outfit3.jpg" alt="Look 3" loading="lazy" />
    </article>
    <article class="look-card">
      <img src="../assets/imagenes.jpg/outfit4.jpg" alt="Look 4" loading="lazy" />
    </article>
    <article class="look-card">
      <img src="../assets/imagenes.jpg/outfit5.jpg" alt="Look 5" loading="lazy" />
    </article>
    <article class="look-card">
      <img src="../assets/imagenes.jpg/outfit6.jpg" alt="Look 6" loading="lazy" />
    </article>
  </div>
</section>

    </main>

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
