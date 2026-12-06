# Plan de ejecución

Versión vigente a 29/11/2026, tras el cambio CH-004 (T12 fusionada en T11; T10 adelantada al 5–8 de diciembre). El diagrama de Gantt está en `docs/cronograma/`.

| ID | Tarea | Fase | Fechas | Horas | Predecesoras | Resultado esperado | Estado |
|---|---|---|---|---|---|---|---|
| T01 | Crear el repositorio y su estructura inicial | Fase 3 | 2026-11-02 a 2026-11-03 | 2 | — | Repositorio accesible con README.md y docs/ y primer commit publicado. | Hecha |
| T02 | Redactar el plan de ejecución | Fase 3 | 2026-11-03 a 2026-11-07 | 7 | T01 | Documento con los 11 apartados y tablas completas. | Hecha |
| T03 | Elaborar el diagrama de Gantt | Fase 3 | 2026-11-06 a 2026-11-07 | 2 | T02 | Gantt legible en el PDF y guardado en docs/cronograma/. | Hecha |
| T04 | Grabar el vídeo y entregar la Fase 3 | Fase 3 | 2026-11-07 a 2026-11-08 | 4 | T01,T02,T03 | PDF entregado en Aules con los enlaces a repositorio y vídeo funcionando. | Hecha |
| T05 | Diseñar el modelo de datos y el script SQL | Fase 4 (aplazadas a la pausa de exámenes) | 2026-11-25 a 2026-11-28 | 6 | T01 | Diagrama entidad-relación en docs/ y script que crea la base de datos sin errores. | Hecha |
| T06 | Preparar el entorno local, el esqueleto PHP y la cuenta de hosting | Fase 4 (aplazadas a la pausa de exámenes) | 2026-11-28 a 2026-11-29 | 4 | T01 | Página de prueba que lista una tabla en local y en el hosting, y hoja con los límites del hosting. | Hecha |
| T07 | Crear la guía visual y el prototipo de pantallas | Fase 4 | 2026-11-10 a 2026-11-17 | 7 | — | Prototipo navegable con las pantallas principales y guía visual justificada. | Hecha |
| T08 | Elaborar los documentos de seguimiento y calidad | Fase 4 | 2026-11-16 a 2026-11-20 | 6 | T02 | Documentos y plantillas en docs/control-calidad/ listos para usar. | Hecha |
| T09 | Entregar la Fase 4 (documento y vídeo) | Fase 4 | 2026-11-19 a 2026-11-22 | 5 | T07,T08 | PDF y vídeo entregados con el enlace comprobado. | Hecha |
| T10 | Implementar el registro, el acceso y los roles | Fase 5 | 2026-12-05 a 2026-12-08 | 8 | T05,T06 | Tres usuarios de prueba acceden solo a su zona y los accesos cruzados se rechazan. | En curso |
| T11 | Maquetar las pantallas con HTML y Bootstrap, con estilos externos y recursos multimedia (fusiona T11 y T12) | Fase 5 | 2026-12-07 a 2026-12-15 | 8 | T07 | Pantallas navegables a 360 y 1366 px sin desplazamiento horizontal, hoja de estilos externa y lista de recursos con licencia. | Pendiente |
| T13 | Programar con JavaScript el calendario de franjas y la validación de formularios (versión básica) | Fase 5 | 2026-12-14 a 2026-12-19 | 6 | T11 | El calendario muestra franjas de prueba y los formularios rechazan datos vacíos o incoherentes. | Pendiente |
| T14 | Integrar la interfaz con las sesiones y los roles | Fase 6 | 2026-12-21 a 2026-12-22 | 3 | T10,T11 | Cada rol ve su menú y sus páginas con el estilo aplicado. | Pendiente |
| T15 | Elaborar el documento y el vídeo de la Fase 5 | Fase 5 | 2026-12-17 a 2026-12-20 | 6 | T11,T13 | PDF y vídeo entregados con el enlace comprobado. | Pendiente |
| T16 | Implementar la gestión de recursos (alta, consulta, modificación y baja) | Fase 6 | 2026-12-22 a 2026-12-25 | 5 | T10 | El coordinador da de alta, modifica y da de baja recursos y los datos quedan guardados. | Pendiente |
| T17 | Programar la consulta de disponibilidad (endpoint JSON) | Fase 6 | 2026-12-25 a 2026-12-27 | 3 | T13,T16 | El calendario muestra las franjas reales de un recurso para la fecha elegida. | Pendiente |
| T18 | Implementar las reservas: crear, modificar y cancelar | Fase 6 | 2026-12-27 a 2026-12-31 | 5 | T17 | Un vecino crea, modifica y cancela reservas; los datos inválidos se rechazan con mensaje. | Pendiente |
| T19 | Implementar el control de solapamientos (reservas y parcelas, CH-003) y el límite semanal de maquinaria | Fase 6 | 2026-12-31 a 2027-01-05 | 6 | T18 | Dos sesiones simultáneas no pueden reservar la misma franja ni adjudicar la misma parcela, y se rechaza la reserva que supera el límite. | Pendiente |
| T20 | Implementar la solicitud de parcela con cálculo de baremo | Fase 6 | 2027-01-05 a 2027-01-08 | 6 | T10,T16 | 5 solicitantes de prueba obtienen la misma puntuación que calculada a mano. | Pendiente |
| T21 | Implementar el panel del coordinador y la adjudicación (versión simplificada) | Fase 7 | 2027-01-11 a 2027-01-14 | 4 | T20 | El coordinador adjudica una parcela y queda registrada con su estado y en el histórico. | Pendiente |
| T22 | Elaborar el documento y el vídeo de la Fase 6 | Fase 6 | 2027-01-08 a 2027-01-10 | 3 | T19,T20 | PDF y vídeo entregados el 10 de enero con el enlace comprobado. | Pendiente |
| T23 | Desplegar la aplicación en InfinityFree | Fase 7 | 2027-01-14 a 2027-01-17 | 5 | T19,T21,T06 | Aplicación accesible por su dirección web con datos ficticios y sin credenciales en GitHub. | Pendiente |
| T24 | Ejecutar las pruebas de funcionamiento | Fase 7 | 2027-01-17 a 2027-01-22 | 7 | T23 | Hoja de pruebas con los casos previstos ejecutados, con resultado y fecha, y los fallos críticos corregidos o registrados. | Pendiente |
| T25 | Redactar la documentación técnica y de control de versiones | Fase 8 | 2027-01-25 a 2027-01-27 | 3 | T24 | README completo y carpeta docs/ actualizada. | Pendiente |
| T26 | Elaborar el proyecto de transformación digital | Fase 7 | 2027-01-18 a 2027-01-22 | 5 | T02 | Informe entregable del módulo de Digitalización. | Pendiente |
| T27 | Elaborar el informe de sostenibilidad | Fase 7 | 2027-01-20 a 2027-01-23 | 5 | T02 | Informe entregable del módulo de Sostenibilidad. | Pendiente |
| T28 | Elaborar el documento y el vídeo de la Fase 7 | Fase 7 | 2027-01-22 a 2027-01-24 | 4 | T23,T24,T26,T27 | PDF y vídeo entregados con el enlace comprobado. | Pendiente |
| T29 | Corregir incidencias y pulir la aplicación (colchón de 7 h) | Fase 8 | 2027-01-27 a 2027-02-01 | 7 | T24 | Incidencias críticas cerradas y flujos principales sin errores. | Pendiente |
| T30 | Cerrar los documentos de seguimiento y calidad | Fase 8 | 2027-01-28 a 2027-02-02 | 6 | T08,T29 | Documentos finales con datos reales del desarrollo. | Pendiente |
| T31 | Elaborar el documento y el vídeo de la Fase 8 | Fase 8 | 2027-02-02 a 2027-02-04 | 4 | T29,T30 | PDF y vídeo entregados con el enlace comprobado. | Pendiente |
| T32 | Preparar y ensayar la exposición del proyecto | Fase 8 | 2027-02-03 a 2027-02-07 | 10 | T29,T30 | Exposición ensayada con tiempo y demostración local de respaldo. | Pendiente |

**Hitos:** 8 nov (Fase 3), 22 nov (Fase 4), 20 dic (Fase 5), 10 ene (Fase 6), 24 ene (Fase 7), 7 feb (Fase 8 y exposición).

**Capacidad:** 15 h por semana, 4 h por semana en exámenes (30 nov–4 dic) y 10, 8 y 15 h en las tres semanas de Navidad.
