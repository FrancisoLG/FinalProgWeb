<?php

$host = "localhost";      
$usuario = "root";      
$contrasena = "";         
$baseDatos = "tienda_cafe"; 


$conn = new mysqli($host, $usuario, $contrasena, $baseDatos);


if ($conn->connect_error) {
    // Error de conexión, muestra mensaje claro
    die("Error de conexión al servidor MySQL: " . $conn->connect_error);
}


$conn->set_charset("utf8");
?>
