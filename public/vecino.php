<?php
declare(strict_types=1);
require __DIR__ . '/../src/Auth.php';

$u = Auth::exigirRol(['vecino']);   // solo entra este rol

cabecera('Inicio del vecino', $u);
?>
<h1>Inicio del vecino</h1>
<p>Hola, <?= e($u['nombre']) ?>. Aquí irán la disponibilidad, tus reservas y tus solicitudes de parcela.</p>
<?php if (!empty($u['anterior'])): ?>
  <p class="text-muted">Tu acceso anterior fue el <?= e($u['anterior']) ?>.</p>
<?php endif; ?>
<?php pie(); ?>
