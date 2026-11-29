# Entorno local y hosting (tarea T06)

## Entorno local
- XAMPP (Apache, PHP y MariaDB), VS Code y Git.
- Proyecto en `C:\xampp\htdocs\huerta-comun` (clonado del repositorio). Dirección: `http://localhost/huerta-comun/public/`.
- Conexión con PDO en `src/Database.php`; datos de conexión en `config/config.php` (no se sube a GitHub; se parte de `config/config.example.php`).
- Base de datos `huerta_comun` creada con `db/schema.sql` (T05).

## Hosting de demostración (InfinityFree)
- Se sube la carpeta del proyecto a `htdocs` por FTP o gestor de archivos y se entra por `/public/`.
- Se importa `db/schema_hosting.sql` en la base de datos creada desde el panel.
- Las carpetas `config/` y `src/` tienen un `.htaccess` que impide abrirlas desde el navegador.
- La página `public/entorno.php?t=TOKEN` muestra las versiones y los límites. Se borra al terminar.

## Hoja de límites del hosting (rellenar con lo que se compruebe)
| Aspecto | Cómo se comprueba | Resultado | Consecuencia para el diseño |
|---|---|---|---|
| Versión de PHP | `entorno.php` | 8.4.28 | Compatible con tipos estrictos, match, y sintaxis moderna de PHP 8.x sin ajustes |
| Base de datos (MySQL o MariaDB y versión) | `entorno.php` |11.4.14-MariaDB | Soporte completo para CTEs, funciones de ventana y restricciones modernas |
| Columna calculada de `concesion` | Importar `schema_hosting.sql` | Creada | Se mantiene la restricción de unicidad a nivel de base de datos además de la validación en PHP |
| Motor InnoDB en las tablas | `entorno.php` | InnoDB | Soporte garantizado para transacciones (beginTransaction/commit), claves foráneas y bloqueo FOR UPDATE |
| HTTPS en el subdominio gratuito | Abrir la dirección con `https://` | Sí (activo en huertourbano.infinityfreeapp.com) | Se pueden enviar formularios de inicio de sesión y datos de usuario de forma cifrada |
| Acceso SSH | Panel | No disponible (bloqueado en plan gratuito) | Las migraciones SQL y subidas de archivos se hacen manualmente por FTP y phpMyAdmin |
| Tareas programadas (cron) | Panel | No disponibles (o muy limitadas en plan gratuito) | No depender de cron; gestionar caducidades o estados comprobando fechas al vuelo en las peticiones PHP |
| Envío de correo con `mail()` | Prueba manual con una dirección propia |Deshabilitado (InfinityFree bloquea mail() nativo en cuentas gratuitas) | El envío de notificaciones por correo queda documentado como ampliación futura (vía API SMTP externa) |
| Archivos `.htaccess` | Comprobar que `config/` da error 403 | Activos (Apache soporta .htaccess) | Protección efectiva de config/ y src/ frente a accesos directos desde el navegador (verificar 403) |
| Tamaño máximo de subida y de base de datos | `entorno.php` y panel | 20 MB subida (upload_max_filesize) / 400 MB por BD | Suficiente para la aplicación; si se suben imágenes de incidencias, limitarlas en cliente y servidor a menos de 2-5 MB |
| Límite de accesos diarios | Información del panel | 50.000 hits diarios (límite estándar de InfinityFree) | Sobrado para demostración y evaluación; conviene evitar peticiones AJAX repetitivas en bucle |
