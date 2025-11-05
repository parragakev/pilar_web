<?php
// /web/php/enviar.php

// 1. Conexión a la Base de Datos
$host = '127.0.0.1'; 
$user = 'root';
$pass = '';
$db   = 'euphoria';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');


// 2. Recepción de Datos del Formulario
// (Validación mínima)
if (empty($_POST['nombre']) || empty($_POST['email']) || empty($_POST['pass'])) {
    die("Error: Faltan campos obligatorios.");
}

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$pass_sin_hash = $_POST['pass'];


// 3. Seguridad: Hashear la Contraseña
$pass_hasheada = password_hash($pass_sin_hash, PASSWORD_DEFAULT);


// 4. Preparar la Consulta SQL (SIN 'comentario')
// La consulta ahora solo inserta 3 campos
$sql = "INSERT INTO contactos (nombre, email, contrasena) 
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

// 5. Vincular los parámetros
// "sss" = 3 variables de tipo String
$stmt->bind_param("sss", $nombre, $email, $pass_hasheada);


// 6. Ejecutar la Consulta y dar Respuesta
if ($stmt->execute()) {
    // Si fue exitoso, redirigimos al login
    // Es mejor que el usuario inicie sesión después de registrarse
    header('Location: http://localhost/web/pages/login.php?registro=exitoso');
    exit;

} else {
    // Si falló (ej: email duplicado)
    echo "Error al guardar el registro: " . $stmt->error;
    // (Aquí podrías manejar el error de email duplicado de forma más elegante)
}

// 7. Cerrar la Conexión
$stmt->close();
$conn->close();

?>