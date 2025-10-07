<?php
function conectarBD() {
    $host = "localhost";
    $usuario = "root"; // Usuario por defecto de XAMPP
    $password = "";    // Deja vacío si no tienes contraseña
    $bd = "productos_php";

    $conexion = new mysqli($host, $usuario, $password, $bd);

    if ($conexion->connect_error) {
        die("❌ Error al conectar con la base de datos: " . $conexion->connect_error);
    }

    return $conexion;
}
?>
