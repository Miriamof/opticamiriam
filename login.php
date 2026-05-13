<?php
session_start();
require_once 'config/database.php';

$error = '';

if (isset($_POST['entrar'])) {

    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = 'Rellena todos los campos.';
    } else {
        $db = (new Database())->getConexion();

        $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = ? AND activo = 1");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {

            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre']     = $usuario['nombre'];
            $_SESSION['rol']        = $usuario['rol'];

        if ($usuario['rol'] === 'admin') {
            header('Location: ' . SITE_URL . '/admin/index.php');
        } else {
            header('Location: ' . SITE_URL . '/index.php');
        }
        exit;

        } else {
            $error = 'Email o contraseña incorrectos.';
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
            <h2 class="auth-lateral-titulo">Bienvenida<br>de <em>vuelta</em></h2>
            <p class="auth-lateral-desc">
                Accede a tu cuenta para ver tus pedidos y usar el recomendador personalizado.
            </p>
        </div>
        <div class="auth-deco-circulo"></div>
    </div>

    <!-- Columna derecha formulario -->
    <div class="auth-formulario-wrap">
        <div class="auth-formulario">

            <div class="auth-cabecera">
                <h1 class="auth-titulo">Iniciar sesión</h1>
                <p class="auth-subtitulo">
                    ¿No tienes cuenta?
                    <a href="registro.php" class="auth-link">Regístrate gratis</a>
                </p>
            </div>

            <?php if ($error): ?>
                <div class="auth-mensaje error">
                    <span>⚠️ <?= $error ?></span>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-grupo">
                    <label class="form-label">Email</label>
                    <input class="form-input" type="email" name="email" required placeholder="tu@email.com">
                </div>

                <div class="form-grupo">
                    <label class="form-label">Contraseña</label>
                    <input class="form-input" type="password" name="password" required placeholder="Tu contraseña">
                </div>

                <button type="submit" name="entrar" class="btn-auth">Entrar</button>

            </form>

        </div>
    </div>

</main>

<?php require_once 'includes/footer.php'; ?>