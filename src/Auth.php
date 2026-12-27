<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/vista.php';

/**
 * Registro, acceso y control de roles.
 * Los usuarios que se registran son siempre «vecino». Coordinador y técnico se crean aparte.
 */
final class Auth
{
    /** Arranca la sesión con una cookie más segura. */
    public static function arrancarSesion(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            session_set_cookie_params([
                'lifetime' => 0,          // la cookie desaparece al cerrar el navegador
                'path'     => '/',
                'secure'   => $https,     // solo por HTTPS cuando se usa HTTPS
                'httponly' => true,       // JavaScript no puede leer la cookie
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    /** @return string[] lista de errores; vacía si la cuenta se ha creado */
    public static function registrar(array $datos): array
    {
        $nombre    = trim((string) ($datos['nombre'] ?? ''));
        $apellidos = trim((string) ($datos['apellidos'] ?? ''));
        $email     = strtolower(trim((string) ($datos['email'] ?? '')));
        $clave     = (string) ($datos['clave'] ?? '');
        $clave2    = (string) ($datos['clave2'] ?? '');
        $telefono  = trim((string) ($datos['telefono'] ?? ''));
        $acepto    = isset($datos['acepto']);


        if ($telefono !== '' && !preg_match('/^[0-9 +]{9,20}$/', $telefono)) {
            $errores[] = 'El teléfono no es válido.';
        }
        if (!$acepto) {
            $errores[] = 'Debes aceptar las normas de uso.';
        }

        $errores = [];
        if ($nombre === '' || mb_strlen($nombre) > 100) {
            $errores[] = 'Escribe tu nombre (máximo 100 caracteres).';
        }
        if ($apellidos === '' || mb_strlen($apellidos) > 150) {
            $errores[] = 'Escribe tus apellidos (máximo 150 caracteres).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $errores[] = 'El correo electrónico no es válido.';
        }
        if (mb_strlen($clave) < 8) {
            $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
        }
        if ($clave !== $clave2) {
            $errores[] = 'Las dos contraseñas no coinciden.';
        }
        if ($errores) {
            return $errores;
        }

        $pdo = Database::conectar();
        $existe = $pdo->prepare('SELECT id FROM usuario WHERE email = :email');
        $existe->execute([':email' => $email]);
        if ($existe->fetch()) {
            return ['Ya existe una cuenta con ese correo.'];
        }

        try {
            $alta = $pdo->prepare(
                "INSERT INTO usuario (nombre, apellidos, email, password_hash, telefono, rol)
                 VALUES (:nombre, :apellidos, :email, :hash, :telefono, 'vecino')"
            );
            $alta->execute([
                ':nombre'    => $nombre,
                ':apellidos' => $apellidos,
                ':email'     => $email,
                ':hash'      => password_hash($clave, PASSWORD_DEFAULT),
                ':telefono'  => $telefono !== '' ? $telefono : null,
            ]);
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {   // correo duplicado detectado por la restricción UNIQUE
                return ['Ya existe una cuenta con ese correo.'];
            }
            throw $ex;
        }
        return [];
    }

    /** Comprueba correo y contraseña y abre la sesión. */
    public static function entrar(string $email, string $clave): bool
    {
        $pdo = Database::conectar();
        $consulta = $pdo->prepare('SELECT id, nombre, rol, password_hash, activo FROM usuario WHERE email = :email');
        $consulta->execute([':email' => strtolower(trim($email))]);
        $u = $consulta->fetch();

        if (!$u || (int) $u['activo'] !== 1 || !password_verify($clave, $u['password_hash'])) {
            return false;   // mismo resultado si falla el correo o la contraseña
        }

        self::arrancarSesion();
        session_regenerate_id(true);   // nuevo identificador de sesión al entrar

        // Cookie funcional: se lee el último acceso anterior y se guarda el de ahora
        $anterior = $_COOKIE['ultimo_acceso'] ?? null;
        setcookie('ultimo_acceso', date('d/m/Y H:i'), [
            'expires'  => time() + 60 * 60 * 24 * 30,   // caduca en 30 días
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        $_SESSION['usuario'] = [
            'id' => (int) $u['id'], 'nombre' => $u['nombre'], 'rol' => $u['rol'],
            'anterior' => $anterior,
        ];
        return true;
    }

    public static function usuarioActual(): ?array
    {
        self::arrancarSesion();
        return $_SESSION['usuario'] ?? null;
    }

    /** Si no hay sesión, envía al acceso. */
    public static function exigirLogin(): array
    {
        $u = self::usuarioActual();
        if ($u === null) {
            header('Location: login.php');
            exit;
        }
        return $u;
    }

    /** Si el rol no está permitido, responde 403 y se detiene. */
    public static function exigirRol(array $rolesPermitidos): array
    {
        $u = self::exigirLogin();
        if (!in_array($u['rol'], $rolesPermitidos, true)) {
            http_response_code(403);
            cabecera('Acceso denegado', $u);
            echo '<h1>Acceso denegado</h1><p>No tienes permiso para ver esta página.</p>';
            echo '<p><a href="inicio.php">Volver a mi inicio</a></p>';
            pie();
            exit;
        }
        return $u;
    }

    public static function paginaInicio(string $rol): string
    {
        return match ($rol) {
            'coordinador' => 'coordinador.php',
            'tecnico'     => 'tecnico.php',
            default       => 'vecino.php',
        };
    }

    public static function salir(): void
    {
        self::arrancarSesion();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], (bool) $p['secure'], (bool) $p['httponly']);
        }
        session_destroy();
    }
}
