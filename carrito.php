<?php
session_start();
require_once 'config/database.php';
$db = (new Database())->getConexion();

// El carrito lo guardamos en la sesión
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Procesamos las acciones del carrito
if (isset($_POST['accion'])) {
    $pid = (int)$_POST['producto_id'];

    if ($_POST['accion'] === 'añadir') {
        if (isset($_SESSION['carrito'][$pid])) {
            $_SESSION['carrito'][$pid]++;
        } else {
            $_SESSION['carrito'][$pid] = 1;
        }
        header('Location: carrito.php');
        exit;
    }

    if ($_POST['accion'] === 'quitar') {
        if (isset($_SESSION['carrito'][$pid])) {
            $_SESSION['carrito'][$pid]--;
            if ($_SESSION['carrito'][$pid] <= 0) {
                unset($_SESSION['carrito'][$pid]);
            }
        }
        header('Location: carrito.php');
        exit;
    }

    if ($_POST['accion'] === 'eliminar') {
        unset($_SESSION['carrito'][$pid]);
        header('Location: carrito.php');
        exit;
    }
}

$items = [];
$total = 0;

if (!empty($_SESSION['carrito'])) {
    $ids        = array_keys($_SESSION['carrito']);
    $marcadores = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $db->prepare("SELECT * FROM productos WHERE id IN ($marcadores)");
    $stmt->execute($ids);
    $productos = $stmt->fetchAll();

    foreach ($productos as $p) {
        $cantidad = $_SESSION['carrito'][$p['id']];
        $precio   = $p['precio_oferta'] ?? $p['precio'];
        $subtotal = $precio * $cantidad;
        $total   += $subtotal;

        $items[] = [
            'producto' => $p,
            'cantidad' => $cantidad,
            'precio'   => $precio,
            'subtotal' => $subtotal,
        ];
    }
}

require_once 'includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/carrito.css">

<header class="carrito-header">
    <h1 class="carrito-titulo">Mi <em>carrito</em></h1>
</header>

<?php if (empty($items)): ?>

    <div class="carrito-vacio">
        <div class="vacio-icono">🛒</div>
        <h2>Tu carrito está vacío</h2>
        <p>Aún no has añadido ningún producto.</p>
        <a href="catalogo.php" class="btn-primario">Ver catálogo</a>
    </div>

<?php else: ?>

<div class="carrito-layout">

    <!-- Productos -->
    <main class="carrito-productos">
        <?php foreach ($items as $item): ?>
            <div class="carrito-item">

                <div class="item-imagen">
                    <?php if ($item['producto']['imagen_principal']): ?>
                        <img src="uploads/productos/<?= htmlspecialchars($item['producto']['imagen_principal']) ?>"
                             alt="<?= htmlspecialchars($item['producto']['nombre']) ?>">
                    <?php else: ?>
                        👓
                    <?php endif; ?>
                </div>

                <div class="item-info">
                    <div class="item-nombre"><?= htmlspecialchars($item['producto']['nombre']) ?></div>
                    <div class="item-precio-unitario">
                        <?= number_format($item['precio'], 2, ',', '.') ?> € / unidad
                    </div>
                </div>

                <!-- Cantidad -->
                <div class="item-cantidad">
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="producto_id" value="<?= $item['producto']['id'] ?>">
                        <input type="hidden" name="accion" value="quitar">
                        <button type="submit" class="cant-btn">−</button>
                    </form>

                    <span class="cant-numero"><?= $item['cantidad'] ?></span>

                    <form method="POST" style="display:inline">
                        <input type="hidden" name="producto_id" value="<?= $item['producto']['id'] ?>">
                        <input type="hidden" name="accion" value="añadir">
                        <button type="submit" class="cant-btn">+</button>
                    </form>
                </div>

                <div class="item-total">
                    <?= number_format($item['subtotal'], 2, ',', '.') ?> €
                </div>

                <!-- Eliminar -->
                <form method="POST" style="display:inline">
                    <input type="hidden" name="producto_id" value="<?= $item['producto']['id'] ?>">
                    <input type="hidden" name="accion" value="eliminar">
                    <button type="submit" class="item-eliminar">✕</button>
                </form>

            </div>
        <?php endforeach; ?>
    </main>

    <!-- Resumen -->
    <aside class="carrito-resumen">
        <h2 class="resumen-titulo">Resumen del pedido</h2>
        <div class="resumen-desglose">
            <div class="resumen-fila">
                <span>Subtotal</span>
                <span><?= number_format($total, 2, ',', '.') ?> €</span>
            </div>
            <div class="resumen-fila">
                <span>Envío</span>
                <span><?= $total >= 50 ? 'Gratis 🎉' : '4,99 €' ?></span>
            </div>
            <div class="resumen-fila total">
                <span>Total</span>
                <span>
                    <?= number_format($total >= 50 ? $total : $total + 4.99, 2, ',', '.') ?> €
                </span>
            </div>
        </div>

        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="checkout.php" class="btn-checkout">Finalizar compra →</a>
        <?php else: ?>
            <a href="login.php" class="btn-checkout">Inicia sesión para comprar →</a>
        <?php endif; ?>
    </aside>

</div>

<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>