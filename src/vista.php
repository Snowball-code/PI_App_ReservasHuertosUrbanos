<?php
declare(strict_types=1);

/** Escapa un texto antes de mostrarlo en HTML (evita XSS). */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

/** Cabecera común de todas las páginas. En la Fase 5 se sustituirá por la maqueta con Bootstrap. */
function cabecera(string $titulo, ?array $usuario = null): void
{
    ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> · Huerta Común</title>
  <style>
    body { font-family: Arial, sans-serif; background: #F6F3E9; color: #1F2A1F; margin: 0; }
    header { background: #fff; border-bottom: 1px solid #DDD9CB; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
    header strong { color: #2F6B3C; }
    main { max-width: 480px; margin: 24px auto; padding: 0 16px; }
    label { display: block; font-weight: bold; margin: 12px 0 4px; }
    input { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #7A857A; border-radius: 8px; font-size: 16px; }
    input:focus { outline: 2px solid #1B5FB5; }
    button { margin-top: 16px; background: #2F6B3C; color: #fff; border: 0; border-radius: 8px; padding: 10px 18px; font-size: 16px; cursor: pointer; }
    button:hover { background: #234F2D; }
    .error { background: #FBE8C8; color: #8A5300; padding: 10px 12px; border-radius: 8px; margin: 12px 0; }
    .ok { background: #DCEFE0; color: #1E6B34; padding: 10px 12px; border-radius: 8px; margin: 12px 0; }
    a { color: #2F6B3C; }
  </style>
</head>
<body>
<header>
  <strong>Huerta Común</strong>
  <nav>
    <?php if ($usuario !== null): ?>
      <?= e($usuario['nombre']) ?> (<?= e($usuario['rol']) ?>) · <a href="logout.php">Salir</a>
    <?php else: ?>
      <a href="login.php">Entrar</a> · <a href="registro.php">Registrarse</a>
    <?php endif; ?>
  </nav>
</header>
<main>
<?php
}

function pie(): void
{
    echo "</main>\n</body>\n</html>\n";
}
