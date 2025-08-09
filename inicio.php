<?php 
// inicio.php - Formulario de inicio de sesion
session_start();

// Si ya está logueado, redirigir
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Incluir configuracion de base de datos
require_once 'config.php';

$mensaje = '';

// Procesar login
if ($_POST && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT id, nombre, password FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['nombre'];
            header("Location: index.php");
            exit();
        } else {
            $mensaje = "Email o password incorrectos";
        }
    } else {
        $mensaje = "Todos los campos son obligatorios";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Iniciar Sesion - App de Contactos</title>
</head>
<body>
    <h1>Iniciar Sesion</h1>
    
    <?php if ($mensaje): ?>
        <p><strong><?php echo $mensaje; ?></strong></p>
    <?php endif; ?>
    
    <form method="post">
        <table>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td>Password:</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="login" value="Iniciar Sesion"></td>
            </tr>
        </table>
    </form>
    
    <p><a href="registro.php">Registrarse</a></p>
</body>
</html>