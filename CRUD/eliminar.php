<?php
session_start();
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Método no permitido.';
    exit;
}

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    $_SESSION['flash'] = 'ID inválido.';
    header('Location: usuarios.php');
    exit;
}


$id = (int) $_POST['id'];
$db = getDB();
$stmt = $db->prepare('DELETE FROM usuarios WHERE id = :id');
$stmt->bindValue(':id', $id, SQLITE3_INTEGER);
$res = $stmt->execute();

$_SESSION['flash'] = $res ? 'Usuario eliminado.' : 'Error al eliminar.';
header('Location: usuarios.php');
exit;
?>
