<?php
// Menú según el rol. Para añadir una página nueva, añade una línea en el rol que corresponda.
$enlaces = match ($usuario['rol'] ?? null) {
    'vecino'      => ['vecino.php' => 'Mi inicio'],
    'coordinador' => ['coordinador.php' => 'Panel del coordinador'],
    'tecnico'     => ['tecnico.php' => 'Panel técnico'],
    default       => [],
};
$actual = basename($_SERVER['SCRIPT_NAME']);
?>
<header class="bg-white border-bottom">
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-3" href="inicio.php">
        <img src="<?= RUTA_FRONT ?>img/logo.png" alt="" width="62" height="56">
        <span class="d-block fs-4 lh-1">Huerta Común</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir el menú">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav nav-pills ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-1">
          <?php foreach ($enlaces as $url => $texto): ?>
            <li class="nav-item"><a class="nav-link rounded-pill px-3<?= $actual === $url ? ' active' : '' ?>" href="<?= e($url) ?>"><?= e($texto) ?></a></li>
          <?php endforeach; ?>
          <?php if ($usuario !== null): ?>
            <li class="nav-item ms-lg-3"><span class="navbar-text small"><?= e($usuario['nombre']) ?> <span class="badge rounded-pill text-bg-primary"><?= e($usuario['rol']) ?></span></span></li>
            <li class="nav-item"><a class="btn btn-outline-primary rounded-pill px-3" href="logout.php">Salir</a></li>
          <?php else: ?>
            <li class="nav-item ms-lg-3"><a class="btn btn-outline-primary rounded-pill px-3" href="login.php">Iniciar sesión</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>