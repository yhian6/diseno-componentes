<?php
require_once __DIR__ . '/../auth.php';
verificarSesion();
require_once __DIR__ . '/../conexion.php';
require_once 'funciones.php';

$usuarioActual = usuarioActual();

$busqueda = limpiarTexto($_GET['buscar'] ?? '');

if ($busqueda !== '') {
    $stmt = $pdo->prepare(
        "SELECT id_usuario, username, nombre_completo, email, rol, estado
         FROM usuarios
         WHERE username LIKE :buscar
            OR nombre_completo LIKE :buscar
            OR email LIKE :buscar
            OR rol LIKE :buscar
         ORDER BY id_usuario DESC"
    );
    $stmt->execute(['buscar' => '%' . $busqueda . '%']);
} else {
    $stmt = $pdo->query(
        "SELECT id_usuario, username, nombre_completo, email, rol, estado
         FROM usuarios
         ORDER BY id_usuario DESC"
    );
}

$usuarios = $stmt->fetchAll();
$totalUsuarios = count($usuarios);
$usuariosActivos = count(array_filter($usuarios, function ($usuario) {
    return $usuario['estado'] === 'Activo';
}));
$usuariosInactivos = $totalUsuarios - $usuariosActivos;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <main class="contenedor">
        <header class="barra-superior">
            <div class="marca">
                <span class="marca-icono">DC</span>
                <span>Diseno Componentes</span>
            </div>
            <div class="acciones">
                <span class="usuario-chip"><?= escapar($usuarioActual['nombre_completo'] ?? 'Usuario'); ?></span>
                <a class="btn secundario" href="/logout.php">Salir</a>
            </div>
        </header>

        <div class="encabezado">
            <div>
                <p class="eyebrow">Modulo de seguridad</p>
                <h1>Usuarios</h1>
                <p class="sesion">Rol actual: <?= escapar($usuarioActual['rol'] ?? ''); ?></p>
            </div>
            <a class="btn" href="crear.php">Nuevo usuario</a>
        </div>

        <section class="metricas">
            <div class="metrica">
                <span>Total</span>
                <strong><?= escapar((string) $totalUsuarios); ?></strong>
            </div>
            <div class="metrica">
                <span>Activos</span>
                <strong><?= escapar((string) $usuariosActivos); ?></strong>
            </div>
            <div class="metrica">
                <span>Inactivos</span>
                <strong><?= escapar((string) $usuariosInactivos); ?></strong>
            </div>
        </section>

        <?php if (isset($_GET['mensaje'])): ?>
            <div class="alerta"><?= escapar($_GET['mensaje']); ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alerta error"><?= escapar($_GET['error']); ?></div>
        <?php endif; ?>

        <section class="panel panel-busqueda">
            <form class="formulario busqueda-form" action="index.php" method="GET">
                <div class="campo completo">
                    <label for="buscar">Buscar usuario</label>
                    <input type="text" id="buscar" name="buscar" value="<?= escapar($busqueda); ?>" placeholder="Username, nombre, email o rol">
                </div>
                <div class="form-acciones">
                    <a class="btn secundario" href="index.php">Limpiar</a>
                    <button class="btn" type="submit">Buscar</button>
                </div>
            </form>
        </section>

        <br>

        <section class="panel tabla-contenedor">
            <?php if (count($usuarios) === 0): ?>
                <div class="vacio">No hay usuarios registrados.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Nombre completo</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?= escapar((string) $usuario['id_usuario']); ?></td>
                                <td><?= escapar($usuario['username']); ?></td>
                                <td><?= escapar($usuario['nombre_completo']); ?></td>
                                <td><?= escapar($usuario['email']); ?></td>
                                <td><?= escapar($usuario['rol']); ?></td>
                                <td>
                                    <span class="badge <?= $usuario['estado'] === 'Activo' ? 'activo' : 'inactivo'; ?>">
                                        <?= escapar($usuario['estado']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="acciones">
                                        <a class="btn secundario" href="editar.php?id=<?= escapar((string) $usuario['id_usuario']); ?>">Editar</a>
                                        <a class="btn estado" href="cambiar_estado.php?id=<?= escapar((string) $usuario['id_usuario']); ?>" onclick="return confirm('Deseas cambiar el estado de este usuario?')">Estado</a>
                                        <a class="btn peligro" href="eliminar.php?id=<?= escapar((string) $usuario['id_usuario']); ?>" onclick="return confirm('Deseas eliminar este usuario?')">Eliminar</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
