# Control de solapamientos

Versión vigente de la regla de no solapamiento (cambio CH-003). Sustituye a la formulación de la Fase 2, que solo cubría maquinaria, riego y zonas comunes y no concretaba el bloqueo.

## Requisitos
- **RF08.** Dos reservas de la misma unidad de maquinaria, punto de riego o zona común no pueden coincidir en el tiempo, aunque dos personas las pidan a la vez.
- **RF08b.** Una parcela no puede tener dos concesiones vigentes, y una adjudicación o renovación no puede coincidir con otra concesión vigente o futura de esa misma parcela.

## Idea en palabras sencillas
Es como poner un candado al recurso mientras se comprueba y se guarda la reserva. Quien llega primero cierra el candado, comprueba que la franja está libre, guarda y abre. Quien llega a la vez espera su turno y, cuando lo tiene, ya ve la reserva guardada y es rechazado con un mensaje.

## Primera barrera: transacción con bloqueo de fila (InnoDB)
```sql
START TRANSACTION;

-- 1. Bloquear la fila del recurso. Otra petición para el mismo recurso espera aquí.
SELECT id FROM recurso WHERE id = :recurso FOR UPDATE;

-- 2. Comprobar si hay solapamiento con otra reserva activa del mismo recurso.
SELECT COUNT(*) FROM reserva
 WHERE recurso_id = :recurso
   AND estado IN ('pendiente', 'confirmada')
   AND inicio < :fin_nuevo
   AND fin    > :inicio_nuevo;

-- 3. Si el resultado es 0: guardar y confirmar. Si no: ROLLBACK y mensaje al usuario.
INSERT INTO reserva (recurso_id, usuario_id, inicio, fin, estado)
VALUES (:recurso, :usuario, :inicio_nuevo, :fin_nuevo, 'confirmada');

COMMIT;
```

## Segunda barrera: restricción UNIQUE
Las reservas se guardan por franjas de una hora. Aunque la comprobación de la aplicación fallara, la base de datos rechaza el duplicado.
```sql
CREATE TABLE reserva_franja (
  reserva_id INT NOT NULL,
  recurso_id INT NOT NULL,
  fecha      DATE NOT NULL,
  hora       TINYINT NOT NULL,
  UNIQUE KEY uq_franja (recurso_id, fecha, hora),
  FOREIGN KEY (reserva_id) REFERENCES reserva(id)
) ENGINE=InnoDB;
```
Al cancelar una reserva se borran sus filas de `reserva_franja`.

## Parcelas: adjudicación y renovación
- Se bloquea la fila de la parcela (`SELECT ... FROM parcela WHERE id = :parcela FOR UPDATE`) dentro de una transacción.
- Se comprueba que el periodo nuevo no solapa con ninguna concesión vigente o futura de esa parcela.
- La renovación se trata como un periodo nuevo que empieza cuando acaba el actual, nunca antes.
- Restricción para que solo haya una concesión vigente por parcela (MySQL permite varios valores vacíos en un índice único):
```sql
ALTER TABLE concesion
  ADD COLUMN vigente_parcela INT
      GENERATED ALWAYS AS (IF(estado = 'vigente', parcela_id, NULL)) STORED,
  ADD UNIQUE KEY uq_concesion_vigente (vigente_parcela);
```

## Comprobaciones pendientes
- En la tarea T06 se verifica que la versión de la base de datos del hosting admite columnas generadas. Si no, se mantiene el bloqueo y la comprobación dentro de la transacción.
- Pruebas: CP06 (dos sesiones), CP19 y CP20 (parcelas) y CP21 (restricción de la base de datos). Indicador: IND02.
