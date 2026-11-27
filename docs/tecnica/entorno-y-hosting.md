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
| Versión de PHP | `entorno.php` | | |
| Base de datos (MySQL o MariaDB y versión) | `entorno.php` | | |
| Columna calculada de `concesion` | Importar `schema_hosting.sql` | | Si no existe: solo bloqueo y comprobación en la transacción |
| Motor InnoDB en las tablas | `entorno.php` | | |
| HTTPS en el subdominio gratuito | Abrir la dirección con `https://` | | Si no hay: demostración solo con datos ficticios |
| Acceso SSH | Panel | | |
| Tareas programadas (cron) | Panel | | Si no hay: no depender de tareas automáticas |
| Envío de correo con `mail()` | Prueba manual con una dirección propia | | Si no funciona: el correo sigue en ampliación |
| Archivos `.htaccess` | Comprobar que `config/` da error 403 | | |
| Tamaño máximo de subida y de base de datos | `entorno.php` y panel | | |
| Límite de accesos diarios | Información del panel | | |
