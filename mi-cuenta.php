<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$db = (new Database())->getConexion();

$stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

require_once 'includes/header.php';
?>

<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/cuenta.css">

<div class="cuenta-layout">

    <aside class="cuenta-sidebar">
        <div class="cuenta-perfil">
            <div class="cuenta-avatar"><?= strtoupper($usuario['nombre'][0]) ?></div>
            <div class="cuenta-nombre"><?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellidos']) ?></div>
            <div class="cuenta-email"><?= htmlspecialchars($usuario['email']) ?></div>
        </div>
        <nav class="cuenta-menu">
            <a href="mi-cuenta.php" class="menu-item activo">
                <span class="menu-icono">👤</span> Mi perfil
            </a>
            <a href="mis-pedidos.php" class="menu-item">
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
                <h1 class="seccion-titulo-cuenta">Mi perfil</h1>
                <p class="seccion-subtitulo">Tu información personal</p>
            </div>
        </div>

        <div style="max-width:500px">

            <div class="form-grupo">
                <label class="form-label">Nombre</label>
                <input class="form-input" type="text"
                       value="<?= htmlspecialchars($usuario['nombre']) ?>" disabled>
            </div>

            <div class="form-grupo">
                <label class="form-label">Apellidos</label>
                <input class="form-input" type="text"
                       value="<?= htmlspecialchars($usuario['apellidos']) ?>" disabled>
            </div>

            <div class="form-grupo">
                <label class="form-label">Email</label>
                <input class="form-input" type="email"
                       value="<?= htmlspecialchars($usuario['email']) ?>" disabled>
            </div>

            <div class="form-grupo">
                <label class="form-label">Miembro desde</label>
                <input class="form-input" type="text"
                       value="<?= date('d/m/Y', strtotime($usuario['fecha_registro'])) ?>" disabled>
            </div>

        </div>

    </main>
</div>

<?php require_once 'includes/footer.php'; ?>