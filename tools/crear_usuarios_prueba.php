<?php
declare(strict_types=1);
// SOLO PARA PRUEBAS EN LOCAL. NO SUBIR AL HOSTING.
// Crea tres usuarios de prueba (vecino, coordinador y técnico) si no existen.
if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Solo se puede ejecutar en local.');
}
require __DIR__ . '/../src/Database.php';

$pdo = Database::conectar();
$clave = 'Prueba-12345';   // contraseña de prueba, solo con datos ficticios y en local
$usuarios = [
    ['Vecina',      'De Prueba', 'vecino@prueba.test',      'vecino',      null],
    ['Coordinador', 'De Prueba', 'coordinador@prueba.test', 'coordinador', 1],
    ['Técnica',     'De Prueba', 'tecnico@prueba.test',     'tecnico',     null],
];

header('Content-Type: text/plain; charset=utf-8');
foreach ($usuarios as [$nombre, $apellidos, $email, $rol, $huerto]) {
    $existe = $pdo->prepare('SELECT id FROM usuario WHERE email = :email');
    $existe->execute([':email' => $email]);
    if ($existe->fetch()) {
        echo "Ya existe: $email\n";
        continue;
    }
    $alta = $pdo->prepare('INSERT INTO usuario (huerto_id, nombre, apellidos, email, password_hash, rol)
                           VALUES (:huerto, :nombre, :apellidos, :email, :hash, :rol)');
    $alta->execute([
        ':huerto' => $huerto, ':nombre' => $nombre, ':apellidos' => $apellidos,
        ':email' => $email, ':hash' => password_hash($clave, PASSWORD_DEFAULT), ':rol' => $rol,
    ]);
    echo "Creado: $email ($rol)\n";
}
echo "\nContraseña de los tres usuarios de prueba: $clave\n";
