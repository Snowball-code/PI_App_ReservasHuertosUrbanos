<?php
declare(strict_types=1);
require __DIR__ . '/../src/Auth.php';

$u = Auth::exigirRol(['tecnico']);   // solo entra este rol

cabecera('Vista del técnico municipal', $u);
?>
<h1>Vista del técnico municipal</h1>
<p>Hola, <?= e($u['nombre']) ?>. Aquí irán los datos agregados y el histórico, solo en modo consulta.</p>
<?php if (!empty($u['anterior'])): ?>
  <p class="text-muted">Tu acceso anterior fue el <?= e($u['anterior']) ?>.</p>
<?php endif; ?>
<?php pie(); ?>
