<?php

function limpiarTexto(string $valor): string
{
    return trim($valor);
}

function escapar(?string $valor): string
{
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

function redirigirConMensaje(string $url, string $mensaje): void
{
    $separador = strpos($url, '?') !== false ? '&' : '?';
    header('Location: ' . $url . $separador . 'mensaje=' . urlencode($mensaje));
    exit;
}

function redirigirConError(string $url, string $mensaje): void
{
    $separador = strpos($url, '?') !== false ? '&' : '?';
    header('Location: ' . $url . $separador . 'error=' . urlencode($mensaje));
    exit;
}

function validarUsuario(array $datos, bool $passwordObligatorio = true): array
{
    $errores = [];

    if ($datos['username'] === '') {
        $errores[] = 'El username es obligatorio.';
    }

    if ($datos['nombre_completo'] === '') {
        $errores[] = 'El nombre completo es obligatorio.';
    }

    if ($datos['email'] === '') {
        $errores[] = 'El email es obligatorio.';
    } elseif (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no tiene un formato valido.';
    }

    if ($passwordObligatorio && $datos['password'] === '') {
        $errores[] = 'La password es obligatoria.';
    }

    if ($datos['rol'] === '') {
        $errores[] = 'El rol es obligatorio.';
    }

    if (!in_array($datos['estado'], ['Activo', 'Inactivo'], true)) {
        $errores[] = 'El estado seleccionado no es valido.';
    }

    return $errores;
}
