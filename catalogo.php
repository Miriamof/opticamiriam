<?php
session_start();
require_once 'config/database.php';
$db = (new Database())->getConexion();

// Recogemos los filtros de la URL
$categoria = isset($_GET['categoria']) ? (int)$_GET['categoria'] : 0;
$precio    = isset($_GET['precio'])    ? (int)$_GET['precio']    : 500;
$busqueda  = isset($_GET['busqueda'])  ? trim($_GET['busqueda']) : '';

// Consulta con filtros
$sql    = 'SELECT p.*, c.nombre as cat_nombre FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.activo = 1';
$params = [];

if ($categoria > 0) {
    $sql     .= ' AND p.categoria_id = ?';
    $params[] = $categoria;
}

if ($busqueda != '') {
    $sql     .= ' AND p.nombre LIKE ?';
    $params[] = '%' . $busqueda . '%';
}

$sql     .= ' AND p.precio <= ?';
$params[] = $precio;

$stmt = $db->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

// Categorías para el filtro
$categorias = $db->query('SELECT * FROM categorias WHERE activo = 1')->fetchAll();

require_once 'includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/catalogo.css">

<header class="catalogo-header">
    <span class="hero-etiqueta">✦ Toda la colección</span>
    <h1 class="catalogo-titulo">Nuestro <em>catálogo</em></h1>
</header>

<div class="catalogo-layout">

    <!-- Filtros -->
    <aside class="filtros-sidebar">
        <h2 class="filtros-titulo">Filtros</h2>

        <form method="GET">

            <div class="filtro-grupo">
                <label class="filtro-label">🔍 Buscar</label>
                <input type="text" name="busqueda" class="buscador-input"
                       placeholder="Nombre del producto..."
                       value="<?= htmlspecialchars($busqueda) ?>">
            </div>

            <div class="filtro-grupo">
                <label class="filtro-label">Categoría</label>
                <label>
                    <input type="radio" name="categoria" value="0"
                           <?= $categoria == 0 ? 'checked' : '' ?>> Todas
                </label><br>
                <?php foreach ($categorias as $cat): ?>
                    <label>
                        <input type="radio" name="categoria" value="<?= $cat['id'] ?>"
                               <?= $categoria == $cat['id'] ? 'checked' : '' ?>>
                        <?= htmlspecialchars($cat['nombre']) ?>
                    </label><br>
                <?php endforeach; ?>
            </div>

            <div class="filtro-grupo">
                <label class="filtro-label">
                    Precio máximo: <strong id="valorPrecio"><?= $precio ?> €</strong>
                </label>
                <input type="range" name="precio" min="0" max="500" value="<?= $precio ?>"
                       oninput="document.getElementById('valorPrecio').textContent = this.value + ' €'">
            </div>

            <button type="submit" style="width:100%; padding:10px; background:#222; color:white; border:none; cursor:pointer; border-radius:8px">
                Aplicar filtros
            </button>

            <a href="catalogo.php" style="display:block; text-align:center; margin-top:10px; color:#888; font-size:13px">
                Limpiar filtros
            </a>

        </form>
    </aside>

    <!-- Productos -->
    <main class="catalogo-main">

        <p style="margin-bottom:20px; color:#666">
            Mostrando <strong><?= count($productos) ?></strong> productos
        </p>

        <?php if (empty($productos)): ?>
            <div class="sin-resultados">
                <div class="sin-resultados-icono">🔍</div>
                <h3>No encontramos productos</h3>
                <p>Prueba a cambiar los filtros</p>
                <a href="catalogo.php" class="btn-primario">Ver todos</a>
            </div>

        <?php else: ?>
            <div class="productos-grid">
                <?php foreach ($productos as $p): ?>
    <div class="producto-card">
        <a href="producto.php?id=<?= $p['id'] ?>">
            <div class="producto-imagen" style="height:200px; overflow:hidden;">
                <?php if ($p['imagen_principal']): ?>
                    <img src="uploads/productos/<?= htmlspecialchars($p['imagen_principal']) ?>"
                         alt="<?= htmlspecialchars($p['nombre']) ?>"
                         style="width:100%; height:200px; object-fit:cover; object-position:center;">
                <?php else: ?>
                    👓
                <?php endif; ?>
                <?php if ($p['precio_oferta']): ?>
                    <span class="producto-badge-oferta">OFERTA</span>
                <?php endif; ?>
            </div>
            <div class="producto-info">
                <div class="producto-cat"><?= htmlspecialchars($p['cat_nombre']) ?></div>
                <div class="producto-nombre"><?= htmlspecialchars($p['nombre']) ?></div>
                <div class="producto-precio">
                    <?= number_format($p['precio_oferta'] ?? $p['precio'], 2, ',', '.') ?> €
                    <?php if ($p['precio_oferta']): ?>
                        <span class="producto-precio-antes">
                            <?= number_format($p['precio'], 2, ',', '.') ?> €
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </a>
    </div>
<?php endforeach; ?>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php require_once 'includes/footer.php'; ?>