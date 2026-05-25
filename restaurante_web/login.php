<?php

session_start();

require 'conexion/conexion.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios 
            WHERE correo='$correo' 
            AND password='$password'";

    $resultado = $conexion->query($sql);

    if($resultado->num_rows > 0){

        $_SESSION['usuario'] = $correo;

        header("Location: admin/dashboard.php");
        exit();

    }else{

        echo "<script>
                alert('Correo o contraseña incorrectos');
              </script>";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | RESTAURANTE C&D</title>

    <link rel="stylesheet" href="css/styles.css">

</head>
<body>

<!-- =========================
     CONTENEDOR LOGIN
========================= -->

<div class="login-container">

    <div class="login-box">

        <h2>Iniciar Sesión</h2>

        <form action="" method="POST">

            <div class="input-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" required>
            </div>

            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-login-form">
                Ingresar
            </button>

        </form>

        <div class="volver">
            <a href="index.html">← Volver al Inicio</a>
        </div>

    </div>

</div>

<script src="js/scripts.js"></script>

</body>
</html>