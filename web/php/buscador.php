<?php
// === 1. Obtener el término de búsqueda ===
if ( !isset($_GET['q']) || empty($_GET['q']) ) {
    die("Error: No se proporcionó un término de búsqueda.");
}

$termino_busqueda = $_GET['q'];
$termino_sql = "%" . $termino_busqueda . "%";


// === 2. Conexión a la Base de Datos ===
$host = '127.0.0.1'; 
$user = 'root';
$pass = '';
$db   = 'euphoria';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');


// === 3. LA CONSULTA CORREGIDA ===

// CAMBIO 1: Seleccionamos el 'id' y la 'imagen_url' (no 'pagina_url')
// CAMBIO 2: Buscamos SOLO en 'nombre'
$sql = "SELECT id, nombre, descripcion, imagen_url 
        FROM personajes 
        WHERE nombre LIKE ?"; // <- ¡Quitamos el "OR descripcion LIKE ?"!

$stmt = $conn->prepare($sql);

// CAMBIO 3: Ahora solo pasamos un parámetro ("s" en lugar de "ss")
$stmt->bind_param("s", $termino_sql); 

$stmt->execute();
$resultado = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Resultados de: <?php echo htmlspecialchars($termino_busqueda); ?></title>
    <link rel="stylesheet" href="../css/styles.css" />

    <style>
      .personajes-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        margin-top: 32px;
      }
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
      .personaje-card h3 { margin: 0; font-size: 18px; font-weight: 600; }
      .personaje-card img { width: 100%; height: 220px; object-fit: cover; border-radius: 8px; }
      .personaje-card p { font-size: 14px; line-height: 1.4; color: var(--muted, #cfd1e6); margin: 0; }
      a.personaje-link { text-decoration: none; color: inherit; }
      .personaje-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(122, 78, 246, 0.2);
      }
      @media (max-width: 1024px) { .personajes-grid { grid-template-columns: repeat(2, 1fr); } }
      @media (max-width: 640px) { .personajes-grid { grid-template-columns: 1fr; } }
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
    <main class="fullwidth">
      <h1>Resultados para: "<?php echo htmlspecialchars($termino_busqueda); ?>"</h1>

      <div class="personajes-grid">

        <?php
        if ($resultado->num_rows > 0) {
          while ($personaje = $resultado->fetch_assoc()) {

            $id = htmlspecialchars($personaje['id']);
            $nombre = htmlspecialchars($personaje['nombre']);
            // CAMBIO 4: Usamos la 'imagen_url' correcta (absoluta)
            $img = htmlspecialchars($personaje['imagen_url']); 
            $desc_corta = htmlspecialchars(mb_substr($personaje['descripcion'], 0, 100)) . '...';

            // CAMBIO 5: El enlace apunta a la página de detalle
            // (Asumiendo que está en /web/pages/)
            echo "
            <a href='http://localhost/web/pages/personaje-detalle.php?id={$id}' class='personaje-link'>
              <div class='personaje-card'>
                <h3>{$nombre}</h3>
                <img src='{$img}' alt='{$nombre}' />
              <p>{$desc_corta}</p>
              </div>
            </a>
            ";
          }
        } else {
          echo "<p>No se encontraron personajes con ese nombre.</p>";
        }
        $conn->close();
        ?>
      </div> 
    </main>
  </body>
</html>