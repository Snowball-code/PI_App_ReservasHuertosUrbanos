<?php
// Copia este archivo como config.php y rellena tus datos.
// config.php NO se sube a GitHub (está en .gitignore).
return [
    'host'    => 'localhost',          // en InfinityFree: el servidor MySQL que muestra el panel
    'nombre'  => 'huerta_comun',       // en InfinityFree: nombre con prefijo (por ejemplo if0_12345678_huerta)
    'usuario' => 'root',               // en local (XAMPP); en el hosting, el usuario que da el panel
    'clave'   => '',                   // en XAMPP suele estar vacía; en el hosting, la que da el panel
    'token_diagnostico' => 'cambia-este-texto-por-uno-largo',
];
