<?php
session_start();
require_once '../config/database.php';
$db = (new Database())->getConexion();

// Seguridad
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

$mensaje = '';

// Cambiar estado del pedido
if (isset($_GET['estado']) && isset($_GET['id'])) {
    $id     = (int)$_GET['id'];
    $estado = $_GET['estado'];

    // Solo permitimos estados válidos
    $estados_validos = ['pendiente', 'pagado', 'enviado', 'entregado', 'cancelado'];
    if (in_array($estado, $estados_validos)) {
        $stmt = $db->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        $stmt->execute([$estado, $id]);
        $mensaje = '✅ Estado actualizado correctamente.';
    }
}

// Filtro por estado
$filtro = isset($_GET['filtro']) ? $_GET['filtro'] : 'todos';

// Obtener pedidos
$sql = "
    SELECT p.*, u.nombre as cliente, u.email
    FROM pedidos p
    JOIN usuarios u ON p.usuario_id = u.id
";

if ($filtro !== 'todos') {
    $sql .= " WHERE p.estado = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$filtro]);
    $pedidos = $stmt->fetchAll();
} else {
    $pedidos = $db->query($sql)->fetchAll();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos - Admin ÓpticaMiriam</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-logo">Óptica<span>Miriam</span></div>
    <div class="sidebar-menu">
        <a href="index.php">🏠 Inicio</a>
        <a href="productos.php">👓 Productos</a>
        <a href="pedidos.php" class="activo">📦 Pedidos</a>
        <hr class="sidebar-sep">
        <a href="../index.php">🌐 Ver tienda</a>
        <a href="../logout.php" class="danger">🚪 Cerrar sesión</a>
    </div>
</div>

<!-- CONTENIDO -->
<div class="contenido">

    <h1 class="page-titulo">Gestión de pedidos</h1>

    <?php if ($mensaje): ?>
        <p class="mensaje-exito"><?= $mensaje ?></p>
    <?php endif; ?>

    <!-- Filtros de estado -->
    <div class="filtros" style="margin-bottom:20px">
        <a href="?filtro=todos"
           style="padding:8px 16px; border-radius:20px; font-size:13px; background:<?= $filtro=='todos' ? '#222' : '#eee' ?>; color:<?= $filtro=='todos' ? 'white' : '#444' ?>">
            Todos
        </a>
        <a href="?filtro=pendiente"
           style="padding:8px 16px; border-radius:20px; font-size:13px; background:<?= $filtro=='pendiente' ? '#222' : '#eee' ?>; color:<?= $filtro=='pendiente' ? 'white' : '#444' ?>">
            Pendientes
        </a>
        <a href="?filtro=enviado"
           style="padding:8px 16px; border-radius:20px; font-size:13px; background:<?= $filtro=='enviado' ? '#222' : '#eee' ?>; color:<?= $filtro=='enviado' ? 'white' : '#444' ?>">
            Enviados
        </a>
        <a href="?filtro=entregado"
           style="padding:8px 16px; border-radius:20px; font-size:13px; background:<?= $filtro=='entregado' ? '#222' : '#eee' ?>; color:<?= $filtro=='entregado' ? 'white' : '#444' ?>">
            Entregados
        </a>
        <a href="?filtro=cancelado"
           style="padding:8px 16px; border-radius:20px; font-size:13px; background:<?= $filtro=='cancelado' ? '#222' : '#eee' ?>; color:<?= $filtro=='cancelado' ? 'white' : '#444' ?>">
            Cancelados
        </a>
    </div>

    <!-- Tabla de pedidos -->
    <div class="tabla-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Cambiar estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pedidos)): ?>
                    <tr>
                        <td colspan="6" style="text-align:center; padding:30px; color:#999">
                            No hay pedidos
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pedidos as $p): ?>
                    <tr>
                        <td><strong>#<?= $p['id'] ?></strong></td>
                        <td>
                            <?= htmlspecialchars($p['cliente']) ?><br>
                            <small style="color:#999"><?= htmlspecialchars($p['email']) ?></small>
                        </td>
                        <td><?= date('d/m/Y', strtotime($p['fecha'])) ?></td>
                        <td><strong><?= number_format($p['total'], 2, ',', '.') ?> €</strong></td>
                        <td><span class="badge <?= $p['estado'] ?>"><?= ucfirst($p['estado']) ?></span></td>
                        <td>
                            <?php if ($p['estado'] === 'pendiente'): ?>
                                <a href="?id=<?= $p['id'] ?>&estado=pagado" class="btn-estado">✅ Pagado</a>
                                <a href="?id=<?= $p['id'] ?>&estado=cancelado" class="btn-estado cancelar">❌ Cancelar</a>
                            <?php elseif ($p['estado'] === 'pagado'): ?>
                                <a href="?id=<?= $p['id'] ?>&estado=enviado" class="btn-estado">🚚 Enviado</a>
                                <a href="?id=<?= $p['id'] ?>&estado=cancelado" class="btn-estado cancelar">❌ Cancelar</a>
                            <?php elseif ($p['estado'] === 'enviado'): ?>
                                <a href="?id=<?= $p['id'] ?>&estado=entregado" class="btn-estado">📦 Entregado</a>
                            <?php else: ?>
                                <span style="color:#999; font-size:13px">Sin acciones</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>