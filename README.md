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

## Estado actual

Fase 4 (seguimiento y control, e identidad visual). Todavía no hay código de la aplicación: el repositorio contiene la documentación de planificación y de seguimiento.

## Documentación

- [Plan de ejecución](docs/plan-de-ejecucion.md)
- [Cronograma y diagrama de Gantt](docs/cronograma/README.md)
- [Procedimiento de trabajo](docs/procedimiento-de-trabajo.md)
- [Registro de riesgos](docs/riesgos.md)
- [Decisiones](docs/decisiones.md)
- [Seguimiento semanal](docs/seguimiento.md)
- [Arquitectura preliminar](docs/tecnica/arquitectura.md)
- [Control de solapamientos (bloqueo y restricciones)](docs/tecnica/control-solapamientos.md)
- [Control de calidad y seguimiento (Fase 4)](docs/control-calidad/README.md)
- [Tablero de tareas: cómo se organiza](docs/tablero-tareas-iniciales.md)

## Datos y seguridad

El proyecto usa solo datos ficticios. La configuración real (contraseñas de la base de datos) no se sube al repositorio.
