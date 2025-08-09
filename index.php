<?php
// index.php - Pagina principal con lista de contactos
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: inicio.php");
    exit();
}

// Incluir configuracion de base de datos
require_once 'config.php';

$mensaje = '';

// Procesar formulario para agregar contacto
if ($_POST && isset($_POST['agregar_contacto'])) {
    $nombre = trim($_POST['nombre_contacto']);
    $telefono = trim($_POST['telefono']);
    $email = trim($_POST['email_contacto']);
    
    if ($nombre) {
        $error = false;
        
        // Validacion de telefono duplicado
        if (!empty($telefono)) {
            $stmt = $pdo->prepare("SELECT id FROM contactos WHERE telefono = ? AND usuario_id = ?");
            $stmt->execute([$telefono, $_SESSION['user_id']]);
            
            if ($stmt->rowCount() > 0) {
                $mensaje = "El numero de telefono ya existe en tus contactos";
                $error = true;
            }
        }
        
        // Validacion de email duplicado
        if (!empty($email) && !$error) {
            $stmt = $pdo->prepare("SELECT id FROM contactos WHERE email = ? AND usuario_id = ?");
            $stmt->execute([$email, $_SESSION['user_id']]);
            
            if ($stmt->rowCount() > 0) {
                $mensaje = "El email ya existe en tus contactos";
                $error = true;
            }
        }
        
        // Si no hay errores, insertar el contacto
        if (!$error) {
            $stmt = $pdo->prepare("INSERT INTO contactos (usuario_id, nombre, telefono, email) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $nombre, $telefono, $email])) {
                $mensaje = "Contacto agregado exitosamente";
            } else {
                $mensaje = "Error al agregar contacto";
            }
        }
    } else {
        $mensaje = "El nombre del contacto es obligatorio";
    }
}

// Procesar logout
if ($_POST && isset($_POST['logout'])) {
    session_destroy();
    header("Location: inicio.php");
    exit();
}

// Obtener todos los contactos del usuario actual
$stmt = $pdo->prepare("SELECT * FROM contactos WHERE usuario_id = ? ORDER BY nombre");
$stmt->execute([$_SESSION['user_id']]);
$contactos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>App de Contactos</title>
</head>
<body>
    <h1>App de Contactos</h1>
    
    <?php if ($mensaje): ?>
        <p><strong><?php echo $mensaje; ?></strong></p>
    <?php endif; ?>
    
    <h2>Bienvenido <?php echo $_SESSION['user_name']; ?></h2>
    
    <form method="post">
        <input type="submit" name="logout" value="Cerrar Sesion">
    </form>
    
    <hr>
    
    <h2>Agregar Contacto</h2>
    <form method="post">
        <table>
            <tr>
                <td>Nombre:</td>
                <td><input type="text" name="nombre_contacto" required></td>
            </tr>
            <tr>
                <td>Telefono:</td>
                <td><input type="text" name="telefono"></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email_contacto"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="agregar_contacto" value="Agregar Contacto"></td>
            </tr>
        </table>
    </form>
    
    <hr>
    
    <h2>Mis Contactos</h2>
    <?php if (empty($contactos)): ?>
        <p>No tienes contactos registrados</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>Nombre</th>
                <th>Telefono</th>
                <th>Email</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($contactos as $contacto): ?>
                <tr>
                    <td><?php echo $contacto['nombre']; ?></td>
                    <td><?php echo $contacto['telefono']; ?></td>
                    <td><?php echo $contacto['email']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($contacto['fecha_creacion'])); ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $contacto['id']; ?>">Editar</a>
                        <a href="eliminar.php?id=<?php echo $contacto['id']; ?>">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>