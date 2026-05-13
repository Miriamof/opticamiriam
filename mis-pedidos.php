<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$db = (new Database())->getConexion();

$stmt = $db->prepare("
    SELECT p.*
    FROM pedidos p
    WHERE p.usuario_id = ?
    ORDER BY p.fecha DESC
");
$stmt->execute([$_SESSION['usuario_id']]);
$pedidos = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/cuenta.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/pedidos.css">

<div class="cuenta-layout">

    <aside class="cuenta-sidebar">
        <div class="cuenta-perfil">
            <div class="cuenta-avatar"><?= strtoupper($_SESSION['nombre'][0]) ?></div>
            <div class="cuenta-nombre"><?= htmlspecialchars($_SESSION['nombre']) ?></div>
        </div>
        <nav class="cuenta-menu">
            <a href="mi-cuenta.php" class="menu-item">
                <span class="menu-icono">👤</span> Mi perfil
            </a>
            <a href="mis-pedidos.php" class="menu-item activo">
                <span class="menu-icono">📦</span> Mis pedidos
            </a>
            <a href="recomendador.html" class="menu-item">
                <span class="menu-icono">✨</span> Recomendador
            </a>
            <hr class="menu-separador">
            <a href="logout.php" class="menu-item peligro">
                <span class="menu-icono">🚪</span> Cerrar sesión
            </a>
        </nav>
    </aside>

    <main class="cuenta-contenido">

        <div class="seccion-cabecera-cuenta">
            <div>
                <h1 class="seccion-titulo-cuenta">Mis pedidos</h1>
                <p class="seccion-subtitulo">Historial de tus compras</p>
            </div>
        </div>

        <?php if (empty($pedidos)): ?>
            <div class="sin-pedidos">
                <div class="sin-pedidos-icono">📦</div>
                <h3>No tienes pedidos todavía</h3>
                <p>Cuando realices tu primera compra aparecerá aquí</p>
                <a href="catalogo.php" class="btn-primario">Ir al catálogo</a>
            </div>

        <?php else: ?>
            <div id="listaPedidos">
                <?php foreach ($pedidos as $p): ?>
                    <div class="pedido-card">

                        <div class="pedido-cabecera">
                            <div class="pedido-id-wrap">
                                <span class="pedido-id">#<?= $p['id'] ?></span>
                                <span class="pedido-fecha">
                                    <?= date('d/m/Y', strtotime($p['fecha'])) ?>
                                </span>
                            </div>
                            <span class="pedido-estado <?= $p['estado'] ?>">
                                <?= ucfirst($p['estado']) ?>
                            </span>
                        </div>

                        <div class="pedido-pie">
                            <div class="pedido-total">
                                Total: <strong><?= number_format($p['total'], 2, ',', '.') ?> €</strong>
                            </div>
                            <div>
                                <span style="font-size:13px; color:#888">
                                    Envío a: <?= htmlspecialchars($p['direccion_envio']) ?>
                                </span>
                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php require_once 'includes/footer.php'; ?>