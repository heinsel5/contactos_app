<?php 
// registro.php - Formulario de registro
session_start();

// Si ya está logueado, redirigir
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Incluir configuracion de base de datos
require_once 'config.php';

$mensaje = '';

// Procesar registro
if ($_POST && isset($_POST['registro'])) {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    if ($nombre && $email && $password && $confirm_password) {
        if ($password !== $confirm_password) {
            $mensaje = "Las passwords no coinciden";
        } elseif (strlen($password) < 6) {
            $mensaje = "La password debe tener al menos 6 caracteres";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() == 0) {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
                
                if ($stmt->execute([$nombre, $email, $password_hash])) {
                    $mensaje = "Usuario registrado exitosamente. Ya puedes iniciar sesion";
                } else {
                    $mensaje = "Error al registrar usuario";
                }
            } else {
                $mensaje = "El email ya existe";
            }
        }
    } else {
        $mensaje = "Todos los campos son obligatorios";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro - App de Contactos</title>
</head>
<body>
    <h1>Registro de Usuario</h1>
    
    <?php if ($mensaje): ?>
        <p><strong><?php echo $mensaje; ?></strong></p>
    <?php endif; ?>
    
    <form method="post">
        <table>
            <tr>
                <td>Nombre:</td>
                <td><input type="text" name="nombre" required></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td>Confirmar Password:</td>
                <td><input type="password" name="confirm_password" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="registro" value="Registrar"></td>
            </tr>
        </table>
    </form>
    
    <p><a href="inicio.php">Iniciar Sesion</a></p>
</body>
</html>