<?php
// === 1. Obtener el término de búsqueda ===
// Verificamos que 'q' exista y no esté vacío
if ( !isset($_GET['q']) || empty($_GET['q']) ) {
    die("Error: No se proporcionó un término de búsqueda.");
}

// Limpiamos el término de búsqueda para usarlo en SQL
$termino_busqueda = $_GET['q'];

// Preparamos el término para la consulta "LIKE"
// % significa "cualquier cosa"
// '%termino%' buscará cualquier registro que CONTENGA el término
$termino_sql = "%" . $termino_busqueda . "%";


// === 2. Conexión a la Base de Datos ===
$host = '127.0.0.1'; 
$user = 'root';
$pass = '';
$db   = 'euphoria';
$port = 3306;     

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');


// === 3. La Consulta SQL de Búsqueda ===
// Esta es la magia.
// Buscamos en la tabla 'personajes'
// donde el 'nombre' O la 'descripcion' SE PAREZCAN (LIKE) al término.
$sql = "SELECT nombre, descripcion, pagina_url 
        FROM personajes 
        WHERE nombre LIKE ? OR descripcion LIKE ?";

$stmt = $conn->prepare($sql);

// "ss" = dos variables de tipo String
$stmt->bind_param("ss", $termino_sql, $termino_sql);

$stmt->execute();
$resultado = $stmt->get_result(); // Obtenemos los resultados

?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Resultados de búsqueda</title>
  <link rel="stylesheet" href="/web/css/styles.css"> 
  <style>
    /* Estilos rápidos para los resultados */
    .resultados-busqueda { max-width: 700px; margin: 40px auto; }
    .resultado-item { border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin-bottom: 10px; }
    .resultado-item h3 { margin-top: 0; }
    .resultado-item a { text-decoration: none; font-weight: bold; }
    .resultado-item p { color: #555; }
  </style>
</head>
<body>

  <div class="resultados-busqueda">
    
    <h1>Resultados para: "<?php echo htmlspecialchars($termino_busqueda); ?>"</h1>

    <?php
    // === 4. Mostrar los Resultados ===

    if ($resultado->num_rows > 0) {
        
        echo "<p>Se encontraron " . $resultado->num_rows . " resultados.</p>";

        // "fetch_assoc()" obtiene una fila de resultado como un array
        while ($fila = $resultado->fetch_assoc()) {
            
            echo '<div class="resultado-item">';
            
            // htmlspecialchars() es por seguridad, para evitar ataques XSS
            $nombre = htmlspecialchars($fila['nombre']);
            $url = htmlspecialchars($fila['pagina_url']);
            $descripcion = htmlspecialchars($fila['descripcion']);
            
            echo "<h3><a href='{$url}'>{$nombre}</a></h3>";
            echo "<p>{$descripcion}</p>";
            
            echo '</div>';
        }

    } else {
        // No se encontraron resultados
        echo "<p>No se encontraron resultados para tu búsqueda.</p>";
    }

    // === 5. Cerrar la Conexión ===
    $stmt->close();
    $conn->close();
    ?>

    <a href="/web/index.html">Volver al Home</a>

  </div>

</body>
</html>