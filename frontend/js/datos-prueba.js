// ============================================================
// Datos de prueba del calendario (F5B).
// En la Fase 6 estos datos llegarán desde el servidor con los mismos nombres de campo.
// ============================================================

// Recurso cuyo calendario se muestra
const RECURSO = { id: 3, nombre: "Motocultor 1", tipo: "maquinaria" };

// Turnos de cada día laborable
const FRANJAS = ["08:00-10:00", "10:00-12:00", "12:00-14:00", "16:00-18:00"];

// Días de la semana en los que no se reserva (según Date.getDay(): 0 = domingo, 6 = sábado)
const DIAS_SEMANA_CERRADOS = [0, 6];

// Festivos y cierres (formato AAAA-MM-DD)
const DIAS_BLOQUEADOS = [
  { fecha: "2026-12-08", motivo: "Festivo: Inmaculada Concepción" },
  { fecha: "2026-12-25", motivo: "Festivo: Navidad" },
  { fecha: "2027-01-01", motivo: "Festivo: Año Nuevo" },
  { fecha: "2027-01-06", motivo: "Festivo: Reyes" },
  { fecha: "2027-01-20", motivo: "Cierre por mantenimiento del motocultor" },
  { fecha: "2027-03-19", motivo: "Festivo: San José" },
  { fecha: "2027-05-01", motivo: "Festivo: Día del Trabajo" }
];

// ---------- Utilidades para calcular fechas a partir de hoy ----------
function fechaISO(fecha) {
  const anio = fecha.getFullYear();
  const mes = String(fecha.getMonth() + 1).padStart(2, "0");
  const dia = String(fecha.getDate()).padStart(2, "0");
  return anio + "-" + mes + "-" + dia;
}

// Devuelve la fecha del n-ésimo día laborable contando desde hoy (sin sábados ni domingos)
function laborableDesdeHoy(n) {
  const fecha = new Date();
  let contados = 0;
  while (contados < n) {
    fecha.setDate(fecha.getDate() + 1);
    if (!DIAS_SEMANA_CERRADOS.includes(fecha.getDay())) {
      contados++;
    }
  }
  return fechaISO(fecha);
}

// Reservas de un día: las franjas indicadas (posiciones del array FRANJAS) para esa fecha
function reservasDeDia(fecha, posiciones, usuarios) {
  return posiciones.map(function (pos, i) {
    return { recurso: RECURSO.nombre, fecha: fecha, franja: FRANJAS[pos], usuario: usuarios[i] };
  });
}

// ---------- Reservas de prueba ----------
const RESERVAS = [].concat(
  // Relativas a hoy, para que siempre haya días futuros con cada estado
  reservasDeDia(laborableDesdeHoy(2), [0, 1, 2, 3], ["FernandezM", "GarcesS", "AcostaA", "FerroJ"]),  // día completo
  reservasDeDia(laborableDesdeHoy(4), [0, 1, 3], ["FernandezM", "GarcesS", "AcostaA"]),                // pocas plazas (queda 1)
  reservasDeDia(laborableDesdeHoy(6), [1], ["FerroJ"]),                                         // parcialmente ocupado
  reservasDeDia(laborableDesdeHoy(9), [0, 1, 2, 3], ["GarcesS", "FernandezM", "FerroJ", "AcostaA"]),  // otro día completo
  // Fijas, para poder probar meses concretos
  reservasDeDia("2027-01-12", [0, 1, 2, 3], ["FernandezM", "GarcesS", "AcostaA", "FerroJ"]),
  reservasDeDia("2027-01-13", [2], ["AcostaA"]),
  reservasDeDia("2027-02-16", [0, 1, 2, 3], ["GarcesS", "AcostaA", "FerroJ", "FernandezM"]),
  reservasDeDia("2027-02-17", [0, 3, 2], ["FernandezM", "AcostaA", "GarcesS"]),
  reservasDeDia("2027-03-02", [1, 2], ["FerroJ", "GarcesS"]),
  reservasDeDia("2028-02-15", [0, 1, 2, 3], ["FernandezM", "GarcesS", "AcostaA", "FerroJ"])
);
