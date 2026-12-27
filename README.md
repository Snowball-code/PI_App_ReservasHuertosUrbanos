# Sistema de Gestión de Huertos Urbanos Municipales

Proyecto Intermodular de 2º DAW (IES Severo Ochoa, curso 2026/2027). Autora: Soraya Garcés Fernández.

## Descripción

Aplicación web para gestionar huertos urbanos municipales. Está pensada como un sistema configurable por huerto y usa el Huerto Urbano Travalón (Elche) como caso de estudio.

## Problema que pretende resolver

Hoy la solicitud de parcelas, el cálculo del baremo y la reserva de recursos comunes (maquinaria, riego y zonas comunes) se gestionan con PDFs, correos y hojas de cálculo, lo que sobrecarga a las personas voluntarias de las asociaciones vecinales y resta transparencia a los vecinos.

## Funcionalidades previstas

- Acceso con tres roles: vecino, coordinador de la asociación gestora y técnico municipal.
- Gestión de recursos reservables: parcelas, maquinaria, puntos de riego y zonas comunes.
- Consulta de disponibilidad en un calendario de franjas.
- Reservas con validación de datos, sin solapamientos y con límite semanal de uso de maquinaria.
- Solicitud de parcela con cálculo automático del baremo.
- Panel del coordinador para aprobar, rechazar y adjudicar parcelas.
- Histórico básico de adjudicaciones, bajas y cambios.

## Tecnologías previstas

HTML, Bootstrap y JavaScript en el cliente; PHP con PDO en el servidor; MySQL/MariaDB (InnoDB); desarrollo local con XAMPP y despliegue de demostración en InfinityFree.

## Cómo ejecutarlo en local (XAMPP)

1. Instala XAMPP y arranca **Apache** y **MySQL** desde su panel.
2. Copia la carpeta del proyecto en `C:\xampp\htdocs\huerta-comun`.
3. Abre phpMyAdmin (`http://localhost/phpmyadmin`) y crea una base de datos llamada `huerta_comun` con cotejamiento `utf8mb4_general_ci`.
4. Selecciona esa base de datos, ve a **Importar** y elige el archivo `bd/reservas.sql`.
5. Copia `config/config.example.php` como `config/config.php`. En XAMPP los valores por defecto sirven (usuario `root`, contraseña vacía).
6. Abre `http://localhost/huerta-comun/public/login.php`.

## Usuarios de prueba

Datos ficticios, solo para demostración. Los tres tienen la misma contraseña: `Prueba-12345`.

| Rol | Correo |
|---|---|
| Vecino | vecino@prueba.test |
| Coordinador | coordinador@prueba.test |
| Técnico municipal | tecnico@prueba.test |

Cada rol entra en su propia página tras iniciar sesión. Si un rol intenta abrir la página de otro, el servidor responde con "Acceso denegado".

## Estructura

- `public/`: páginas PHP que se abren en el navegador.
- `src/`: lógica del servidor (`Auth.php`, `Database.php`) y plantillas comunes en `src/includes/` (cabecera, menú por rol y pie).
- `frontend/`: maqueta HTML, estilos, imágenes y calendario en JavaScript de la Fase 5.
- `bd/`: script SQL con la estructura, datos de ejemplo y usuarios de prueba.
- `docs/`: documentación del proyecto.

## Estado actual

Fase 6 (servidor, persistencia e integración) en curso: acceso con roles, sesiones y cookie funcionales.

## Documentación

- [Plan de ejecución](docs/plan-de-ejecucion.md)
- [Cronograma y diagrama de Gantt](docs/cronograma/README.md)
- [Procedimiento de trabajo](docs/procedimiento-de-trabajo.md)
- [Registro de riesgos](docs/riesgos.md)
- [Decisiones](docs/decisiones.md)
- [Seguimiento semanal](docs/seguimiento.md)
- [Arquitectura preliminar](docs/tecnica/arquitectura.md)
- [Control de solapamientos (bloqueo y restricciones)](docs/tecnica/control-solapamientos.md)
- [Autenticación y roles](docs/tecnica/autenticacion-y-roles.md)
- [Control de calidad y seguimiento (Fase 4)](docs/control-calidad/README.md)
- [Tablero de tareas: cómo se organiza](docs/tablero-tareas-iniciales.md)

## Datos y seguridad

El proyecto usa solo datos ficticios. La configuración real (contraseñas de la base de datos) no se sube al repositorio.
