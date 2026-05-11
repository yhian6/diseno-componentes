<?php
require_once __DIR__ . '/../auth.php';
verificarSesion();
require_once 'funciones.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <div class="encabezado">
            <div>
                <p class="eyebrow">Modulo de seguridad</p>
                <h1>Nuevo usuario</h1>
            </div>
            <a class="btn secundario" href="index.php">Volver</a>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alerta error"><?= escapar($_GET['error']); ?></div>
        <?php endif; ?>

        <section class="panel">
            <form class="formulario" action="guardar.php" method="POST">
                <div class="campo">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" maxlength="50" required>
                </div>

                <div class="campo">
                    <label for="nombre_completo">Nombre completo</label>
                    <input type="text" id="nombre_completo" name="nombre_completo" maxlength="120" required>
                </div>

                <div class="campo">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" maxlength="120" required>
                </div>

                <div class="campo">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" maxlength="255" required>
                </div>

                <div class="campo">
                    <label for="rol">Rol</label>
                    <select id="rol" name="rol" required>
                        <option value="">Seleccione</option>
                        <option value="Administrador">Administrador</option>
                        <option value="Vendedor">Vendedor</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" required>
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>

                <div class="form-acciones">
                    <a class="btn secundario" href="index.php">Cancelar</a>
                    <button class="btn" type="submit">Guardar</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
