<?php
require_once __DIR__ . '/session_check.php';

// Detectar ruta relativa para assets
$base = (strpos($_SERVER['PHP_SELF'], '/public/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'BusTrails CA' ?></title>
    <link rel="stylesheet" href="<?= $base ?>css/style.css">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🚌</text></svg>">
</head>
<body>
<nav class="navbar">
    <a href="<?= $base ?>public/index.php" class="brand">Bus<span>Trails</span></a>
    <ul class="nav-links">
        <li><a href="<?= $base ?>public/index.php">Inicio</a></li>
        <li><a href="<?= $base ?>public/horarios.php">Horarios</a></li>
        <li><a href="<?= $base ?>public/contacto.php">Contacto</a></li>
        <?php if (isLoggedIn()): ?>
            <li><a href="<?= $base ?>public/compra.php">Comprar Tiquete</a></li>
            <li><a href="<?= $base ?>public/mis-tiquetes.php">Mis Tiquetes</a></li>
            <li><a href="<?= $base ?>public/logout.php" class="btn-nav">Salir</a></li>
        <?php else: ?>
            <li><a href="<?= $base ?>public/register.php">Registrarse</a></li>
            <li><a href="<?= $base ?>public/login.php" class="btn-nav">Ingresar</a></li>
        <?php endif; ?>
    </ul>
</nav>
