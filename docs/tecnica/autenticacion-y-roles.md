# Autenticación y roles (tarea T10)

Resultado esperado: tres usuarios de prueba (vecino, coordinador y técnico) entran solo en su zona y los accesos cruzados se rechazan.

## Archivos
| Archivo | Para qué sirve |
|---|---|
| `src/Auth.php` | Registro, acceso, salida y comprobación de rol |
| `src/vista.php` | Cabecera y pie comunes y la función `e()` que escapa el texto |
| `public/registro.php` | Formulario de alta (siempre con rol vecino) |
| `public/login.php` | Formulario de acceso |
| `public/logout.php` | Cierra la sesión |
| `public/inicio.php` | Redirige a cada usuario a su página según su rol |
| `public/vecino.php`, `coordinador.php`, `tecnico.php` | Zonas de cada rol (de momento, solo un saludo) |
| `tools/crear_usuarios_prueba.php` | Crea los tres usuarios de prueba. Solo en local, no se sube al hosting |

## Cómo funciona
1. **Registro:** se validan los campos, se comprueba que el correo no existe y se guarda la contraseña con `password_hash`. Nunca se guarda la contraseña en claro.
2. **Acceso:** se busca al usuario por correo y se compara la contraseña con `password_verify`. Si algo falla, el mensaje es siempre el mismo («Correo o contraseña incorrectos»), para no revelar qué correos existen.
3. **Sesión:** al entrar se cambia el identificador de sesión (`session_regenerate_id`) y se guardan solo el id, el nombre y el rol. La cookie lleva `httponly`, `samesite` y `secure` cuando hay HTTPS.
4. **Permisos:** cada página privada empieza con `Auth::exigirRol([...])`. Sin sesión, redirige al acceso; con otro rol, responde 403. El permiso se comprueba en el servidor, no solo ocultando botones.
5. **Consultas:** todas usan sentencias preparadas con PDO, y lo que se muestra pasa por `e()`.

## Plan de 4 sesiones de 2 horas
1. **Registro:** copiar los archivos, probar `registro.php` y mirar en phpMyAdmin que `password_hash` no es la contraseña.
2. **Acceso y salida:** probar `login.php` y `logout.php`, con contraseña correcta e incorrecta.
3. **Roles:** ejecutar `tools/crear_usuarios_prueba.php` y probar las tres zonas.
4. **Pruebas y cierre:** casos CP01, CP02 y CP13, commit, tablero y seguimiento.

## Cómo probarlo
**Usuarios de prueba** (solo en local): abre `http://localhost/huerta-comun/tools/crear_usuarios_prueba.php`. Crea `vecino@prueba.test`, `coordinador@prueba.test` y `tecnico@prueba.test`, los tres con la contraseña que muestra la pantalla.

**CP01, acceso con credenciales válidas:** entra con cada usuario en `public/login.php`. Cada uno debe llegar a su página (vecino, coordinador o técnico).

**CP02, acceso cruzado:** con la sesión del vecino, escribe a mano `.../public/coordinador.php`. Debe salir «Acceso denegado» (403). Cierra la sesión y repite: debe llevarte al acceso.

**CP13, contraseñas y consultas seguras:**
- En phpMyAdmin, tabla `usuario`: `password_hash` debe empezar por `$2y$` o `$argon2` y no mostrar la contraseña.
- En el registro, prueba un nombre con comillas (`O'Brien`) y con `<b>negrita</b>`: no debe romper la página ni mostrarse con formato.

Anota cada resultado en `docs/control-calidad/pruebas.md` con la fecha.

## Pendiente para más adelante
- Protección contra CSRF en los formularios (mejora).
- Límite de intentos de acceso (mejora).
- Aplicar la maqueta de Bootstrap (T11) y la integración con los menús por rol (T14).
