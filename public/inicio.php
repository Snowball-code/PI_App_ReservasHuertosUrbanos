<?php
declare(strict_types=1);
require __DIR__ . '/../src/Auth.php';

// Lleva a cada usuario a su página según su rol.
$u = Auth::exigirLogin();
header('Location: ' . Auth::paginaInicio($u['rol']));
exit;
