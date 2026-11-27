<?php
declare(strict_types=1);
// Página de diagnóstico para rellenar la hoja de límites del hosting.
// Solo funciona con el token de config.php. BÓRRALA o desactívala cuando termines.
require __DIR__ . '/../src/Database.php';
$config = require __DIR__ . '/../config/config.php';

if (!isset($_GET['t']) || !hash_equals((string) $config['token_diagnostico'], (string) $_GET['t'])) {
    http_response_code(404);
    exit('No encontrado');
}

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
      || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

$filas = [
    'Versión de PHP'                       => PHP_VERSION,
    'Servidor web'                         => $_SERVER['SERVER_SOFTWARE'] ?? 'desconocido',
    'Extensión pdo_mysql'                  => extension_loaded('pdo_mysql') ? 'sí' : 'no',
    'Esta petición llega por HTTPS'        => $https ? 'sí' : 'no',
    'Límite de memoria'                    => (string) ini_get('memory_limit'),
    'Tiempo máximo de ejecución (s)'       => (string) ini_get('max_execution_time'),
    'Tamaño máximo de subida'              => (string) ini_get('upload_max_filesize'),
];

try {
    $pdo = Database::conectar();
    $filas['Servidor de base de datos']    = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
    $filas['Tablas en la base de datos']   = (string) $pdo->query('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()')->fetchColumn();
    $motor = $pdo->query("SELECT ENGINE FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'reserva_franja'")->fetchColumn();
    $filas['Motor de la tabla reserva_franja'] = $motor ? (string) $motor : 'tabla no encontrada';
    $col = $pdo->query("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'concesion' AND column_name = 'vigente_recurso'")->fetchColumn();
    $filas['Columna calculada de concesion'] = $col ? 'creada' : 'no existe';
} catch (Throwable $e) {
    error_log('[Huerta Común] ' . $e->getMessage());
    $filas['Base de datos'] = 'no se pudo conectar (revisa config.php)';
}

function e(string $t): string { return htmlspecialchars($t, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><title>Diagnóstico del entorno</title>
<style>body{font-family:Arial,sans-serif;padding:24px}table{border-collapse:collapse}td,th{border:1px solid #999;padding:6px 10px;text-align:left}th{background:#D9E2F3}</style></head>
<body><h1>Diagnóstico del entorno</h1>
<table><tr><th>Aspecto</th><th>Valor</th></tr>
<?php foreach ($filas as $k => $v): ?><tr><td><?= e($k) ?></td><td><?= e($v) ?></td></tr><?php endforeach; ?>
</table></body></html>
