<?php
require_once 'auth.php';

if (isset($_SESSION['usuario'])) {
    header('Location: /usuarios/index.php');
    exit;
}

header('Location: /login.php');
exit;

