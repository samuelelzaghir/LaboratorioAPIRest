<?php

require_once __DIR__ . '/vendor/autoload.php';

use Samue\ApiRestJwt\Database;

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($usuario === '' || $password === '') {
        $mensaje = 'Debe completar todos los campos.';
    } else {
        try {
            $db = new Database();
            $conexion = $db->conectar();

            $passwordHash = password_hash($password, PASSWORD_BCRYPT);

            $sql = "INSERT INTO usuarios (usuario, password) VALUES (:usuario, :password)";
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':usuario', $usuario);
            $stmt->bindParam(':password', $passwordHash);
            $stmt->execute();

            $mensaje = 'Usuario admin registrado correctamente con password_hash().';

        } catch (Exception $e) {
            $mensaje = 'Error: el usuario ya existe o no se pudo registrar.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Admin</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="contenedor">
        <h2>Registro de Usuario Administrador</h2>

        <form method="POST">
            <label>Usuario:</label>
            <input type="text" name="usuario" required>

            <label>Contraseña:</label>
            <input type="password" name="password" required>

            <button type="submit">Registrar Admin</button>
        </form>

        <?php if ($mensaje !== ''): ?>
            <p class="mensaje"><?php echo htmlspecialchars($mensaje); ?></p>
        <?php endif; ?>
    </div>
</body>
</html>