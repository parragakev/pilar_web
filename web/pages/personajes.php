<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Euphoria — Personajes</title>
    <link rel="stylesheet" href="../css/styles.css" />

    <style>
      .personajes-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr); /* 4 columnas */
        gap: 30px;
        margin-top: 32px;
      }

      /* Card */
      .personaje-card {
        background: var(--panel, #141626);
        border: 1px solid var(--line, #2a2d47);
        border-radius: 14px;
        overflow: hidden;
        padding: 16px;
        text-align: center;
        display: flex;
        flex-direction: column;
        gap: 12px;
      }

      .personaje-card h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
      }

      .personaje-card img {
        width: 100%;
        height: 220px; /* altura fija */
        object-fit: cover; /* recorta sin deformar */
        border-radius: 8px;
      }

      .personaje-card p {
        font-size: 14px;
        line-height: 1.4;
        color: var(--muted, #cfd1e6);
        margin: 0;
      }

      @media (max-width: 1024px) {
        .personajes-grid {
          grid-template-columns: repeat(2, 1fr); /* 2 por fila en tablets */
        }
      }
      @media (max-width: 640px) {
        .personajes-grid {
          grid-template-columns: 1fr; /* 1 por fila en móviles */
        }
      }

      a.personaje-link { text-decoration: none; color: inherit; }
      .personaje-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(122, 78, 246, 0.2);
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
      <?php
        $host = '127.0.0.1'; 
        $user = 'root';
        $pass = '';
        $db   = 'euphoria';
        $conn = new mysqli($host, $user, $pass, $db);

        if ($conn->connect_error) {
          die("Error de conexión: " . $conn->connect_error);
        }
        $conn->set_charset('utf8mb4');

        $sql = "SELECT id, nombre, descripcion, imagen_url FROM personajes ORDER BY id ASC";
        $resultado = $conn->query($sql);
      ?>
      <h1>Personajes</h1>
      <div class="personajes-grid">
        <?php
          // 3. El Loop de PHP
          // Mientras haya filas en los resultados, imprime una "card"
          if ($resultado->num_rows > 0) {
            while ($personaje = $resultado->fetch_assoc()) {

              // Usamos htmlspecialchars por seguridad
              $id = htmlspecialchars($personaje['id']);
              $nombre = htmlspecialchars($personaje['nombre']);
              $img = htmlspecialchars($personaje['imagen_url']);
              // Acortamos la descripción para la tarjeta
              $desc_corta = htmlspecialchars(mb_substr($personaje['descripcion'], 0, 50)) . '...';

              echo "
              <a href='personaje-detalle.php?id={$id}' class='personaje-link'>
                <div class='personaje-card'>
                  <h3>{$nombre}</h3>
                  <img src='{$img}' alt='{$nombre}' />
                <p>{$desc_corta}</p>
                </div>
              </a>
              ";
            }
          } else {
            echo "<p>No se encontraron personajes.</p>";
          }

          // 5. Cierra la conexión
          $conn->close();
        ?>
      </div> 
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
