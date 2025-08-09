<?php
// editar.php - Editar contacto
session_start();

// Verificar si usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: inicio.php");
    exit();
}

// Incluir configuracion de base de datos
require_once 'config.php';

$mensaje = '';

// Verificar si se proporciono un ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$contacto_id = $_GET['id'];

// Obtener datos del contacto
$stmt = $pdo->prepare("SELECT * FROM contactos WHERE id = ? AND usuario_id = ?");
$stmt->execute([$contacto_id, $_SESSION['user_id']]);
$contacto = $stmt->fetch();

// Verificar si el contacto existe y pertenece al usuario actual
if (!$contacto) {
    header("Location: index.php");
    exit();
}

// Procesar actualizacion
if ($_POST && isset($_POST['actualizar_contacto'])) {
    $nombre = trim($_POST['nombre_contacto']);
    $telefono = trim($_POST['telefono']);
    $email = trim($_POST['email_contacto']);
    
    if ($nombre) {
        $error = false;
        
        // Verificar si el telefono ya existe (excluyendo el contacto actual)
        if (!empty($telefono)) {
            $stmt = $pdo->prepare("SELECT id FROM contactos WHERE telefono = ? AND usuario_id = ? AND id != ?");
            $stmt->execute([$telefono, $_SESSION['user_id'], $contacto_id]);
            
            if ($stmt->rowCount() > 0) {
                $mensaje = "El numero de telefono ya existe en tus contactos";
                $error = true;
            }
        }
        
        // Verificar si el email ya existe (excluyendo el contacto actual)
        if (!empty($email) && !$error) {
            $stmt = $pdo->prepare("SELECT id FROM contactos WHERE email = ? AND usuario_id = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['user_id'], $contacto_id]);
            
            if ($stmt->rowCount() > 0) {
                $mensaje = "El email ya existe en tus contactos";
                $error = true;
            }
        }
        
        // Si no hay errores, actualizar contacto
        if (!$error) {
            $stmt = $pdo->prepare("UPDATE contactos SET nombre = ?, telefono = ?, email = ? WHERE id = ? AND usuario_id = ?");
            if ($stmt->execute([$nombre, $telefono, $email, $contacto_id, $_SESSION['user_id']])) {
                $mensaje = "Contacto actualizado exitosamente";
                header("refresh:2;url=index.php");
            } else {
                $mensaje = "Error al actualizar contacto";
            }
        }
    } else {
        $mensaje = "El nombre del contacto es obligatorio";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Contacto</title>
</head>
<body>
    <h1>Editar Contacto</h1>
    
    <?php if ($mensaje): ?>
        <p><strong><?php echo $mensaje; ?></strong></p>
    <?php endif; ?>
    
    <p><a href="index.php">Volver a la lista</a></p>
    
    <form method="post">
        <table>
            <tr>
                <td>Nombre:</td>
                <td><input type="text" name="nombre_contacto" value="<?php echo $contacto['nombre']; ?>" required></td>
            </tr>
            <tr>
                <td>Telefono:</td>
                <td><input type="text" name="telefono" value="<?php echo $contacto['telefono']; ?>"></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email_contacto" value="<?php echo $contacto['email']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input type="submit" name="actualizar_contacto" value="Actualizar Contacto">
                    <a href="index.php">Cancelar</a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>