<?php
require_once 'conexion.php';
require_once 'auth.php';

if (isset($_SESSION['usuario'])) {
    header('Location: /usuarios/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Ingresa tu usuario y password.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id_usuario, username, nombre_completo, email, password, rol, estado
             FROM usuarios
             WHERE username = :username
             LIMIT 1"
        );
        $stmt->execute(['username' => $username]);
        $usuario = $stmt->fetch();

        if (!$usuario || !password_verify($password, $usuario['password'])) {
            $error = 'Usuario o password incorrectos.';
        } elseif ($usuario['estado'] !== 'Activo') {
            $error = 'Tu usuario esta inactivo.';
        } else {
            $_SESSION['usuario'] = [
                'id_usuario' => $usuario['id_usuario'],
                'username' => $usuario['username'],
                'nombre_completo' => $usuario['nombre_completo'],
                'email' => $usuario['email'],
                'rol' => $usuario['rol'],
            ];

            header('Location: /usuarios/index.php');
            exit;
        }
    }
}

function escaparLogin(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/usuarios/estilos.css">
</head>
<body class="login-pagina">
    <main class="login-contenedor">
        <section class="login-marca">
            <div class="marca-icono">DC</div>
            <p>Diseno Componentes</p>
            <h1>Gestion de usuarios</h1>
        </section>

        <section class="login-panel">
            <h2>Iniciar sesion</h2>

            <?php if ($error !== ''): ?>
                <div class="alerta error"><?= escaparLogin($error); ?></div>
            <?php endif; ?>

            <form class="formulario login-formulario" action="login.php" method="POST">
                <div class="campo completo">
                    <label for="username">Usuario</label>
                    <input type="text" id="username" name="username" value="<?= escaparLogin($_POST['username'] ?? ''); ?>" required autofocus>
                </div>

                <div class="campo completo">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-acciones">
                    <button class="btn" type="submit">Entrar</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
