# Hoja de pruebas

## Campos de cada prueba

Identificador, funcionalidad o requisito, procedimiento, resultado esperado, resultado obtenido, estado (Pendiente, Superada o Fallida), fecha e incidencia asociada.

## Cómo se usa

1. Al terminar una tarea, ejecutar sus casos y anotar el resultado obtenido, el estado y la fecha.
2. Si un caso falla: estado Fallida y crear una incidencia (ver [incidencias.md](incidencias.md)).
3. Tras corregirla, repetir el caso y los relacionados y anotar la nueva fecha. Solo entonces cerrar la incidencia.
4. Al cerrar cada fase, repetir los casos ya superados.

## Casos previstos

| ID | Funcionalidad o requisito | Procedimiento | Resultado esperado | Resultado obtenido | Estado | Fecha | Incidencia |
|---|---|---|---|---|---|---|---|
| CP01 | Acceso con credenciales válidas (RF10) | Iniciar sesión como vecino, como coordinador y como técnico con usuarios de prueba. | Cada usuario llega a su pantalla de inicio según su rol. | Los tres usuarios acceden correctamente a sus respectivas páginas. El cierre de sesión funciona y el mensaje ante contraseña incorrecta es genérico. | Correcta | 09/12/2026 |  |
| CP02 | Acceso cruzado entre roles (RF10, RF12, RNF02) | Con la sesión de un vecino, escribir a mano la dirección del panel del coordinador; repetirlo sin sesión. | Acceso denegado y redirección al inicio o al acceso. |  El vecino recibe acceso denegado al intentar entrar como coordinador. Sin sesión, el acceso a vecino redirige al login. | Correcta | 09/12/2026 |  | 
| CP03 | Gestión de recursos (RF02, RF12) | Como coordinador, dar de alta “Motocultor 1”, modificar su descripción y darlo de baja. | Los cambios se ven y se guardan; el recurso dado de baja deja de ser reservable. |  | Pendiente |  |  |
| CP04 | Consulta de disponibilidad (RF01) | Elegir el motocultor y una fecha con dos reservas conocidas. | Las franjas libres y ocupadas coinciden con las reservas guardadas. |  | Pendiente |  |  |
| CP05 | Crear reserva válida (RF03, RF11) | Como vecino, reservar una franja libre del motocultor. | La reserva aparece en “Mis reservas” y la franja pasa a ocupada. |  | Pendiente |  |  |
| CP06 | Reserva solapada con dos sesiones a la vez (RF08, RNF03) | Desde dos sesiones, reservar la misma franja del mismo recurso a la vez (con el bloqueo de la fila del recurso dentro de una transacción). | Una reserva queda confirmada, la otra se rechaza con un mensaje claro y en la base de datos solo existe una reserva para esa franja. |  | Pendiente |  |  |
| CP07 | Límite semanal de maquinaria (RF09) | Reservar hasta el máximo de horas semanales y probar una reserva más. | La reserva adicional se rechaza e indica el motivo. |  | Pendiente |  |  |
| CP08 | Validación de datos de reserva (RF07) | Enviar campos vacíos, una fecha pasada, una hora de fin anterior a la de inicio y una duración excesiva. | Todos los envíos se rechazan con un mensaje comprensible. |  | Pendiente |  |  |
| CP09 | Modificar y cancelar reserva (RF03) | Modificar la hora de una reserva propia y después cancelarla. | El cambio se guarda y, al cancelar, la franja vuelve a estar libre. |  | Pendiente |  |  |
| CP10 | Cálculo de baremo (RF04, RF11) | Introducir 5 solicitantes de prueba y compararlos con el cálculo manual. | La puntuación de la aplicación coincide en los 5 casos. |  | Pendiente |  |  |
| CP11 | Panel del coordinador y adjudicación (RF05, RF06) | Ver las solicitudes ordenadas, aprobar una y adjudicar la parcela. | La parcela queda adjudicada como reserva de larga duración y consta en el histórico. |  | Pendiente |  |  |
| CP12 | Datos persistentes e histórico (RF14, RNF03) | Crear datos, cerrar y reabrir la aplicación y consultar; adjudicar y dar de baja una parcela. | Los datos siguen ahí y las adjudicaciones y bajas constan en el histórico. |  | Pendiente |  |  |
| CP13 | Contraseñas y consultas seguras (RNF02) | Revisar la tabla de usuarios y probar comillas y etiquetas HTML en los formularios. | No hay contraseñas en claro y la entrada especial no rompe la aplicación. | Las contraseñas están almacenadas mediante hash. Los nombres Vecino'2 y `<b>negrita</b>` se registran correctamente, sin romper la página ni interpretar HTML. | Correcta | 09/12/2026 |  |
| CP14 | Adaptación a pantallas (RNF01, RNF07) | Recorrer solicitud, reserva y panel a 360 px y a 1366 px, en Chrome, Firefox y Edge. | Sin desplazamiento horizontal y flujos completables. |  | Pendiente |  |  |
| CP15 | Rendimiento de la disponibilidad (RNF04) | Cargar 200 parcelas y 1.000 reservas de prueba y cronometrar la consulta. | Respuesta en menos de 2 segundos. |  | Pendiente |  |  |
| CP16 | Accesibilidad (RNF06) | Pasar Lighthouse a las pantallas principales y rellenar un formulario solo con el teclado. | Puntuación de 90 o más y formulario usable con teclado. |  | Pendiente |  |  |
| CP17 | Datos sensibles del baremo (RNF08) | Con sesión de vecino y de técnico, intentar ver los datos sensibles de una solicitud. | Solo el coordinador puede verlos. |  | Pendiente |  |  |
| CP18 | Vista del técnico de solo lectura (RF13) | Entrar como técnico y buscar acciones de modificación. | Ve datos agregados e histórico y no hay botones ni rutas de modificación. |  | Pendiente |  |  |
| CP19 | Adjudicación solapada de parcela (RF06, RF08b) | Adjudicar una parcela que ya tiene una concesión vigente; después, desde dos sesiones del coordinador, adjudicar la misma parcela a la vez. | Solo una concesión queda vigente y la otra adjudicación se rechaza con un mensaje claro. |  | Pendiente |  |  |
| CP20 | Renovación solapada de parcela (RF06, RF08b) | Renovar una concesión con un periodo que coincide con otra vigente o futura de la misma parcela; renovar también con un periodo contiguo válido. | La renovación solapada se rechaza; la contigua válida se acepta y el histórico se conserva. |  | Pendiente |  |  |
| CP21 | Restricción de la base de datos (RF08, RF08b) | Desde phpMyAdmin, intentar insertar una segunda reserva de la misma franja y una segunda concesión vigente de la misma parcela. | La base de datos rechaza ambas inserciones por la restricción única. |  | Pendiente |  |  |

## Pruebas de F5B: calendario de reservas (T13)

| ID | Funcionalidad o requisito | Procedimiento | Resultado esperado | Resultado obtenido | Estado | Fecha | Incidencia |
|---|---|---|---|---|---|---|---|
| CAL01 | Febrero de 2027 | Elegir febrero de 2027. | 28 días y el día 1 en lunes. | 28 días y el día 1 cae en lunes. | Correcta | 14/12/2026 |  |
| CAL02 | Febrero de 2028 (bisiesto) | Elegir febrero de 2028. | 29 días y el día 1 en martes. | 29 días y el día 1 cae en martes. | Correcta | 14/12/2026 |  |
| CAL03 | Mes que empieza en domingo | Elegir agosto de 2027. | 31 días y el día 1 en la última columna. | 31 días y el día 1 en la columna del domingo. | Correcta | 14/12/2026 |  |
| CAL04 | Cambio de año hacia delante | En diciembre de 2026, pulsar la flecha derecha. | Enero de 2027 y el año cambia en el desplegable. | Aparece enero de 2027 y el desplegable pasa a 2027. | Correcta | 14/12/2026 |  |
| CAL05 | Cambio de año hacia atrás | En enero de 2027, pulsar la flecha izquierda. | Diciembre de 2026 y el año cambia. | Aparece diciembre de 2026 y el desplegable pasa a 2026. | Correcta | 14/12/2026 |  |
| CAL06 | Clic en un día completo | Pulsar el 12/01/2027. | No se selecciona y aparece el motivo. | No se selecciona y sale el aviso de que está completo. | Correcta | 14/12/2026 |  |
| CAL07 | Clic en un día cerrado | Pulsar el 06/01/2027. | No se selecciona y aparece el motivo. | No se selecciona y sale el aviso de que está cerrado. | Correcta | 14/12/2026 |  |
| CAL08 | Clic en un día pasado | Pulsar un día anterior a hoy. | No se selecciona y aparece el motivo. | No se selecciona y sale el aviso. | Correcta | 14/12/2026 |  |
| CAL09 | Cambio de selección | Pulsar un día libre y luego otro. | Solo el último queda seleccionado y la consola lo registra. | Un solo día seleccionado; la consola muestra «Día seleccionado». | Correcta | 14/12/2026 |  |
| CAL10 | Relleno del formulario | Pulsar un día libre. | El campo fecha se rellena y se ven las franjas. | El campo fecha se rellena en dd/mm/aaaa y salen las franjas. | Correcta | 14/12/2026 |  |
| CAL11 | Resaltado al pasar el ratón | Pasar el ratón por un día libre, por el seleccionado y por uno no disponible. | Solo se resalta el libre no seleccionado. | Solo cambia de color el día libre no seleccionado. | Correcta | 14/12/2026 |  |
| CAL12 | Estados con indicación visible | Mirar un mes con todos los estados. | Cada día lleva color y texto, y hay leyenda. | Cada día tiene color y texto, y se ve la leyenda. | Correcta | 14/12/2026 |  |
| CAL13 | Misma conducta en las dos versiones | Repetir CAL06–CAL11 en las dos páginas de prueba. | Resultados iguales. | Resultados iguales en `prueba_delegacion.html` y `prueba_eventos_por_dia.html`. | Correcta | 14/12/2026 |  |
| CAL14 | Eventos tras cambiar de mes | Cambiar de mes y pulsar un día. | Sigue funcionando. | Funciona en cualquier mes tras navegar. | Correcta | 14/12/2026 |  |
