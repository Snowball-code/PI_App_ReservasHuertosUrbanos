# Modelo de datos (tarea T05)

![Diagrama entidad-relación](modelo-datos.png)

Script que lo crea: [`db/schema.sql`](../../db/schema.sql). Motor InnoDB (claves foráneas y transacciones), `utf8mb4`.

## Tablas y para qué sirven

| Tabla | Para qué sirve | Decisión importante |
|---|---|---|
| `huerto` | Cada huerto con su configuración | Sistema genérico: la duración de la concesión es un dato (`meses_concesion`), no está en el código |
| `usuario` | Vecino, coordinador o técnico | Solo se guarda `password_hash`; el rol decide los permisos |
| `recurso` | Parcelas, maquinaria, puntos de riego y zonas comunes | Un único tipo de recurso con un campo `tipo`; el límite semanal solo se usa en maquinaria |
| `reserva` | Reserva de un recurso en un periodo | Estados: pendiente, confirmada, cancelada |
| `reserva_franja` | Una fila por cada hora reservada | `UNIQUE (recurso, fecha, hora)`: segunda barrera contra solapamientos (CH-003) |
| `criterio_baremo` | Criterios y puntos del baremo de cada huerto | Guardados como datos y no en el código; `sensible` marca los que solo ve el coordinador |
| `solicitud` | Solicitud de parcela y su puntuación | El panel ordena por `puntuacion` |
| `solicitud_criterio` | Qué criterios cumple cada solicitud | Permite recalcular y auditar el baremo |
| `concesion` | Adjudicación de una parcela (reserva larga) | Columna calculada + `UNIQUE`: solo una concesión vigente por parcela (RF08b) |
| `historico` | Quién hizo qué y cuándo | Trazabilidad ante el Ayuntamiento (RNF03) |

## Cómo se evitan los solapamientos (CH-003)
1. **Primera barrera (aplicación):** transacción con `SELECT ... FOR UPDATE` sobre la fila del recurso o de la parcela y comprobación del periodo.
2. **Segunda barrera (base de datos):** `reserva_franja` con `UNIQUE (recurso_id, fecha, hora)` y `concesion` con `UNIQUE (vigente_recurso)`.

Detalle en [control-solapamientos.md](control-solapamientos.md).

## Cómo probarlo (resultado esperado de T05)
1. Abrir XAMPP y arrancar Apache y MySQL (o MariaDB).
2. En phpMyAdmin: **Importar** y elegir `db/schema.sql`. Debe terminar sin errores y crear la base `huerta_comun` con 10 tablas.
3. Abrir la pestaña **Diseñador** de la base de datos y comprobar que las relaciones coinciden con el diagrama.
4. Probar las dos restricciones, que deben dar error:
```sql
-- Segunda reserva de la misma franja (primero crea una reserva y su franja)
INSERT INTO reserva_franja (reserva_id, recurso_id, fecha, hora) VALUES (1, 3, '2026-12-12', 9);
INSERT INTO reserva_franja (reserva_id, recurso_id, fecha, hora) VALUES (2, 3, '2026-12-12', 9);  -- debe fallar
```
5. Guardar una captura del diseñador como evidencia.
