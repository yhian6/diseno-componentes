<?php
require_once __DIR__ . '/../auth.php';
verificarSesion();
require_once __DIR__ . '/../conexion.php';
require_once 'funciones.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirigirConError('index.php', 'Usuario no valido.');
}

$stmt = $pdo->prepare(
    "SELECT id_usuario, username, nombre_completo, email, rol, estado
     FROM usuarios
     WHERE id_usuario = :id"
);
$stmt->execute(['id' => $id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    redirigirConError('index.php', 'Usuario no encontrado.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <div class="encabezado">
            <div>
                <p class="eyebrow">Modulo de seguridad</p>
                <h1>Editar usuario</h1>
            </div>
            <a class="btn secundario" href="index.php">Volver</a>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alerta error"><?= escapar($_GET['error']); ?></div>
        <?php endif; ?>

        <section class="panel">
            <form class="formulario" action="actualizar.php" method="POST">
                <input type="hidden" name="id_usuario" value="<?= escapar((string) $usuario['id_usuario']); ?>">

                <div class="campo">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" maxlength="50" value="<?= escapar($usuario['username']); ?>" required>
                </div>

                <div class="campo">
                    <label for="nombre_completo">Nombre completo</label>
                    <input type="text" id="nombre_completo" name="nombre_completo" maxlength="120" value="<?= escapar($usuario['nombre_completo']); ?>" required>
                </div>

                <div class="campo">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="120" value="<?= escapar($usuario['email']); ?>" required>
                </div>

                <div class="campo">
                    <label for="password">Nueva password</label>
                    <input type="password" id="password" name="password" maxlength="255" placeholder="Dejar vacio para mantener la actual">
                </div>

                <div class="campo">
                    <label for="rol">Rol</label>
                    <select id="rol" name="rol" required>
                        <option value="Administrador" <?= $usuario['rol'] === 'Administrador' ? 'selected' : ''; ?>>Administrador</option>
                        <option value="Vendedor" <?= $usuario['rol'] === 'Vendedor' ? 'selected' : ''; ?>>Vendedor</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" required>
                        <option value="Activo" <?= $usuario['estado'] === 'Activo' ? 'selected' : ''; ?>>Activo</option>
                        <option value="Inactivo" <?= $usuario['estado'] === 'Inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>

                <div class="form-acciones">
                    <a class="btn secundario" href="index.php">Cancelar</a>
                    <button class="btn" type="submit">Actualizar</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
