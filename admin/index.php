<?php
session_start();
require_once '../config/database.php';
$db = (new Database())->getConexion();

// Seguridad: si no es admin lo mandamos al login
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Contamos productos
$stmt = $db->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1");
$total_productos = $stmt->fetch()['total'];

// Contamos pedidos
$stmt = $db->query("SELECT COUNT(*) as total FROM pedidos");
$total_pedidos = $stmt->fetch()['total'];

// Contamos pedidos pendientes
$stmt = $db->query("SELECT COUNT(*) as total FROM pedidos WHERE estado = 'pendiente'");
$total_pendientes = $stmt->fetch()['total'];

// Contamos pedidos entregados
$stmt = $db->query("SELECT COUNT(*) as total FROM pedidos WHERE estado = 'entregado'");
$total_entregados = $stmt->fetch()['total'];

// Últimos 5 pedidos
$stmt = $db->query("
    SELECT p.*, u.nombre as cliente
    FROM pedidos p
    JOIN usuarios u ON p.usuario_id = u.id
    ORDER BY p.fecha DESC
    LIMIT 5
");
$ultimos_pedidos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - ÓpticaMiriam</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-logo">Óptica<span>Miriam</span></div>
    <div class="sidebar-menu">
        <a href="index.php" class="activo">🏠 Inicio</a>
        <a href="productos.php">👓 Productos</a>
        <a href="pedidos.php">📦 Pedidos</a>
        <hr class="sidebar-sep">
        <a href="../index.php">🌐 Ver tienda</a>
        <a href="../logout.php" class="danger">🚪 Cerrar sesión</a>
    </div>
</div>

<!-- CONTENIDO -->
<div class="contenido">

    <h1 class="page-titulo">Panel de administración</h1>

    <!-- Tarjetas resumen -->
    <div class="cards-grid">
        <div class="card">
            <div class="card-icono">👓</div>
            <div>
                <div class="card-numero"><?= $total_productos ?></div>
                <div class="card-label">Productos</div>
            </div>
        </div>
        <div class="card">
            <div class="card-icono">📦</div>
            <div>
                <div class="card-numero"><?= $total_pedidos ?></div>
                <div class="card-label">Pedidos totales</div>
            </div>
        </div>
        <div class="card">
            <div class="card-icono">⏳</div>
            <div>
                <div class="card-numero"><?= $total_pendientes ?></div>
                <div class="card-label">Pendientes</div>
            </div>
        </div>
        <div class="card">
            <div class="card-icono">✅</div>
            <div>
                <div class="card-numero"><?= $total_entregados ?></div>
                <div class="card-label">Entregados</div>
            </div>
        </div>
    </div>

    <!-- Accesos rápidos -->
    <h2 style="margin-bottom:16px; font-size:16px; color:#444">Accesos rápidos</h2>
    <div class="accesos">
        <a href="productos.php" class="acceso">
            <div class="acceso-icono">➕</div>
            <div class="acceso-texto">Añadir producto</div>
        </a>
        <a href="pedidos.php" class="acceso">
            <div class="acceso-icono">📋</div>
            <div class="acceso-texto">Ver pedidos</div>
        </a>
        <a href="productos.php" class="acceso">
            <div class="acceso-icono">📦</div>
            <div class="acceso-texto">Gestionar stock</div>
        </a>
        <a href="../catalogo.php" class="acceso" target="_blank">
            <div class="acceso-icono">🛍️</div>
            <div class="acceso-texto">Ver catálogo</div>
        </a>
    </div>

    <!-- Últimos pedidos -->
    <div class="tabla-wrap">
        <div class="tabla-header">
            <h2>Últimos pedidos</h2>
            <a href="pedidos.php">Ver todos →</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ultimos_pedidos as $p): ?>
                <tr>
                    <td><strong>#<?= $p['id'] ?></strong></td>
                    <td><?= htmlspecialchars($p['cliente']) ?></td>
                    <td><?= date('d/m/Y', strtotime($p['fecha'])) ?></td>
                    <td><strong><?= number_format($p['total'], 2, ',', '.') ?> €</strong></td>
                    <td><span class="badge <?= $p['estado'] ?>"><?= ucfirst($p['estado']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>