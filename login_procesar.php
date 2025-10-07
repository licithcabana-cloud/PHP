<?php
require_once "ConexionBD_productos.php";
$conexion = conectarBD();

if (empty($_POST['usuario']) || empty($_POST['contrasena'])) {
    echo "⚠️ Debes ingresar usuario y contraseña";
    exit;
}

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND contrasena = '$contrasena'";
$resultado = $conexion->query($sql);

if ($resultado && $resultado->num_rows > 0) {
    session_start();
    $_SESSION['usuario'] = $usuario;
    header("Location: productos.php");
    exit;
} else {
    echo "❌ Usuario o contraseña incorrectos";
}
?>
