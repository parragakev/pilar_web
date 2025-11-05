<?php
// /web/php/procesar-login.php

// 1. Iniciar la sesión
session_start();

// 2. Si el usuario YA está logueado, redirigirlo
if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true) {
    header('Location: http://localhost/web/index.php');
    exit;
}

// 3. Validar que vengan datos por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['email']) || empty($_POST['pass'])) {
    // Redirige a la ubicación CORRECTA
    header('Location: http://localhost/web/pages/login.php?error=campos_vacios');
    exit;
}

// 4. Conexión a la Base de Datos
$host = '127.0.0.1'; 
$user = 'root';
$pass = '';
$db   = 'euphoria';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');


// 5. Buscar al usuario por EMAIL
$email_ingresado = trim($_POST['email']);
$pass_ingresada = $_POST['pass'];

$sql = "SELECT id, nombre, email, contrasena FROM contactos WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email_ingresado);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    // Usuario encontrado, verificar contraseña
    $usuario = $resultado->fetch_assoc();

    if (password_verify($pass_ingresada, $usuario['contrasena'])) {
        // === ¡CONTRASEÑA CORRECTA! ===
        
        session_regenerate_id(true); 
        $_SESSION['logueado'] = true;
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['usuario_email'] = $usuario['email']; 

        // 7. Redirigir al Home
        header('Location: http://localhost/web/index.php'); // ¡Bienvenido!
        exit;

    } else {
        // Contraseña incorrecta
        // --- ERROR CORREGIDO ---
        // Envía "pass" que login.php SÍ entiende
        header('Location: http://localhost/web/pages/login.php?error=pass');
        exit;
    }

} else {
    // Email no encontrado
    // --- ERROR CORREGIDO ---
    // Envía "user" que login.php SÍ entiende
    header('Location: http://localhost/web/pages/login.php?error=user');
    exit;
}

$stmt->close();
$conn->close();
?>
