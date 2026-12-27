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

cabecera('Iniciar sesión');
?>
<div class="row justify-content-center">
  <div class="col-md-8 col-lg-5">
    <div class="text-center mb-4">
      <img src="<?= RUTA_FRONT ?>img/logo.png" alt="" width="79" height="72" class="mb-2">
      <h1 class="h2 mb-1">Iniciar sesión</h1>
    </div>
    <?php if (isset($_GET['ok'])): ?>
      <div class="alert alert-success">Cuenta creada. Ya puedes entrar.</div>
    <?php endif; ?>
    <?php if ($error !== null): ?>
      <div class="alert alert-warning"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post" action="login.php" class="card rounded-4 shadow-sm card-body p-4" aria-label="Iniciar sesión">
      <div class="mb-3">
        <label for="email" class="form-label">Correo electrónico</label>
        <input id="email" name="email" type="email" class="form-control" autocomplete="email" placeholder="nombre@correo.es" value="<?= e((string) ($_POST['email'] ?? '')) ?>" required>
      </div>
      <div class="mb-3">
        <label for="clave" class="form-label">Contraseña</label>
        <input id="clave" name="clave" type="password" class="form-control" autocomplete="current-password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-lg w-100"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Entrar</button>
    </form>
    <p class="text-center mt-3 mb-0">¿Todavía no tienes cuenta? <a href="registro.php" class="fw-semibold">Crear cuenta</a></p>
  </div>
</div>
<?php pie(); ?>
