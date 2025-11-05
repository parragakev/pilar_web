<?php
// --- LÓGICA PHP PARA OBTENER EL PERSONAJE ---

// 1. Validar el ID de la URL
if ( !isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT) ) {
    die("Error: ID de personaje no válido.");
}
$id_actual = (int)$_GET['id'];


// 2. Conexión
$host = '127.0.0.1'; 
$user = 'root';
$pass = '';
$db   = 'euphoria';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');


// 3. Obtener el personaje actual (con Prepared Statements)
$sql = "SELECT nombre, descripcion, imagen_url FROM personajes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_actual);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    die("Personaje no encontrado.");
}
$personaje = $resultado->fetch_assoc();


// 4. (Lógica de Navegación) Encontrar ID anterior y siguiente
// Anterior
$sql_prev = "SELECT id FROM personajes WHERE id < ? ORDER BY id DESC LIMIT 1";
$stmt_prev = $conn->prepare($sql_prev);
$stmt_prev->bind_param("i", $id_actual);
$stmt_prev->execute();
$res_prev = $stmt_prev->get_result();
$prev = $res_prev->fetch_assoc();
$prev_id = $prev ? $prev['id'] : null;

// Siguiente
$sql_next = "SELECT id FROM personajes WHERE id > ? ORDER BY id ASC LIMIT 1";
$stmt_next = $conn->prepare($sql_next);
$stmt_next->bind_param("i", $id_actual);
$stmt_next->execute();
$res_next = $stmt_next->get_result();
$next = $res_next->fetch_assoc();
$next_id = $next ? $next['id'] : null;

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Euphoria — <?php echo htmlspecialchars($personaje['nombre']); ?></title>
        <link rel="stylesheet" href="../css/styles.css" />
        <style>
            /* ... (Pega los estilos de .galeria-container, .personaje-detalle-card, etc., de la respuesta anterior) ... */
            .galeria-container { display: flex; align-items: center; justify-content: center; min-height: 80vh; padding: 40px 0; }
            .personaje-detalle-card { display: flex; max-width: 1000px; width: 90%; background: var(--panel, #141626); border: 1px solid var(--line, #2a2d47); border-radius: var(--radius, 14px); overflow: hidden; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); }
            .personaje-detalle-card img { width: 40%; min-width: 350px; height: 600px; object-fit: cover; flex-shrink: 0; }
            .personaje-detalle-info { padding: 40px; color: var(--text, #f2f3f7); display: flex; flex-direction: column; }
            .personaje-detalle-info h2 { font-size: 2.8rem; font-weight: 700; color: var(--violet, #7a4ef6); margin: 0 0 20px; }
            .personaje-detalle-info p { font-size: 1.1rem; line-height: 1.7; color: var(--muted, #cfd1e6); flex-grow: 1; }
            .galeria-nav { display: flex; justify-content: space-between; margin-top: 30px; border-top: 1px solid var(--line, #2a2d47); padding-top: 20px; }
            .galeria-nav a { display: inline-flex; align-items: center; gap: 10px; font-size: 1.1rem; font-weight: 600; color: var(--text); text-decoration: none; padding: 10px 15px; border-radius: 8px; transition: background 0.3s ease; }
            .galeria-nav a:hover { background: var(--line); }
            .galeria-nav a.is-disabled { visibility: hidden; pointer-events: none; } /* Clase para ocultar */
        </style>
    </head>
    <body>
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
        <main>
            <div class="galeria-container">
            <div class="personaje-detalle-card">
                
                <img 
                src="<?php echo htmlspecialchars($personaje['imagen_url']); ?>" 
                alt="<?php echo htmlspecialchars($personaje['nombre']); ?>" />
                <div class="personaje-detalle-info">
                <h2><?php echo htmlspecialchars($personaje['nombre']); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($personaje['descripcion'])); // nl2br por si hay saltos de línea ?></p>
                <div class="galeria-nav">
                    <a href="personaje-detalle.php?id=<?php echo $prev_id; ?>" 
                    class="<?php if (!$prev_id) echo 'is-disabled'; // Oculta si no hay prev ?>">
                    &larr; Anterior
                    </a>
                    <a href="personaje-detalle.php?id=<?php echo $next_id; ?>" 
                    class="<?php if (!$next_id) echo 'is-disabled'; // Oculta si no hay next ?>">
                    Siguiente &rarr;
                    </a>

                </div>
                </div>
            </div>
            </div>
        </main>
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