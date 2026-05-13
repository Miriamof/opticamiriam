<?php
session_start();
require_once 'config/database.php';
$db = (new Database())->getConexion();

// Si no está logueado lo mandamos al login
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Si el carrito está vacío lo mandamos al carrito
if (empty($_SESSION['carrito'])) {
    header('Location: carrito.php');
    exit;
}

$error  = '';
$exito  = '';

// Procesamos el pedido cuando se envía el formulario
if (isset($_POST['confirmar'])) {

    $direccion = trim($_POST['direccion']);
    $ciudad    = trim($_POST['ciudad']);
    $cp        = trim($_POST['cp']);

    if (empty($direccion) || empty($ciudad) || empty($cp)) {
        $error = 'Por favor rellena todos los campos.';
    } else {

        // Calculamos el total
        $ids        = array_keys($_SESSION['carrito']);
        $marcadores = implode(',', array_fill(0, count($ids), '?'));
        $stmt       = $db->prepare("SELECT * FROM productos WHERE id IN ($marcadores)");
        $stmt->execute($ids);
        $productos  = $stmt->fetchAll();

        $total = 0;
        foreach ($productos as $p) {
            $cantidad = $_SESSION['carrito'][$p['id']];
            $precio   = $p['precio_oferta'] ?? $p['precio'];
            $total   += $precio * $cantidad;
        }

        // Añadimos el envío si es necesario
        if ($total < 50) $total += 4.99;

        // Insertamos el pedido
        $stmt = $db->prepare("
            INSERT INTO pedidos (usuario_id, total, direccion_envio, ciudad_envio, cp_envio, estado)
            VALUES (?, ?, ?, ?, ?, 'pendiente')
        ");
        $stmt->execute([$_SESSION['usuario_id'], $total, $direccion, $ciudad, $cp]);
        $pedido_id = $db->lastInsertId();

        // Insertamos el detalle del pedido
        foreach ($productos as $p) {
            $cantidad = $_SESSION['carrito'][$p['id']];
            $precio   = $p['precio_oferta'] ?? $p['precio'];

            $stmt = $db->prepare("
                INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$pedido_id, $p['id'], $cantidad, $precio]);
        }

        // Vaciamos el carrito
        $_SESSION['carrito'] = [];

        $exito = '✅ ¡Pedido realizado correctamente! Número de pedido: #' . $pedido_id;
    }
}

require_once 'includes/header.php';
?>

<main style="max-width:600px; margin:100px auto; padding:20px">

    <h1 style="margin-bottom:24px">Finalizar compra</h1>

    <?php if ($error): ?>
        <p style="color:red; margin-bottom:16px"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($exito): ?>
        <div style="background:#d1fae5; color:#065f46; padding:20px; border-radius:8px; margin-bottom:20px">
            <p><?= $exito ?></p>
        </div>
        <a href="index.php" style="display:inline-block; padding:12px 24px; background:#222; color:white; border-radius:8px">
            Volver al inicio
        </a>

    <?php else: ?>

        <form method="POST" style="display:flex; flex-direction:column; gap:16px">

            <div>
                <label style="display:block; font-weight:bold; margin-bottom:6px">Dirección de envío *</label>
                <input type="text" name="direccion" required
                       style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px"
                       placeholder="Calle, número, piso...">
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px">
                <div>
                    <label style="display:block; font-weight:bold; margin-bottom:6px">Ciudad *</label>
                    <input type="text" name="ciudad" required
                           style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px"
                           placeholder="Madrid">
                </div>
                <div>
                    <label style="display:block; font-weight:bold; margin-bottom:6px">Código postal *</label>
                    <input type="text" name="cp" required
                           style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px"
                           placeholder="28001">
                </div>
            </div>

            <div style="background:#f5f5f5; padding:16px; border-radius:8px">
                <h3 style="margin-bottom:12px; font-size:15px">Resumen del pedido</h3>
                <?php
                $ids        = array_keys($_SESSION['carrito']);
                $marcadores = implode(',', array_fill(0, count($ids), '?'));
                $stmt       = $db->prepare("SELECT * FROM productos WHERE id IN ($marcadores)");
                $stmt->execute($ids);
                $productos  = $stmt->fetchAll();
                $total      = 0;

                foreach ($productos as $p):
                    $cantidad = $_SESSION['carrito'][$p['id']];
                    $precio   = $p['precio_oferta'] ?? $p['precio'];
                    $subtotal = $precio * $cantidad;
                    $total   += $subtotal;
                ?>
                    <div style="display:flex; justify-content:space-between; margin-bottom:8px; font-size:14px">
                        <span><?= htmlspecialchars($p['nombre']) ?> x<?= $cantidad ?></span>
                        <span><?= number_format($subtotal, 2, ',', '.') ?> €</span>
                    </div>
                <?php endforeach; ?>

                <hr style="margin:10px 0; border-color:#ddd">

                <div style="display:flex; justify-content:space-between; font-size:14px">
                    <span>Envío</span>
                    <span><?= $total >= 50 ? 'Gratis 🎉' : '4,99 €' ?></span>
                </div>

                <div style="display:flex; justify-content:space-between; font-weight:bold; font-size:16px; margin-top:10px">
                    <span>Total</span>
                    <span><?= number_format($total >= 50 ? $total : $total + 4.99, 2, ',', '.') ?> €</span>
                </div>
            </div>

            <button type="submit" name="confirmar"
                    style="padding:14px; background:#222; color:white; border:none; border-radius:8px; font-size:16px; cursor:pointer">
                ✅ Confirmar pedido
            </button>

            <a href="carrito.php" style="text-align:center; color:#888; font-size:14px">
                ← Volver al carrito
            </a>

        </form>

    <?php endif; ?>

</main>

<?php require_once 'includes/footer.php'; ?>