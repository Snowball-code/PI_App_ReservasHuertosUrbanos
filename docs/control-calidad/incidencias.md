# Incidencias

## Cómo se registra una incidencia
Pestaña Issues > New issue > plantilla «Incidencia». El título empieza por la tarea afectada, por ejemplo `[T19] Se permite reservar la misma franja desde dos sesiones`. Etiquetas: `incidencia`, una de gravedad y una de estado.

## Plantilla
- **Título:** [Txx] resumen del problema.
- **Descripción:** qué ocurre, dónde y desde cuándo.
- **Pasos para reproducirlo:** lista numerada, con rol y datos de prueba.
- **Resultado esperado:** según el requisito o el caso de prueba (CPxx).
- **Resultado obtenido:** lo que pasa realmente, con captura o mensaje.
- **Entorno:** local (XAMPP) u hosting, navegador y tamaño de pantalla.
- **Gravedad y estado.**
- **Solución y verificación:** causa, commit que la corrige, caso repetido y fecha.

## Gravedad
| Gravedad | Cuándo se asigna | Plazo objetivo |
|---|---|---|
| Crítica | Impide usar la función principal, pierde datos o expone contraseñas o datos sensibles | Antes de seguir con otras tareas (máximo 24 horas) |
| Alta | Falla una funcionalidad esencial pero hay alternativa provisional | En la misma fase |
| Media | Defecto que no bloquea el uso | Antes de la entrega de la fase |
| Baja | Detalle estético o mejora menor | Se puede aplazar |

## Estados
| Estado | Significado | Cómo se registra |
|---|---|---|
| Abierta | Recién creada con la plantilla completa | Etiquetas `incidencia`, gravedad y `estado:abierta` |
| En análisis | Se reproduce y se busca la causa | Cambio de etiqueta y comentario |
| En corrección | Se arregla en una rama | Etiqueta y rama `fix/nº` |
| En verificación | Corregida; falta repetir el caso | Etiqueta y commit con «Corrige #nº» |
| Cerrada | Resolución verificada | Comentario «Verificada en CPxx el día…» y cierre |
| Descartada | No reproducible, duplicada o no es un error | Comentario con el motivo y cierre |

## Resolución y cierre
Comentar causa y solución, enlazar el commit con «Corrige #nº», repetir el caso que falló y los relacionados, anotar el resultado en `pruebas.md` y cerrar solo tras verificar. Si reaparece, reabrir la misma incidencia.

## Resumen de incidencias
| Issue | Tarea | Gravedad | Estado | Fecha de apertura | Fecha de cierre |
|---|---|---|---|---|---|
