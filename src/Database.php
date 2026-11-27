<?php
declare(strict_types=1);

/**
 * Conexión a la base de datos con PDO.
 * Se crea una sola vez y se reutiliza durante la petición.
 */
final class Database
{
    private static ?PDO $pdo = null;

    public static function conectar(): PDO
    {
        if (self::$pdo === null) {
            $c = require __DIR__ . '/../config/config.php';
            $dsn = "mysql:host={$c['host']};dbname={$c['nombre']};charset=utf8mb4";
            self::$pdo = new PDO($dsn, $c['usuario'], $c['clave'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // los errores lanzan excepciones
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,                    // consultas preparadas reales
            ]);
        }
        return self::$pdo;
    }
}
