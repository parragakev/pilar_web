<?php /* /php/contacto.php */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Registrate</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Ruta desde /php hacia tu CSS unificado -->
  <link rel="stylesheet" href="../css/styles.css" />
  <style>
    /* Estilo mínimo para que quede clarito, centrado y grande */
    .form-container{min-height:70vh;display:grid;place-items:center;padding:40px 16px}
    .formcontacto{
      width:min(560px, 92vw);
      background:#11131d;border:1px solid #2a2d47;border-radius:16px;
      padding:24px;display:grid;gap:14px;box-shadow:0 0 14px rgba(0,0,0,.35)
    }
    .formcontacto h2{margin:0 0 8px;text-align:center}
    .formcontacto label{display:grid;gap:6px;font-weight:600}
    .formcontacto input,.formcontacto textarea{
      background:#0c0e17;border:1px solid #2a2d47;color:#fff;
      padding:12px;border-radius:10px;outline:none;font-size:16px
    }
    .formcontacto input:focus,.formcontacto textarea:focus{
      border-color: var(--violet,#7a4ef6); background:#15172a
    }
    .formcontacto textarea{min-height:120px;resize:vertical}
    .formcontacto button{
      background: linear-gradient(90deg, var(--violet,#7a4ef6), var(--fuchsia,#ff4fd8));
      border:none;color:#fff;padding:12px 16px;border-radius:10px;font-weight:700;cursor:pointer
    }
    .formcontacto button:hover{filter:brightness(1.05)}
    .back-home{margin-top:6px;text-align:center}
    .back-home a{color:var(--cyan,#46e6ff)}
  </style>
</head>
<body>

  <!-- Header mínimo (si tenés uno unificado, podés reemplazarlo por el tuyo) -->
  <header>
    <div class="container topbar">
      <div class="logo">
        <a href="../index.html">
          <img src="../assets/imagenes.jpg/logo.png" alt="Logo Euphoria" style="height:70px">
        </a>
      </div>
      <nav aria-label="Navegación principal">
        <ul>
          <li><a href="../index.html">Home</a></li>
          <li><a href="../pages/trama.html">Trama</a></li>
          <li><a href="http://localhost/web/php/personajes.php">Personajes</a></li>
          <li><a href="../pages/estetica.html">Estética</a></li>
          <li><a href="../pages/musica.html">Música</a></li>
          <li><a href="../pages/fans.html">Fans</a></li>
          <li><a href="./contacto.php" aria-current="page">Registrate</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="form-container">
    <!-- IMPORTANTE: action apunta a enviar.php en la MISMA carpeta /php -->
    <form class="formcontacto" action="./enviar.php" method="post" autocomplete="off">
      <h2>Registrate</h2>

      <label for="nombre">Nombre
        <input type="text" id="nombre" name="nombre" required>
      </label>

      <label for="email">Email
        <input type="email" id="email" name="email" required>
      </label>

      <label for="pass">Contraseña
        <input type="password" id="pass" name="pass" minlength="6" required>
      </label>

      <label for="comentario">Comentario (opcional)
        <textarea id="comentario" name="comentario" placeholder="Dejá tu comentario sobre la web..."></textarea>
      </label>

      <button type="submit">Enviar</button>
      <div class="back-home"><a href="../index.html">← Volver al Home</a></div>
    </form>

    
  </main>

</body>
</html>
