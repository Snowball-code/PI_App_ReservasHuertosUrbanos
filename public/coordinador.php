<?php
declare(strict_types=1);
require __DIR__ . '/../src/Auth.php';

$u = Auth::exigirRol(['coordinador']);   // solo entra este rol

cabecera('Panel del coordinador', $u);
?>
<h1>Panel del coordinador</h1>
<p>Hola, <?= e($u['nombre']) ?>. Aquí irán las solicitudes, los recursos, las reservas y la configuración de tu huerto.</p>
<?php if (!empty($u['anterior'])): ?>
  <p class="text-muted">Tu acceso anterior fue el <?= e($u['anterior']) ?>.</p>
<?php endif; ?>
<?php pie(); ?>
