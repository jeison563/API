<?php

// Define que la respuesta será en formato JSON
header("Content-Type: application/json");

// Incluye el archivo de conexión a la base de datos
include("conexion.php");

// Obtiene los datos enviados en formato JSON y los convierte en un array asociativo
$data = json_decode(file_get_contents("php://input"), true);

// extrae el usuario enviado desde el frontend
$usuario = $data['usuario'];

// extrae la contraseña enviada desde el frontend
$password = $data['password'];

// Consulta SQL para buscar el usuario en la base de datos
$sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";

// ejecuta la consulta
$resultado = $conn->query($sql);

// Verifica si el usuario existe
if ($resultado->num_rows > 0) {

    // Obtiene los datos del usuario encontrado
    $fila = $resultado->fetch_assoc();

    // Verifica si la contraseña ingresada coincide con la contraseña encriptada almacenada
    if (password_verify($password, $fila['password'])) {

        // Devuelve mensaje de autenticación correcta
        echo json_encode([
            "mensaje" => "Autenticación satisfactoria"
        ]);

    } else {

        // Devuelve mensaje si la contraseña es incorrecta
        echo json_encode([
            "mensaje" => "Error en la autenticación"
        ]);
    }

} else {

    // Devuelve mensaje si el usuario no existe
    echo json_encode([
        "mensaje" => "Usuario no encontrado"
    ]);
}

?>