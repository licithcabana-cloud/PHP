<?php
$conn = new mysqli("localhost", "root", "", "usuario_php");
if ($conn->connect_error) { die("Error conexión: " . $conn->connect_error); }

$username = 'admin';
$password = password_hash('12345', PASSWORD_DEFAULT); // genera un hash fuerte
$rol = 'admin';

$sql = "INSERT INTO login_user (username, password, rol) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $password, $rol);
$stmt->execute();

echo "✅ Usuario admin creado correctamente";
