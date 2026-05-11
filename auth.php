<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verificarSesion(): void
{
    if (!isset($_SESSION['usuario'])) {
        header('Location: /login.php');
        exit;
    }
}

function usuarioActual(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

