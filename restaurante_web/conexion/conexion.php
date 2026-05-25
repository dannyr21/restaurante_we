<?php

$host = "localhost";
$usuario = "root";
$password = "";
$basedatos = "restaurante_docker";

$conexion = new mysqli($host, $usuario, $password, $basedatos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// echo "Conexión exitosa";

?>