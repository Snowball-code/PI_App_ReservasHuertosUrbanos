<?php
declare(strict_types=1);
require __DIR__ . '/../src/Auth.php';

if (Auth::usuarioActual() !== null) {
    header('Location: inicio.php');
    exit;
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (Auth::entrar((string) ($_POST['email'] ?? ''), (string) ($_POST['clave'] ?? ''))) {
            header('Location: inicio.php');
            exit;
        }
        $error = 'Correo o contraseña incorrectos.';   // no se dice cuál de los dos falla
    } catch (Throwable $ex) {
        error_log('[Huerta Común] ' . $ex->getMessage());
        $error = 'No se ha podido acceder. Inténtalo más tarde.';
    }
}

cabecera('Entrar');
?>
<h1>Entrar</h1>
<?php if (isset($_GET['ok'])): ?>
  <div class="ok">Cuenta creada. Ya puedes entrar.</div>
<?php endif; ?>
<?php if ($error !== null): ?>
  <div class="error"><?= e($error) ?></div>
<?php endif; ?>
<form method="post" action="login.php">
  <label for="email">Correo electrónico</label>
  <input id="email" name="email" type="email" value="<?= e((string) ($_POST['email'] ?? '')) ?>" required>
  <label for="clave">Contraseña</label>
  <input id="clave" name="clave" type="password" required>
  <button type="submit">Entrar</button>
</form>
<p>¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
<?php pie(); ?>
