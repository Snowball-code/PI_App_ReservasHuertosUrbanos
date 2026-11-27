<?php
declare(strict_types=1);
require __DIR__ . '/../src/Database.php';

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');   // evita XSS al mostrar datos
}

$recursos = [];
$error = null;

try {
    $pdo = Database::conectar();
    $consulta = $pdo->prepare('SELECT id, tipo, nombre, descripcion FROM recurso WHERE activo = 1 ORDER BY tipo, nombre');
    $consulta->execute();
    $recursos = $consulta->fetchAll();
} catch (Throwable $e) {
    error_log('[Huerta Común] ' . $e->getMessage());          // el detalle va al registro, no a la pantalla
    $error = 'No se ha podido consultar la base de datos. Inténtalo más tarde.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Huerta Común · prueba de entorno</title>
  <style>
    body { font-family: Arial, sans-serif; background: #F6F3E9; color: #1F2A1F; margin: 0; padding: 24px; }
    table { border-collapse: collapse; background: #fff; }
    th, td { border: 1px solid #C9CFC0; padding: 8px 12px; text-align: left; }
    th { background: #2F6B3C; color: #fff; }
  </style>
</head>
<body>
  <h1>Huerta Común</h1>
  <p>Prueba del entorno: lista de recursos leída de la base de datos.</p>
  <?php if ($error !== null): ?>
    <p><strong><?= e($error) ?></strong></p>
  <?php else: ?>
    <table>
      <tr><th>Id</th><th>Tipo</th><th>Nombre</th><th>Descripción</th></tr>
      <?php foreach ($recursos as $r): ?>
        <tr>
          <td><?= (int) $r['id'] ?></td>
          <td><?= e($r['tipo']) ?></td>
          <td><?= e($r['nombre']) ?></td>
          <td><?= e((string) $r['descripcion']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</body>
</html>
