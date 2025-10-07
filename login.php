<?php
// Iniciar sesión lo más arriba posible
session_start();

/**
 * Conexión a la base de datos
 */
function conectarBD() {
    $host = "localhost";
    $dbuser = "root";
    $dbpass = "";
    $dbname = "usuario_php";
    $conn = new mysqli($host, $dbuser, $dbpass, $dbname);
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }
    return $conn;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Por favor ingrese usuario y contraseña";
    } else {
        $conn = conectarBD();
        $sql = "SELECT id, username, password FROM login_user WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            // Compara directamente, sin hash (como lo tienes actualmente)
            if ($password === $user['password']) {
                // Regenerar ID de sesión por seguridad
                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['loggedin'] = true;

                // Obtener el nuevo session_id
                $session_id = session_id();

                // Verificar que realmente existe
                if (empty($session_id)) {
                    $session_id = uniqid('ses_', true); // respaldo
                }

                // Registrar acción
                $accion = "login";
                $descripcion = "El usuario " . $user['username'] . " inició sesión.";
                $fecha = date("Y-m-d H:i:s");

                $sql_log = "INSERT INTO log_sistema (usuario_id, accion, descripcion, fecha, session_id)
                            VALUES (?, ?, ?, ?, ?)";
                $stmt_log = $conn->prepare($sql_log);
                $stmt_log->bind_param("issss", $user['id'], $accion, $descripcion, $fecha, $session_id);
                $stmt_log->execute();
                $stmt_log->close();

                // Redirigir
                header("Location: conexionBD_leer_registrar_eliminar_editar_css_sesion.php");
                exit;
            } else {
                $error = "Contraseña incorrecta";
            }
        } else {
            $error = "Usuario no encontrado";
        }
        $stmt->close();
        $conn->close();
    }
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Inicio de Sesión</title>
<link rel="stylesheet" href="estilo_login.css" />
</head>
<body>
<h2>Iniciar Sesión</h2>
<?php if (isset($error)) : ?>
    <div style="color:red;"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form action="login.php" method="post">
    <label for="username">Usuario:</label>
    <input type="text" id="username" name="username" required />
    <label for="password">Contraseña:</label>
    <input type="password" id="password" name="password" required />
    <input type="submit" name="login" value="Iniciar Sesión" />
</form>
</body>
</html>
