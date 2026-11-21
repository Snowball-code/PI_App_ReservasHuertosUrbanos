# Tablero de tareas: cómo se organiza

Tablero de GitHub Projects tipo Kanban asociado a este repositorio. Cada tarjeta es un issue con el identificador de la tarea del [plan de ejecución](plan-de-ejecucion.md).

## Columnas (campo Status)
Pendiente · En curso · En revisión · Hecha

## Campos adicionales
- Horas previstas (número)
- Horas reales (número)
- Fase (etiqueta del issue)

## Etiquetas del repositorio
`tarea`, `incidencia`, `cambio`, `fase-3`, `fase-4`, `fase-5`, `fase-6`, `fase-7`, `fase-8`, `gravedad:crítica`, `gravedad:alta`, `gravedad:media`, `gravedad:baja`, `estado:abierta`, `estado:en-análisis`, `estado:en-corrección`, `estado:en-verificación`

## Tareas iniciales
Título del issue: `Txx nombre`. Etiquetas: `tarea` y la de su fase.

| ID | Tarea | Fase | Fechas | Horas | Predecesoras | Resultado esperado | Columna al hacer la captura |
|---|---|---|---|---|---|---|---|
| T01 | Crear el repositorio y su estructura inicial | fase-3 | 2–3 nov | 2 h | — | Repositorio accesible con README.md y docs/ y primer commit publicado. | Hecha |
| T02 | Redactar el plan de ejecución | fase-3 | 3–7 nov | 7 h | T01 | Documento con los 11 apartados y tablas completas. | Hecha |
| T03 | Elaborar el diagrama de Gantt | fase-3 | 6–7 nov | 2 h | T02 | Gantt legible en el PDF y guardado en docs/cronograma/. | Hecha |
| T04 | Grabar el vídeo y entregar la Fase 3 | fase-3 | 7–8 nov | 4 h | T01, T02, T03 | PDF entregado en Aules con los enlaces funcionando. | Hecha |
| T05 | Diseñar el modelo de datos y el script SQL | fase-4 | 9–13 nov | 6 h | T01 | Diagrama entidad-relación en docs/ y script que crea la base de datos sin errores. | Pendiente |
| T06 | Preparar el entorno local, el esqueleto PHP y la cuenta de hosting | fase-4 | 12–16 nov | 6 h | T01 | Página de prueba que lista una tabla en local y en el hosting, y hoja con los límites del hosting. | Pendiente |
| T07 | Crear la guía visual y el prototipo de pantallas | fase-4 | 10–17 nov | 7 h | — | Prototipo navegable con 5 pantallas y guía visual justificada. | En curso |
| T08 | Elaborar los documentos de seguimiento y calidad | fase-4 | 16–20 nov | 6 h | T02 | Documentos y plantillas en docs/control-calidad/ listos para usar. | En revisión |
| T09 | Entregar la Fase 4 (documento y vídeo) | fase-4 | 19–22 nov | 5 h | T07, T08 | PDF y vídeo entregados con el enlace comprobado. | Pendiente |
| T10 | Implementar el registro, el acceso y los roles | fase-5 | 23 nov–6 dic | 8 h | T05, T06 | Tres usuarios de prueba acceden solo a su zona y los accesos cruzados se rechazan. | Pendiente |
| T11 | Maquetar las pantallas con HTML y Bootstrap | fase-5 | 7–11 dic | 6 h | T07 | Pantallas navegables a 360 y 1366 px sin desplazamiento horizontal. | Pendiente |
| T12 | Aplicar estilos externos y preparar recursos multimedia | fase-5 | 10–13 dic | 4 h | T11 | Hoja de estilos externa aplicada y lista de recursos con formato y licencia. | Pendiente |


