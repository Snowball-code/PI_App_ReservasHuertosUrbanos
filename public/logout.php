<?php
declare(strict_types=1);
require __DIR__ . '/../src/Auth.php';

Auth::salir();
header('Location: login.php');
exit;
