<?php
session_start();
require_once __DIR__ . '/db.php';

$db = getDB(); 

$nombre = '';
$correo = '';
$id = null;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $db->prepare('SELECT * FROM usuarios WHERE id = :id');
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $res = $stmt->execute();
    if ($row = $res->fetchArray(SQLITE3_ASSOC)) {
        $nombre = $row['nombre'];
        $correo = $row['correo'];
    } else {
        $_SESSION['flash'] = 'Usuario no encontrado.';
        header('Location: usuarios.php');
        exit;
    }
}

$flash = '';
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?php echo $id ? 'Editar usuario' : 'Nuevo usuario'; ?></title>
    <style>label{display:block;margin-top:8px;}input[type=text],input[type=email]{width:300px}</style>
</head>
<body>
    <h3><?php echo $id ? 'Editar usuario' : 'Registro de usuarios'; ?></h3>
    <?php if ($flash): ?><p style="color:green"><?php echo htmlspecialchars($flash); ?></p><?php endif; ?>
    <form action="guardar.php" method="post">
        <label>Nombre completo
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
        </label>
        <label>Correo electrónico
            <input type="email" name="correo" value="<?php echo htmlspecialchars($correo); ?>" required>
        </label>
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
        <?php endif; ?>
        <br>
        <button type="submit"><?php echo $id ? 'Actualizar' : 'Guardar'; ?></button>
    </form>
    <p><a href="usuarios.php">Ver lista de usuarios</a></p>
</body>
</html>
