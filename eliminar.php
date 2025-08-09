<?php 
// eliminar.php - Eliminar contacto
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

// Procesar eliminacion
if ($_POST && isset($_POST['confirmar_eliminar'])) {
    $stmt = $pdo->prepare("DELETE FROM contactos WHERE id = ? AND usuario_id = ?");
    
    if ($stmt->execute([$contacto_id, $_SESSION['user_id']])) {
        $mensaje = "Contacto eliminado exitosamente";
        header("refresh:2;url=index.php");
    } else {
        $mensaje = "Error al eliminar contacto";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Eliminar Contacto</title>
</head>
<body>
    <h1>Eliminar Contacto</h1>
    
    <?php if ($mensaje): ?>
        <p><strong><?php echo $mensaje; ?></strong></p>
    <?php else: ?>
        <p>Estas seguro de que quieres eliminar este contacto?</p>
        
        <table border="1">
            <tr>
                <th>Nombre</th>
                <th>Telefono</th>
                <th>Email</th>
                <th>Fecha</th>
            </tr>
            <tr>
                <td><?php echo $contacto['nombre']; ?></td>
                <td><?php echo $contacto['telefono']; ?></td>
                <td><?php echo $contacto['email']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($contacto['fecha_creacion'])); ?></td>
            </tr>
        </table>
        
        <form method="post">
            <input type="submit" name="confirmar_eliminar" value="SI, Eliminar Contacto">
            <a href="index.php">Cancelar</a>
        </form>
    <?php endif; ?>
</body>
</html>