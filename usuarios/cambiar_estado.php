<?php
require_once __DIR__ . '/../auth.php';
verificarSesion();
require_once __DIR__ . '/../conexion.php';
require_once 'funciones.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirigirConError('index.php', 'Usuario no valido.');
}

$stmt = $pdo->prepare("SELECT estado FROM usuarios WHERE id_usuario = :id");
$stmt->execute(['id' => $id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    redirigirConError('index.php', 'Usuario no encontrado.');
}

$nuevoEstado = $usuario['estado'] === 'Activo' ? 'Inactivo' : 'Activo';

$stmt = $pdo->prepare("UPDATE usuarios SET estado = :estado WHERE id_usuario = :id");
$stmt->execute([
    'estado' => $nuevoEstado,
    'id' => $id,
]);

redirigirConMensaje('index.php', 'Estado actualizado correctamente.');
