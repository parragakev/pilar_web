<?php
// /web/php/login.php

// Iniciar la sesión para poder leer variables de sesión
session_start();

// Si el usuario YA está logueado, redirigirlo al home
if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true) {
    header('Location: http://localhost/web/index.php'); // O a su panel de control
    exit;
}

// Para mostrar mensajes de error
$error_msg = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'user') {
        $error_msg = 'Error: No se encontró un usuario con ese email.';
    } else if ($_GET['error'] === 'pass') {
        $error_msg = 'Error: Contraseña incorrecta.';
    } else {
        $error_msg = 'Error: Ocurrió un problema. Intente de nuevo.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Iniciar Sesión</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="../css/styles.css" />
  
  <!-- Reutilizamos los mismos estilos de contacto.php -->
  <style>
    .form-container{min-height:70vh;display:grid;place-items:center;padding:40px 16px}
    .formcontacto{
      width:min(560px, 92vw);
      background:#11131d;border:1px solid #2a2d47;border-radius:16px;
      padding:24px;display:grid;gap:14px;box-shadow:0 0 14px rgba(0,0,0,.35)
    }
    .formcontacto h2{margin:0 0 8px;text-align:center}
    .formcontacto label{display:grid;gap:6px;font-weight:600}
    .formcontacto input{
      background:#0c0e17;border:1px solid #2a2d47;color:#fff;
      padding:12px;border-radius:10px;outline:none;font-size:16px
    }
    .formcontacto input:focus{
      border-color: var(--violet,#7a4ef6); background:#15172a
    }
    .formcontacto button{
      background: linear-gradient(90deg, var(--violet,#7a4ef6), var(--fuchsia,#ff4fd8));
      border:none;color:#fff;padding:12px 16px;border-radius:10px;font-weight:700;cursor:pointer
    }
    .formcontacto button:hover{filter:brightness(1.05)}
    .back-home{margin-top:6px;text-align:center}
    .back-home a{color:var(--cyan,#46e6ff)}
    
    /* Estilo para el mensaje de error */
    .error-msg {
      color: #ff4fd8; /* Color fucsia de tu paleta */
      background: rgba(255, 79, 216, 0.1);
      border: 1px solid #ff4fd8;
      border-radius: 8px;
      padding: 12px;
      text-align: center;
      font-weight: 600;
    }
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

  <main class="form-container">
    
    <form class="formcontacto" action="http://localhost/web/php/procesar-login.php" method="post" autocomplete="off">
      <h2>Iniciar Sesión</h2>

      <?php
      // Si hay un mensaje de error, lo mostramos aquí
      if ($error_msg) {
          echo "<div class='error-msg'>{$error_msg}</div>";
      }
      ?>

      <label for="email">Email
        <input type="email" id="email" name="email" required>
      </label>

      <label for="pass">Contraseña
        <input type="password" id="pass" name="pass" required>
      </label>

      <button type="submit">Ingresar</button>
      
      <div class="back-home">
        <a href="http://localhost/web/pages/contacto.php">¿No tenés cuenta? Registrate</a>
      </div>
    </form>
    
  </main>

  <!-- (Pega tu footer aquí) -->

</body>
</html>