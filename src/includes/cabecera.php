<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> · Huerta Común</title>
  <link href="<?= RUTA_FRONT ?>css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= RUTA_FRONT ?>css/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= RUTA_FRONT ?>css/styles.css" rel="stylesheet">
  <link rel="icon" href="<?= RUTA_FRONT ?>img/favicon.png" type="image/png">
</head>
<body class="d-flex flex-column min-vh-100">
<a class="visually-hidden-focusable" href="#contenido">Saltar al contenido</a>
<?php include __DIR__ . '/menu.php'; ?>
<main id="contenido" class="flex-grow-1">
  <div class="container py-4">