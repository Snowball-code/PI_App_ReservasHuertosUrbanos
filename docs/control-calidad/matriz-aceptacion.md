# Matriz de aceptación y verificación

Referencia: requisitos y alcance aprobados en la Fase 2 (no existe un pliego de condiciones de un cliente), más el requisito RF08b añadido por el cambio CH-003.

| ID | Requisito o condición | Criterio de aceptación verificable | Prueba prevista | Evidencia | Estado de cumplimiento |
|---|---|---|---|---|---|
| RF01 | Consultar recursos disponibles por fecha y franja | Para un recurso y una fecha con reservas conocidas, el calendario muestra bien las franjas libres y ocupadas | CP04 | Captura del calendario y fila de la hoja de pruebas | Pendiente |
| RF02 | Alta, consulta, modificación y baja de recursos | El coordinador crea, edita y da de baja un recurso y el cambio persiste | CP03 | Capturas antes y después y fila de pruebas | Pendiente |
| RF03 | Crear, consultar, modificar y cancelar reservas | El vecino completa las cuatro operaciones y la franja se actualiza | CP05, CP09 | Capturas de “Mis reservas” y filas de pruebas | Pendiente |
| RF04 | Cálculo automático del baremo | La puntuación coincide con el cálculo manual en 5 casos | CP10 | Hoja con los 5 cálculos y captura | Pendiente |
| RF05 | Solicitudes ordenadas, aprobar o rechazar y adjudicar | El listado sale por puntuación y el coordinador puede aprobar o rechazar y adjudicar | CP11 | Captura del panel y fila de pruebas | Pendiente |
| RF06 | Adjudicación como reserva de larga duración con estados | La parcela adjudicada tiene estado vigente y pasa a baja al darla de baja | CP11, CP12, CP19, CP20 | Capturas de estados y del histórico | Pendiente |
| RF07 | Validación de campos, fechas, pasado y duración | Los 5 casos inválidos se rechazan con mensaje | CP08 | Capturas de los mensajes | Pendiente |
| RF08 | Impedir solapamientos de reservas de maquinaria, riego y zonas comunes | Dos reservas simultáneas de la misma franja: solo una se confirma y la base de datos rechaza duplicados | CP06, CP21 | Capturas de las dos sesiones y del rechazo de la base de datos | Pendiente |
| RF08b | Impedir solapamientos en parcelas: una adjudicación o renovación no puede coincidir con otra concesión vigente o futura (cambio CH-003) | La adjudicación o renovación que solapa se rechaza; con dos adjudicaciones simultáneas solo una queda vigente | CP19, CP20, CP21 | Capturas de los rechazos y consulta que muestra una sola concesión vigente | Pendiente |
| RF09 | Límite semanal de maquinaria | La reserva que supera el máximo se rechaza | CP07 | Captura del mensaje y fila de pruebas | Pendiente |
| RF10 | Autenticación con correo y contraseña y tres roles | Cada rol entra a su inicio y los accesos no autorizados se rechazan | CP01, CP02 | Capturas de cada rol y del rechazo | Pendiente |
| RF11 | El vecino solicita, gestiona sus reservas y ve el estado | El vecino realiza esas tres acciones sin ver las de otros | CP05, CP10 | Capturas del perfil vecino | Pendiente |
| RF12 | El coordinador administra solicitudes, recursos y reservas de su huerto | El coordinador accede a esas funciones y solo a las de su huerto | CP02, CP03, CP11 | Capturas del perfil coordinador | Pendiente |
| RF13 | El técnico consulta datos agregados e histórico sin modificar | El técnico no tiene acciones de modificación | CP18 | Captura de la vista del técnico | Pendiente |
| RF14 | Persistencia y comunicación cliente-servidor | Los datos se conservan tras cerrar y reabrir la aplicación | CP12 | Consulta a la base de datos y captura | Pendiente |
| RNF01 | Usable en 360 px sin desplazamiento horizontal | Los flujos principales caben en 360 px | CP14 | Capturas a 360 px | Pendiente |
| RNF02 | Contraseñas cifradas, consultas preparadas, HTTPS si el hosting lo permite y permisos por rol | Sin contraseñas en claro y accesos cruzados rechazados | CP13, CP02 | Captura de la tabla de usuarios y de los rechazos | Pendiente |
| RNF03 | Ninguna reserva solapada ni con peticiones simultáneas; histórico | 0 solapadas y adjudicaciones y bajas en el histórico | CP06, CP12 | Consulta de comprobación y captura | Pendiente |
| RNF04 | Disponibilidad en menos de 2 s con 200 parcelas y 1.000 reservas | Tiempo medido inferior a 2 s | CP15 | Captura del tiempo medido | Pendiente |
| RNF05 | Código modular y README con instalación y despliegue | Carpetas separadas por responsabilidad y README completo | Revisión del repositorio | Captura del árbol del repositorio y del README | Pendiente |
| RNF06 | Etiquetas en formularios, contraste de 4,5:1 y uso con teclado | Lighthouse de 90 o más y formulario usable con teclado | CP16 | Informe de Lighthouse | Pendiente |
| RNF07 | Chrome, Firefox y Edge actuales y móvil | Flujos principales correctos en los tres navegadores | CP14 | Capturas por navegador | Pendiente |
| RNF08 | Datos sensibles del baremo solo visibles al coordinador | Vecino y técnico no pueden verlos | CP17 | Capturas del rechazo | Pendiente |
| RNF09 | Copias del código en GitHub y exportaciones de la base de datos | Existe copia semanal y exportación antes de cada cambio importante | Revisión del seguimiento | Registro de copias en docs/seguimiento.md | Pendiente |
