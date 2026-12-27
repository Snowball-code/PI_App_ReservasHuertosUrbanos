<?php
declare(strict_types=1);
require __DIR__ . '/../src/Auth.php';

$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $errores = Auth::registrar($_POST);
        if (!$errores) {
            header('Location: login.php?ok=1');
            exit;
        }
    } catch (Throwable $ex) {
        error_log('[Huerta Común] ' . $ex->getMessage());
        $errores = ['No se ha podido crear la cuenta. Inténtalo más tarde.'];
    }
}
$valor = fn(string $campo): string => e((string) ($_POST[$campo] ?? ''));

cabecera('Crear cuenta');
?>
<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <div class="text-center mb-4">
      <img src="<?= RUTA_FRONT ?>img/logo.png" alt="" width="79" height="72" class="mb-2">
      <h1 class="h2 mb-1">Crear cuenta</h1>
      <p class="hc-subtitulo mb-0">Regístrate como persona usuaria de los Huertos Urbanos de Elche para solicitar parcela o reservar recursos.</p>
    </div>
    <?php foreach ($errores as $error): ?>
      <div class="alert alert-warning"><?= e($error) ?></div>
    <?php endforeach; ?>
    <form method="post" action="registro.php" class="card rounded-4 shadow-sm card-body p-4" aria-label="Crear cuenta">
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="nombre" class="form-label">Nombre</label>
          <input id="nombre" name="nombre" class="form-control" autocomplete="given-name" value="<?= $valor('nombre') ?>" required>
        </div>
        <div class="col-md-6">
          <label for="apellidos" class="form-label">Apellidos</label>
          <input id="apellidos" name="apellidos" class="form-control" autocomplete="family-name" value="<?= $valor('apellidos') ?>" required>
        </div>
      </div>
      <div class="mb-3">
        <label for="telefono" class="form-label">Teléfono <span class="text-muted">(opcional)</span></label>
        <input id="telefono" name="telefono" type="tel" class="form-control" autocomplete="tel" placeholder="600 123 456" value="<?= $valor('telefono') ?>">
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Correo electrónico</label>
        <input id="email" name="email" type="email" class="form-control" autocomplete="email" placeholder="correo@ejemplo.es" value="<?= $valor('email') ?>" required>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-md-6">
          <label for="clave" class="form-label">Contraseña</label>
          <input id="clave" name="clave" type="password" class="form-control" autocomplete="new-password" minlength="8" placeholder="Mínimo 8 caracteres" required>
        </div>
        <div class="col-md-6">
          <label for="clave2" class="form-label">Repetir contraseña</label>
          <input id="clave2" name="clave2" type="password" class="form-control" autocomplete="new-password" minlength="8" required>
        </div>
      </div>
      <div class="form-check mb-3">
        <input id="acepto" name="acepto" type="checkbox" class="form-check-input" required>
        <label for="acepto" class="form-check-label">Acepto las normas de uso de los huertos urbanos y el tratamiento de datos para la gestión de reservas.</label>
      </div>
      <button type="submit" class="btn btn-primary btn-lg w-100">Completar registro</button>
    </form>
    <p class="text-center mt-3 mb-0">¿Ya tienes cuenta? <a href="login.php" class="fw-semibold">Inicia sesión</a></p>
  </div>
</div>
<?php pie(); ?>
