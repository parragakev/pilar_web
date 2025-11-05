<?php
// /web/php/enviar-comentario.php

// 1. Iniciar la sesión
session_start();

// 2. Comprobar si el usuario está logueado
// Si no existe la variable de sesión, lo saca.
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    // Redirige al login si intenta acceder sin loguearse
    header('Location: login.php?error=necesita_login');
    exit;
}

// 3. Validar que el comentario no esté vacío
if (!isset($_POST['comentario']) || empty(trim($_POST['comentario']))) {
    // Redirige de vuelta si el comentario está vacío
    // (idealmente, también deberías pasar un mensaje de error)
    header('Location: ' . $_SERVER['HTTP_REFERER']); // Vuelve a la pág. anterior
    exit;
}

// 4. Obtener los datos (del POST y de la SESIÓN)
$comentario_texto = $_POST['comentario'];
$usuario_id = $_SESSION['usuario_id'];
$usuario_nombre = $_SESSION['usuario_nombre'];
$usuario_email = $_SESSION['usuario_email'];


// 5. Conexión a la Base de Datos
$host = '127.0.0.1'; 
$user = 'root';
$pass = '';
$db   = 'euphoria';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');


// 6. Preparar y ejecutar la inserción (¡Seguro!)
$sql = "INSERT INTO comentarios (usuario_id, usuario_nombre, usuario_email, comentario_texto)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
// "isss" = integer, string, string, string
$stmt->bind_param("isss", $usuario_id, $usuario_nombre, $usuario_email, $comentario_texto);

if ($stmt->execute()) {
    // Éxito: Redirige de vuelta a la página de donde vino
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    // Error
    echo "Error al guardar el comentario: " . $stmt->error;
}

// 7. Cerrar conexión
$stmt->close();
$conn->close();

?>
