<?php
// /web/php/enviar.php

// 1) Datos del formulario
$nombre     = $_POST['nombre']     ?? '';
$email      = $_POST['email']      ?? '';
$contrasena = $_POST['pass'] ?? '';
$comentario = $_POST['comentario'] ?? '';

// Validación mínima
if (!$nombre || !$email || !$contrasena) {
  http_response_code(400);
  exit('Faltan campos obligatorios.');
}


$host = '127.0.0.1';   
$user = 'root';
$pass = '';
$db   = 'euphoria';
$port = 3306;         

$conn = mysqli_init();
if (!$conn->real_connect($host, $user, $pass, $db, $port)) {

  ?>
  <!doctype html><html lang="es"><head><meta charset="utf-8">
  <title>Error de conexión</title>
  <link rel="stylesheet" href="/web/css/form.css"></head><body>
  <div class="alert error">
    <h2>Error de conexión</h2>
    <p>No se pudo conectar a la base de datos.</p>
    <small><?php echo htmlspecialchars(mysqli_connect_error()); ?></small>
  </div></body></html>
  <?php
  exit;
}

// Charset
$conn->set_charset('utf8mb4');

// 3) Hash de la contraseña
$hash = password_hash($contrasena, PASSWORD_DEFAULT);

// 4) Insert seguro
$sql = "INSERT INTO contactos (nombre, email, contrasena, comentario)
        VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ssss', $nombre, $email, $hash, $comentario);

$ok = $stmt->execute();

?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?php echo $ok ? '¡Gracias!' : 'Error'; ?></title>
  <link rel="stylesheet" href="/web/css/form.css">
</head>
<body>
  <div class="alert <?php echo $ok ? 'ok' : 'error'; ?>">
    <?php if ($ok): ?>
      <h2>¡Registro exitoso!</h2>
      <p>Gracias, <strong><?php echo htmlspecialchars($nombre); ?></strong>. Guardamos tus datos correctamente.</p>
      <p><a class="btn-primary" href="/web/index.html">Volver al Home</a></p>
    <?php else: ?>
      <h2>Error al registrar</h2>
      <p>No pudimos guardar tus datos.</p>
      <small><?php echo htmlspecialchars($stmt->error); ?></small>
      <p><a class="btn-primary" href="/web/php/contacto.php">Volver al formulario</a></p>
    <?php endif; ?>
  </div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
