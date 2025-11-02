<?php
session_start();
require_once __DIR__ . '/db.php';
$db = getDB();
$result = $db->query('SELECT * FROM usuarios');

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
    <title>Lista de usuarios</title>
</head>
<body>
    <h2>Lista de usuarios</h2>
    <?php if ($flash): ?>
        <p style="color:green"><?php echo htmlspecialchars($flash); ?></p>
    <?php endif; ?>
    <p><a href="index.php">Crear nuevo usuario</a></p>
    <table border="1" cellpadding="5">
        <tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Acciones</th></tr>
        <?php while ($row = $result->fetchArray(SQLITE3_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                <td><?php echo htmlspecialchars($row['correo']); ?></td>
                <td>
                    <a href="index.php?id=<?php echo urlencode($row['id']); ?>">Editar</a>
                    &nbsp;|&nbsp;
                    <form action="eliminar.php" method="post" style="display:inline" onsubmit="return confirm('¿Eliminar este usuario?');">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['id']); ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>