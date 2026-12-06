# Indicadores de calidad

Se rellena las dos últimas columnas en cada revisión.

| Indicador | Aspecto controlado | Método de comprobación | Resultado aceptable | Momento de revisión | Valor medido | Fecha de revisión |
|---|---|---|---|---|---|---|
| IND01 Disponibilidad correcta | Consulta de disponibilidad (RF01) | Comparar lo que muestra el calendario con 10 reservas de prueba conocidas (CP04) | 10 de 10 franjas coinciden | Al terminar T17 y antes de cada entrega |  |  |
| IND02 Reservas y adjudicaciones sin solapamientos | Integridad de reservas y concesiones (RF08, RF08b) | Reservar la misma franja desde dos sesiones a la vez (CP06); adjudicar o renovar una parcela con una concesión vigente que coincida (CP19, CP20); insertar un duplicado directamente en la base de datos (CP21) | 0 solapamientos; el segundo intento se rechaza con mensaje y la base de datos rechaza el duplicado | Al terminar T19 y T21 y antes del despliegue |  |  |
| IND03 Límite semanal de maquinaria | Regla de uso (RF09) | Reservar hasta el máximo de horas y probar una más (CP07) | La reserva que supera el límite se rechaza en el 100 % de los intentos | Al terminar T19 |  |  |
| IND04 Validación de datos | Calidad de los datos (RF07) | Probar al menos 5 casos inválidos: campo vacío, fecha pasada, fin anterior al inicio, duración excesiva y antelación insuficiente (CP08) | 5 de 5 se rechazan con mensaje comprensible | Al terminar T18 y en las pruebas de T24 |  |  |
| IND05 Exactitud del baremo | Cálculo de puntuación (RF04) | Calcular a mano 5 solicitantes de prueba y compararlos con la aplicación (CP10) | 0 diferencias | Al terminar T20 |  |  |
| IND06 Integridad de los datos | Persistencia e histórico (RF14, RNF03) | Consultas de comprobación tras altas, modificaciones y bajas (CP12) | 0 reservas sin usuario o sin recurso; adjudicaciones y bajas en el histórico | En T24 y antes de cada entrega |  |  |
| IND07 Control de acceso por rol | Permisos (RF10, RF12, RF13) | Abrir a mano direcciones de otro rol y entrar sin sesión (CP02, CP18) | El 100 % de los accesos no autorizados se rechazan | Al terminar T10 y en T24 |  |  |
| IND08 Seguridad de los datos | Contraseñas y credenciales (RNF02) | Revisar la tabla de usuarios, probar comillas y HTML en formularios y revisar el repositorio (CP13) | 0 contraseñas en claro; 0 credenciales en GitHub | Antes de cada subida a main |  |  |
| IND09 Adaptación a pantallas | Usabilidad en móvil y escritorio (RNF01, RNF07) | Probar los flujos principales a 360 px y a 1366 px (CP14) | Sin desplazamiento horizontal y flujo completable | Al terminar T11 y en T24 |  |  |
| IND10 Accesibilidad | Uso con teclado y contraste (RNF06) | Auditoría con Lighthouse y prueba solo con teclado (CP16) | Puntuación de 90 o más; formularios usables con teclado | En T24 |  |  |
| IND11 Rendimiento | Tiempo de respuesta (RNF04) | Cronometrar la consulta de disponibilidad con 200 parcelas y 1.000 reservas (CP15) | Menos de 2 segundos | En T24 |  |  |
| IND12 Tratamiento de errores | Mensajes al usuario | Provocar errores (datos inválidos, base de datos no disponible) y leer los mensajes | Mensajes comprensibles y sin trazas técnicas | En T24 |  |  |
| IND13 Ritmo respecto al cronograma | Avance del plan | Comparar horas reales y previstas y tareas hechas frente al Gantt (revisión semanal) | Desviación de 20 % o menos por fase | Cada domingo | 0 % T05 y T06 hechas; T10 en curso | 06/12/2026 |
| IND14 Incidencias críticas abiertas | Calidad de cada entrega | Contar las incidencias de gravedad crítica o alta abiertas en GitHub Issues | 0 abiertas al entregar cada fase | Antes de cada entrega |  |  |
| IND15 Cobertura de requisitos esenciales | Cumplimiento del alcance | Contar los requisitos RF01–RF14 con su prueba en estado Superada (matriz del apartado 11) | 90 % o más en la Fase 7; 100 % en la Fase 8 | Al cerrar las fases 7 y 8 |  |  |
