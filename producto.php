<?php
session_start();
require_once 'config/database.php';
$db = (new Database())->getConexion();

// Recogemos el id de la URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Si no hay id mandamos al catálogo
if ($id <= 0) {
    header('Location: catalogo.php');
    exit;
}

// Buscamos el producto
$stmt = $db->prepare('
    SELECT p.*, c.nombre as cat_nombre
    FROM productos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.id = ? AND p.activo = 1
');
$stmt->execute([$id]);
$producto = $stmt->fetch();

// Si no existe mandamos al catálogo
if (!$producto) {
    header('Location: catalogo.php');
    exit;
}

// Reseñas del producto
$stmt = $db->prepare('
    SELECT r.*, u.nombre as usuario_nombre
    FROM resenas r
    JOIN usuarios u ON r.usuario_id = u.id
    WHERE r.producto_id = ? AND r.aprobada = 1
    ORDER BY r.fecha DESC
');
$stmt->execute([$id]);
$resenas = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/producto.css">

<!-- Migas de pan -->
<div class="breadcrumb">
    <a href="index.php">Inicio</a>
    <span class="breadcrumb-sep">›</span>
    <a href="catalogo.php">Catálogo</a>
    <span class="breadcrumb-sep">›</span>
    <span><?= htmlspecialchars($producto['nombre']) ?></span>
</div>

<section class="producto-seccion">

    <!-- Imagen -->
    <div class="galeria">
        <div class="galeria-principal">
            <?php if ($producto['imagen_principal']): ?>
                <img src="uploads/productos/<?= htmlspecialchars($producto['imagen_principal']) ?>"
                     alt="<?= htmlspecialchars($producto['nombre']) ?>">
            <?php else: ?>
                👓
            <?php endif; ?>
        </div>
    </div>

    <!-- Información -->
    <div class="producto-info">

        <div class="producto-cat"><?= htmlspecialchars($producto['cat_nombre']) ?></div>
        <h1 class="producto-nombre"><?= htmlspecialchars($producto['nombre']) ?></h1>

        <!-- Precio -->
        <div class="producto-precio-wrap">
            <?php if ($producto['precio_oferta']): ?>
                <span class="precio-actual"><?= number_format($producto['precio_oferta'], 2, ',', '.') ?> €</span>
                <span class="precio-antes"><?= number_format($producto['precio'], 2, ',', '.') ?> €</span>
            <?php else: ?>
                <span class="precio-actual"><?= number_format($producto['precio'], 2, ',', '.') ?> €</span>
            <?php endif; ?>
        </div>

        <!-- Descripción -->
        <p class="producto-descripcion"><?= htmlspecialchars($producto['descripcion']) ?></p>

        <!-- Detalles -->
        <div class="producto-detalles">
            <div class="detalle-fila">
                <span class="detalle-label">Material</span>
                <span><?= htmlspecialchars($producto['material']) ?></span>
            </div>
            <div class="detalle-fila">
                <span class="detalle-label">Género</span>
                <span><?= htmlspecialchars($producto['genero']) ?></span>
            </div>
        </div>

        <!-- Stock -->
        <div class="producto-stock">
            <?php if ($producto['stock'] == 0): ?>
                <span class="stock agotado">❌ Agotado</span>
            <?php elseif ($producto['stock'] <= 5): ?>
                <span class="stock bajo">⚠️ Últimas <?= $producto['stock'] ?> unidades</span>
            <?php else: ?>
                <span class="stock disponible">✅ En stock</span>
            <?php endif; ?>
        </div>

        <!-- Botón añadir al carrito -->
        <?php if ($producto['stock'] > 0): ?>
            <form method="POST" action="carrito.php">
                <input type="hidden" name="producto_id" value="<?= $producto['id'] ?>">
                <input type="hidden" name="accion" value="añadir">
                <button type="submit" style="width:100%; padding:14px; background:#222; color:white; border:none; cursor:pointer; border-radius:8px; font-size:16px; margin-top:16px">
                    🛒 Añadir al carrito
                </button>
            </form>
        <?php endif; ?>

        <!-- Recomendador -->
        <div class="producto-recomendador" style="margin-top:16px">
            <span class="recomendador-texto">¿No sabes si te quedará bien?</span>
            <a href="recomendador.html" class="btn-recomendador-mini">✨ Usar recomendador</a>
        </div>

    </div>
</section>

<!-- Reseñas -->
<section class="resenas-seccion">
    <h2 class="resenas-titulo">Reseñas (<?= count($resenas) ?>)</h2>

    <?php if (empty($resenas)): ?>
        <p style="color:#888">Todavía no hay reseñas para este producto.</p>
    <?php else: ?>
        <div class="resenas-lista">
            <?php foreach ($resenas as $r): ?>
                <div class="resena-card">
                    <div class="resena-cabecera">
                        <div class="resena-avatar">
                            <?= strtoupper($r['usuario_nombre'][0]) ?>
                        </div>
                        <div>
                            <div class="resena-nombre"><?= htmlspecialchars($r['usuario_nombre']) ?></div>
                            <div class="resena-fecha"><?= date('d/m/Y', strtotime($r['fecha'])) ?></div>
                        </div>
                        <div class="resena-estrellas">
                            <?= str_repeat('★', $r['puntuacion']) ?><?= str_repeat('☆', 5 - $r['puntuacion']) ?>
                        </div>
                    </div>
                    <p class="resena-texto"><?= htmlspecialchars($r['comentario']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>