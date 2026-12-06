# Cronograma

- `gantt.png`: diagrama de Gantt vigente.
- `tareas.csv`: tareas con fase, fechas, horas, predecesoras y estado (`hecha` o `pendiente`).
- `gantt.py`: script de Python (matplotlib) que genera el diagrama a partir del CSV.

Para actualizarlo: edita `tareas.csv`, ejecuta `python gantt.py` y sustituye `gantt.png`. Las flechas de dependencias principales están en la lista `deps` del script.
