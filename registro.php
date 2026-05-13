<?php
session_start();
require_once 'config/database.php';

$error = '';
$exito = '';

if (isset($_POST['registrar'])) {

    $nombre    = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $email     = trim($_POST['email']);
    $password  = trim($_POST['password']);
    $password2 = trim($_POST['password2']);

    if (empty($nombre) || empty($email) || empty($password)) {
        $error = 'Por favor, rellena todos los campos obligatorios.';

    } elseif ($password !== $password2) {
        $error = 'Las contraseñas no coinciden.';

    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';

    } else {
        $db = (new Database())->getConexion();

        $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Ese email ya está registrado.';
        } else {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $db->prepare("
                INSERT INTO usuarios (nombre, apellidos, email, password)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$nombre, $apellidos, $email, $password_hash]);

            $exito = '✅ Cuenta creada correctamente. ¡Ya puedes iniciar sesión!';
        }
    }
}
?>

<?php require_once 'includes/header.php'; ?>
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/auth.css">

<main class="auth-pagina">

    <!-- Columna izquierda decorativa -->
    <div class="auth-lateral">
        <div class="auth-lateral-contenido">
            <div class="auth-lateral-logo">Óptica<span>Miriam</span></div>
            <h2 class="auth-lateral-titulo">Únete a nuestra<br><em>comunidad</em></h2>
            <p class="auth-lateral-desc">
                Crea tu cuenta y disfruta de envíos exclusivos,
                historial de pedidos y acceso al recomendador personalizado.
            </p>
            <ul class="auth-beneficios">
                <li><span class="beneficio-icono">✦</span><span>Recomendador facial IA</span></li>
                <li><span class="beneficio-icono">✦</span><span>Historial de pedidos</span></li>
                <li><span class="beneficio-icono">✦</span><span>Ofertas exclusivas</span></li>
            </ul>
        </div>
        <div class="auth-deco-circulo"></div>
    </div>

    <!-- Columna derecha formulario -->
    <div class="auth-formulario-wrap">
        <div class="auth-formulario">

            <div class="auth-cabecera">
                <h1 class="auth-titulo">Crear cuenta</h1>
                <p class="auth-subtitulo">
                    ¿Ya tienes cuenta?
                    <a href="login.php" class="auth-link">Inicia sesión aquí</a>
                </p>
            </div>

            <?php if ($error): ?>
                <div class="auth-mensaje error">
                    <span>⚠️ <?= $error ?></span>
                </div>
            <?php endif; ?>

            <?php if ($exito): ?>
                <div class="auth-mensaje exito">
                    <span><?= $exito ?></span>
                </div>
                <a href="login.php" class="auth-link">Ir al login →</a>
            <?php endif; ?>

            <form method="POST">

                <div class="form-fila-doble">
                    <div class="form-grupo">
                        <label class="form-label">Nombre *</label>
                        <input class="form-input" type="text" name="nombre" required placeholder="Ej: Miriam">
                    </div>
                    <div class="form-grupo">
                        <label class="form-label">Apellidos *</label>
                        <input class="form-input" type="text" name="apellidos" required placeholder="Ej: García">
                    </div>
                </div>

                <div class="form-grupo">
                    <label class="form-label">Email *</label>
                    <input class="form-input" type="email" name="email" required placeholder="tu@email.com">
                </div>

                <div class="form-grupo">
                    <label class="form-label">Contraseña * (mínimo 6 caracteres)</label>
                    <input class="form-input" type="password" name="password" required placeholder="Mínimo 6 caracteres">
                </div>

                <div class="form-grupo">
                    <label class="form-label">Repite la contraseña *</label>
                    <input class="form-input" type="password" name="password2" required placeholder="Repite tu contraseña">
                </div>

                <button type="submit" name="registrar" class="btn-auth">Crear cuenta</button>

            </form>

        </div>
    </div>

</main>

<?php require_once 'includes/footer.php'; ?>