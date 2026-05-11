<?php
require_once __DIR__ . '/../auth.php';
verificarSesion();
require_once __DIR__ . '/../conexion.php';
require_once 'funciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigirConError('crear.php', 'Solicitud no valida.');
}

$datos = [
    'username' => limpiarTexto($_POST['username'] ?? ''),
    'nombre_completo' => limpiarTexto($_POST['nombre_completo'] ?? ''),
    'email' => limpiarTexto($_POST['email'] ?? ''),
    'password' => $_POST['password'] ?? '',
    'rol' => limpiarTexto($_POST['rol'] ?? ''),
    'estado' => limpiarTexto($_POST['estado'] ?? 'Activo'),
];

$errores = validarUsuario($datos);

if (count($errores) > 0) {
    redirigirConError('crear.php', implode(' ', $errores));
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO usuarios (username, nombre_completo, email, password, rol, estado)
         VALUES (:username, :nombre_completo, :email, :password, :rol, :estado)"
    );

    $stmt->execute([
        'username' => $datos['username'],
        'nombre_completo' => $datos['nombre_completo'],
        'email' => $datos['email'],
        'password' => password_hash($datos['password'], PASSWORD_DEFAULT),
        'rol' => $datos['rol'],
        'estado' => $datos['estado'],
    ]);

    redirigirConMensaje('index.php', 'Usuario registrado correctamente.');
} catch (PDOException $e) {
    redirigirConError('crear.php', 'No se pudo registrar el usuario. Verifica que username o email no esten repetidos.');
}
