<?php

// Define que la respuesta será enviada en formato JSON
header("Content-Type: application/json");

// Incluye el archivo que contiene la conexión a la base de datos
include("conexion.php");

// Obtiene los datos enviados en formato JSON y los convierte en un array asociativo
$data = json_decode(file_get_contents("php://input"), true);

// Extrae el nombre de usuario enviado desde el frontend
$usuario = $data['usuario'];

// Extrae la contraseña enviada desde el frontend
$password = $data['password'];

// Consulta SQL para verificar si el usuario ya existe en la base de datos
$sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";

// Ejecuta la consulta SQL
$resultado = $conn->query($sql);

// Verifica si se encontró un usuario con ese nombre
if ($resultado->num_rows > 0) {

    // Devuelve mensaje indicando que el usuario ya existe
    echo json_encode([
        "mensaje" => "El usuario ya existe"
    ]);

} else {

    // Encripta la contraseña usando un hash seguro
    $passwordEncriptada = password_hash($password, PASSWORD_DEFAULT);

    // Consulta SQL para insertar el nuevo usuario en la base de datos
    $insertar = "INSERT INTO usuarios(usuario, password)
VALUES('$usuario', '$passwordEncriptada')";

    // Ejecuta la inserción y verifica si fue exitosa
    if ($conn->query($insertar) === TRUE) {

        // Devuelve mensaje de registro exitoso
        echo json_encode([
            "mensaje" => "Usuario registrado correctamente"
        ]);

    } else {

        // Devuelve mensaje si ocurre un error al registrar
        echo json_encode([
            "mensaje" => "Error al registrar"
        ]);
    }
}
?>