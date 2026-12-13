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
<h1>Crear cuenta</h1>
<?php foreach ($errores as $error): ?>
  <div class="error"><?= e($error) ?></div>
<?php endforeach; ?>
<form method="post" action="registro.php">
  <label for="nombre">Nombre</label>
  <input id="nombre" name="nombre" value="<?= $valor('nombre') ?>" required>
  <label for="apellidos">Apellidos</label>
  <input id="apellidos" name="apellidos" value="<?= $valor('apellidos') ?>" required>
  <label for="email">Correo electrónico</label>
  <input id="email" name="email" type="email" value="<?= $valor('email') ?>" required>
  <label for="clave">Contraseña (mínimo 8 caracteres)</label>
  <input id="clave" name="clave" type="password" required>
  <label for="clave2">Repite la contraseña</label>
  <input id="clave2" name="clave2" type="password" required>
  <button type="submit">Crear cuenta</button>
</form>
<p>¿Ya tienes cuenta? <a href="login.php">Entrar</a></p>
<?php pie(); ?>
