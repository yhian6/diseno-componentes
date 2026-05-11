<?php
require_once __DIR__ . '/../auth.php';
verificarSesion();
require_once __DIR__ . '/../conexion.php';
require_once 'funciones.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirigirConError('index.php', 'Usuario no valido.');
}

try {
    $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id_usuario = :id");
    $stmt->execute(['id' => $id]);

    redirigirConMensaje('index.php', 'Usuario eliminado correctamente.');
} catch (PDOException $e) {
    redirigirConError('index.php', 'No se pudo eliminar el usuario.');
}
