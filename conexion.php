<?php

// Variable que guarda el nombre del servidor de base de datos
$host = "localhost";

// Variable que guarda el usuario de la base de datos
$user = "root";

// Variable que guarda la contraseña de la base de datos
$pass = "";

// Variable que guarda el nombre de la base de datos
$db = "api_login";

// Crear conexión con MySQL usando mysqli
$conn = new mysqli($host, $user, $pass, $db);

// Verificar si hubo error en la conexión
if ($conn->connect_error) {
    // Mostrar mensaje y detener el programa si falla la conexión
    die("Error de conexión");
}

?>