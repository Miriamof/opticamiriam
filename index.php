<?php
session_start();
require_once 'config/database.php';
$db = (new Database())->getConexion();

// Productos destacados para la portada
$stmt = $db->query('
    SELECT p.*, c.nombre as cat_nombre
    FROM productos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.activo = 1 AND p.destacado = 1
    LIMIT 4
');
$destacados = $stmt->fetchAll();

// Categorías
$categorias = $db->query('SELECT * FROM categorias WHERE activo = 1')->fetchAll();

require_once 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-texto">
        <span class="hero-etiqueta">✦ Nueva colección 2025</span>
        <h1 class="hero-titulo">Ve el mundo<br>con <em>estilo</em></h1>
        <p class="hero-subtitulo">
            Descubre nuestra colección de gafas y usa nuestro
            recomendador para encontrar las monturas perfectas para ti.
        </p>
        <div class="hero-botones">
            <a href="catalogo.php" class="btn-primario">Ver catálogo</a>
            <a href="recomendador.html" class="btn-secundario">Probar recomendador</a>
        </div>
    </div>
    <div class="hero-imagen">
        <div class="hero-imagen-placeholder">
          <img src="<?= SITE_URL ?>/assets/img/portada.png" 
             alt="ÓpticaMiriam" 
             style="width:70%; height:auto; object-fit:cover;"> 
        </div>
        <div class="hero-badge">
            <div class="hero-badge-icono">✨</div>
            <div>
                <div class="hero-badge-texto">Recomendador IA</div>
                <div class="hero-badge-sub">Encuentra tu montura ideal</div>
            </div>
        </div>
    </div>
</section>

<!-- CATEGORÍAS -->
<section class="categorias" id="categorias">
    <div class="seccion-cabecera">
        <h2 class="seccion-titulo">Nuestras <span>categorías</span></h2>
        <a href="catalogo.php" class="ver-todos">Ver todo el catálogo</a>
    </div>
    <div class="categorias-grid">
        <?php
        $iconos = ['☀️', '👓', '🏃', '🧒'];
        foreach ($categorias as $i => $cat):
        ?>
            <a href="catalogo.php?categoria=<?= $cat['id'] ?>" class="categoria-card">
                <div class="cat-icono"><?= $iconos[$i] ?? '👓' ?></div>
                <div class="cat-nombre"><?= htmlspecialchars($cat['nombre']) ?></div>
                <div class="cat-desc"><?= htmlspecialchars($cat['descripcion']) ?></div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- PRODUCTOS DESTACADOS -->
<section class="destacados">
    <div class="seccion-cabecera">
        <h2 class="seccion-titulo" style="color:var(--negro)">
            Más <span style="color:var(--dorado); font-style:italic">vendidos</span>
        </h2>
        <a href="catalogo.php" class="ver-todos" style="color:var(--dorado)">Ver todos</a>
    </div>
    <div class="productos-grid">
        <?php foreach ($destacados as $p): ?>
            <a href="producto.php?id=<?= $p['id'] ?>" class="producto-card">
                <div class="producto-imagen">
                    <?php if ($p['imagen_principal']): ?>
                        <img src="uploads/productos/<?= htmlspecialchars($p['imagen_principal']) ?>"
                             alt="<?= htmlspecialchars($p['nombre']) ?>">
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
                    <div class="producto-pie">
                        <span class="producto-precio">
                            <?= number_format($p['precio_oferta'] ?? $p['precio'], 2, ',', '.') ?> €
                        </span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>