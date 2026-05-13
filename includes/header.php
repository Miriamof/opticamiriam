<?php
require_once __DIR__ . '/../config/config.php';
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>/style.css"
</head>
<body>

<nav class="navbar">
    <a href="<?= SITE_URL ?>" class="navbar-logo">Óptica<span>Miriam</span></a>

    <ul class="navbar-links">
        <li><a href="<?= SITE_URL ?>/catalogo.php">Catálogo</a></li>
        <li><a href="<?= SITE_URL ?>/recomendador.html">Recomendador</a></li>
    </ul>

    <div class="navbar-acciones">
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="<?= SITE_URL ?>/mi-cuenta.php">Mi cuenta</a>
            <a href="<?= SITE_URL ?>/logout.php">Cerrar sesión</a>
        <?php else: ?>
            <a href="<?= SITE_URL ?>/login.php" class="btn-nav-login">Iniciar sesión</a>
        <?php endif; ?>
        <a href="<?= SITE_URL ?>/carrito.php" class="btn-nav-carrito">🛒 Carrito</a>
    </div>
</nav>