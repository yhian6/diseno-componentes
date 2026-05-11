<?php
require_once __DIR__ . '/../auth.php';
verificarSesion();
require_once __DIR__ . '/../conexion.php';
require_once 'funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigirConError('index.php', 'Solicitud no valida.');
}

$id = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);

if (!$id) {
    redirigirConError('index.php', 'Usuario no valido.');
}

$datos = [
    'username' => limpiarTexto($_POST['username'] ?? ''),
    'nombre_completo' => limpiarTexto($_POST['nombre_completo'] ?? ''),
    'email' => limpiarTexto($_POST['email'] ?? ''),
    'password' => $_POST['password'] ?? '',
    'rol' => limpiarTexto($_POST['rol'] ?? ''),
    'estado' => limpiarTexto($_POST['estado'] ?? 'Activo'),
];

$errores = validarUsuario($datos, false);

if (count($errores) > 0) {
    redirigirConError('editar.php?id=' . $id, implode(' ', $errores));
}

try {
    if ($datos['password'] !== '') {
        $stmt = $pdo->prepare(
            "UPDATE usuarios
             SET username = :username,
                 nombre_completo = :nombre_completo,
                 email = :email,
                 password = :password,
                 rol = :rol,
                 estado = :estado
             WHERE id_usuario = :id_usuario"
        );

        $params = [
            'username' => $datos['username'],
            'nombre_completo' => $datos['nombre_completo'],
            'email' => $datos['email'],
            'password' => password_hash($datos['password'], PASSWORD_DEFAULT),
            'rol' => $datos['rol'],
            'estado' => $datos['estado'],
            'id_usuario' => $id,
        ];
    } else {
        $stmt = $pdo->prepare(
            "UPDATE usuarios
             SET username = :username,
                 nombre_completo = :nombre_completo,
                 email = :email,
                 rol = :rol,
                 estado = :estado
             WHERE id_usuario = :id_usuario"
        );

        $params = [
            'username' => $datos['username'],
            'nombre_completo' => $datos['nombre_completo'],
            'email' => $datos['email'],
            'rol' => $datos['rol'],
            'estado' => $datos['estado'],
            'id_usuario' => $id,
        ];
    }

    $stmt->execute($params);
    redirigirConMensaje('index.php', 'Usuario actualizado correctamente.');
} catch (PDOException $e) {
    redirigirConError('editar.php?id=' . $id, 'No se pudo actualizar el usuario. Verifica que username o email no esten repetidos.');
}
