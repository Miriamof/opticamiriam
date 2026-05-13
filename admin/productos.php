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

// Eliminar producto
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $db->prepare("UPDATE productos SET activo = 0 WHERE id = ?");
    $stmt->execute([$id]);
    $mensaje = '✅ Producto eliminado correctamente.';
}

// Añadir producto
if (isset($_POST['guardar'])) {
    $nombre      = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio      = (float)$_POST['precio'];
    $oferta      = $_POST['precio_oferta'] != '' ? (float)$_POST['precio_oferta'] : null;
    $stock       = (int)$_POST['stock'];
    $categoria   = (int)$_POST['categoria_id'];
    $material    = $_POST['material'];
    $genero      = $_POST['genero'];

    if (empty($nombre) || $precio <= 0) {
        $mensaje = '❌ El nombre y el precio son obligatorios.';
    } else {
        $stmt = $db->prepare("
            INSERT INTO productos (nombre, descripcion, precio, precio_oferta, stock, categoria_id, material, genero)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$nombre, $descripcion, $precio, $oferta, $stock, $categoria, $material, $genero]);
        $mensaje = '✅ Producto añadido correctamente.';
    }
}

// Obtener productos
$stmt = $db->query("
    SELECT p.*, c.nombre as cat_nombre
    FROM productos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.activo = 1
    ORDER BY p.id DESC
");
$productos = $stmt->fetchAll();

// Obtener categorías para el formulario
$categorias = $db->query("SELECT * FROM categorias WHERE activo = 1")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Admin ÓpticaMiriam</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-logo">Óptica<span>Miriam</span></div>
    <div class="sidebar-menu">
        <a href="index.php">🏠 Inicio</a>
        <a href="productos.php" class="activo">👓 Productos</a>
        <a href="pedidos.php">📦 Pedidos</a>
        <hr class="sidebar-sep">
        <a href="../index.php">🌐 Ver tienda</a>
        <a href="../logout.php" class="danger">🚪 Cerrar sesión</a>
    </div>
</div>

<!-- CONTENIDO -->
<div class="contenido">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px">
        <h1 class="page-titulo" style="margin:0">Gestión de productos</h1>
        <button class="btn-primario" onclick="document.getElementById('formNuevo').style.display='block'">
            + Añadir producto
        </button>
    </div>

    <?php if ($mensaje): ?>
        <p class="mensaje-exito"><?= $mensaje ?></p>
    <?php endif; ?>

    <!-- Formulario añadir producto (oculto por defecto) -->
    <div id="formNuevo" style="display:none; background:white; padding:24px; border-radius:8px; margin-bottom:24px">
        <h2 style="margin-bottom:16px">Añadir nuevo producto</h2>
        <form method="POST">
            <div class="form-fila">
                <div class="form-grupo">
                    <label class="form-label">Nombre *</label>
                    <input class="form-input" type="text" name="nombre" required>
                </div>
                <div class="form-grupo">
                    <label class="form-label">Categoría</label>
                    <select class="form-input" name="categoria_id">
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-grupo">
                <label class="form-label">Descripción</label>
                <textarea class="form-input" name="descripcion" rows="3"></textarea>
            </div>

            <div class="form-fila">
                <div class="form-grupo">
                    <label class="form-label">Precio (€) *</label>
                    <input class="form-input" type="number" name="precio" step="0.01" min="0" required>
                </div>
                <div class="form-grupo">
                    <label class="form-label">Precio oferta (€)</label>
                    <input class="form-input" type="number" name="precio_oferta" step="0.01" min="0">
                </div>
            </div>

            <div class="form-fila">
                <div class="form-grupo">
                    <label class="form-label">Stock</label>
                    <input class="form-input" type="number" name="stock" min="0" value="0">
                </div>
                <div class="form-grupo">
                    <label class="form-label">Material</label>
                    <select class="form-input" name="material">
                        <option value="acetato">Acetato</option>
                        <option value="metal">Metal</option>
                        <option value="titanio">Titanio</option>
                        <option value="plastico">Plástico</option>
                    </select>
                </div>
            </div>

            <div class="form-fila">
                <div class="form-grupo">
                    <label class="form-label">Género</label>
                    <select class="form-input" name="genero">
                        <option value="unisex">Unisex</option>
                        <option value="hombre">Hombre</option>
                        <option value="mujer">Mujer</option>
                    </select>
                </div>
                <div class="form-grupo">
                    <label class="form-label">Destacado</label>
                    <select class="form-input" name="destacado">
                        <option value="0">No</option>
                        <option value="1">Sí</option>
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-top:16px">
                <button type="submit" name="guardar" class="btn-primario">Guardar producto</button>
                <button type="button" class="btn-secundario"
                        onclick="document.getElementById('formNuevo').style.display='none'">
                    Cancelar
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla de productos -->
    <div class="tabla-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $p): ?>
                <tr>
                    <td style="color:#999">#<?= $p['id'] ?></td>
                    <td><strong><?= htmlspecialchars($p['nombre']) ?></strong></td>
                    <td><?= htmlspecialchars($p['cat_nombre']) ?></td>
                    <td>
                        <?= number_format($p['precio'], 2, ',', '.') ?> €
                        <?php if ($p['precio_oferta']): ?>
                            <br><small style="color:#e74c3c"><?= number_format($p['precio_oferta'], 2, ',', '.') ?> €</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($p['stock'] == 0): ?>
                            <span style="color:#e74c3c">Agotado</span>
                        <?php elseif ($p['stock'] <= 5): ?>
                            <span style="color:#e67e22">⚠️ <?= $p['stock'] ?></span>
                        <?php else: ?>
                            <span style="color:#27ae60"><?= $p['stock'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="?eliminar=<?= $p['id'] ?>"
                           class="btn-eliminar"
                           onclick="return confirm('¿Seguro que quieres eliminar este producto?')">
                            🗑️ Eliminar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>