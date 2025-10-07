<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login de Productos</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; text-align: center; margin-top: 100px; }
        form { background: white; display: inline-block; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px gray; }
        input { margin: 10px; padding: 10px; width: 200px; }
        button { padding: 10px 20px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <form action="login_procesar.php" method="POST">
        <input type="text" name="usuario" placeholder="Usuario" required><br>
        <input type="password" name="contrasena" placeholder="Contraseña" required><br>
        <button type="submit">Ingresar</button>
    </form>
</body>
</html>
