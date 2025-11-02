<?php
session_start();
require_once __DIR__ . '/db.php';

$db = getDB();
$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');

if ($nombre === '' || $correo === '') {
    $_SESSION['flash'] = 'Nombre y correo son requeridos.';
    header('Location: index.php');
    exit;
}

if (!empty($_POST['id'])) {
    $id = (int) $_POST['id'];
    $stmt = $db->prepare('UPDATE usuarios SET nombre = :nombre, correo = :correo WHERE id = :id');
    $stmt->bindValue(':nombre', $nombre, SQLITE3_TEXT);
    $stmt->bindValue(':correo', $correo, SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $res = $stmt->execute();
    $_SESSION['flash'] = $res ? 'Usuario actualizado correctamente.' : 'Error al actualizar.';
} else {
    $stmt = $db->prepare('INSERT INTO usuarios (nombre, correo) VALUES (:nombre, :correo)');
    $stmt->bindValue(':nombre', $nombre, SQLITE3_TEXT);
    $stmt->bindValue(':correo', $correo, SQLITE3_TEXT);
    $res = $stmt->execute();
    $_SESSION['flash'] = $res ? 'Usuario guardado exitosamente.' : 'Error al guardar el usuario.';
}

header('Location: usuarios.php');
exit;
?>