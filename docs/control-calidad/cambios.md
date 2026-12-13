# Gestión de cambios

## Procedimiento
1. Registrar la propuesta con la plantilla (identificador, descripción y motivo).
2. Valorar motivo y efectos: tareas, recursos, tiempo (horas y colchón de T29), alcance, costes y riesgos.
3. Decidir según los criterios.
4. Si se aprueba, actualizar los documentos afectados y anotar fecha y responsable.

## Criterios de decisión
| Decisión | Criterio | Después |
|---|---|---|
| Aprobar | Necesario para un requisito esencial, o cuesta 3 horas o menos y no retrasa ninguna entrega | Actualizar el plan y registrar |
| Aplazar | Útil pero cuesta entre 3 y 8 horas o afecta a tareas posteriores sin ser esencial | Pasa a ampliación o a una fase posterior |
| Descartar | No esencial y cuesta más de 8 horas o pone en riesgo una entrega | Anotar el motivo |

## Plantilla
- **Identificador:** CH-001, CH-002…
- **Descripción:**
- **Motivo:**
- **Efectos en tareas y recursos:**
- **Efectos en la planificación:** horas, fechas, hitos, colchón T29, alcance, costes y riesgos.
- **Decisión:** aprobado, aplazado o descartado.
- **Fecha:**
- **Responsable:**
- **Documentos que se actualizan:**

## Registro
| ID | Descripción | Motivo | Efectos en tareas y recursos | Efectos en la planificación | Decisión | Fecha | Responsable | Documentos actualizados |
|---|---|---|---|---|---|---|---|---|
| CH-001 | Pasar el sorteo, las listas provisional y definitiva, la lista de espera automática y el límite de riego simultáneo a ampliación | Poco tiempo disponible; asegurar el núcleo de reservas | Se eliminan esas tareas del núcleo; sin recursos nuevos | Baja la carga; plazos sin cambio | Aprobado | Octubre de 2026 (Fase 2) | Soraya Garcés | Alcance y requisitos (Fase 2); tareas (Fase 3) |
| CH-002 | Cambiar el stack de React, Node y PostgreSQL a PHP, MySQL e InfinityFree | Alinear con DWES y alojar gratis | Cambian herramientas y alojamiento de las tareas técnicas; coste 0 € | Sin cambio de fechas | Aprobado | Octubre de 2026 (Fase 2) | Soraya Garcés | Viabilidad, arquitectura y costes (Fase 2); recursos (Fase 3) |
| CH-003 | Aplicar también a las parcelas la regla de no solapamiento (adjudicaciones y renovaciones) y concretar el bloqueo que garantiza que solo se guarda una reserva si dos personas piden la misma franja a la vez | Observación del profesorado en la corrección de la Fase 2 | Se amplían T19 (parcelas) y T21 (adjudicación) | Suma unas 2 horas; las cubre el colchón de T29 (de 10 a 8 horas) | Aprobado | Noviembre de 2026 (Fase 4) | Soraya Garcés | Requisitos (RF08b), matriz, casos CP06 y CP19–CP21 y `docs/tecnica/control-solapamientos.md`; la Fase 2 ya entregada no se modifica |
| CH-004 | T10 adelantada al 5–8 de diciembre, T11 y T12 se fusionan, T13 se simplifica y T14 pasa a la Fase 6 | 0 % T05 y T06 hechas; T10 en curso en la revisión del 06/12 | Cambian las fechas de seis tareas; sin recursos nuevos | Ahorro de 8 h por simplificación; T29 baja de 10 h a 7 h | Aprobado | 06/12/2026 | Soraya Garcés | tareas.csv, Gantt, plan-de-ejecucion.md, seguimiento.md |
| CH-005 | La Fase 5 se divide en F5A (prototipo estático con Bootstrap) y F5B (calendario en JavaScript), con entrega común el 27/12; T13 pasa a hacerse del 14 al 23/12, T15 pasa al 24–27/12 y T14 se aplaza | El enunciado de la Fase 5 pide dos actividades y el calendario necesita más horas de las previstas | T11 se cierra con F5A; T13 es el calendario de F5B; sin recursos nuevos | Fase 6 se mueve una semana; se replanificará con las horas reales; T29 sin cambios | Aprobado | 13/12/2026 | Soraya Garcés | tareas.csv, Gantt, plan-de-ejecucion.md, seguimiento.md |