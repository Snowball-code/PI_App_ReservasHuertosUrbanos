// ============================================================
// Calendario de disponibilidad (F5B) · VERSIÓN 2: delegación de eventos
// Usa los datos de js/datos-prueba.js (RECURSO, FRANJAS, DIAS_BLOQUEADOS, RESERVAS...).
// Se carga con <script src="..."> normal (sin módulos) para que funcione con doble clic.
// ============================================================

// ---------- Constantes ----------
const NOMBRES_MESES = ["enero", "febrero", "marzo", "abril", "mayo", "junio",
                       "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"];
const NOMBRES_DIAS = ["L", "M", "X", "J", "V", "S", "D"];   // la semana empieza en lunes

// ---------- Estado del calendario ----------
const hoy = new Date();
let anioActual = hoy.getFullYear();
let mesActual = hoy.getMonth();     // 0 = enero ... 11 = diciembre
let diaSeleccionado = null;         // "AAAA-MM-DD" o null si no hay ninguno

// ---------- Auxiliares ya hechas ----------
function claveFecha(anio, mes, dia) {
  return anio + "-" + String(mes + 1).padStart(2, "0") + "-" + String(dia).padStart(2, "0");
}
function reservasDelDia(clave) {
  return RESERVAS.filter(function (r) { return r.fecha === clave; });
}
function bloqueoDelDia(clave) {
  return DIAS_BLOQUEADOS.find(function (b) { return b.fecha === clave; });
}

const ESTADOS = {
  disponible: { clase: "dia-disponible",   texto: "libre",        reservable: true },
  pocas:      { clase: "dia-pocas",        texto: "queda 1",      reservable: true },
  completo:   { clase: "dia-completo",     texto: "completo",     reservable: false },
  bloqueado:  { clase: "dia-nodisponible", texto: "cerrado",      reservable: false },
  cerrado:    { clase: "dia-nodisponible", texto: "sin servicio", reservable: false },
  pasado:     { clase: "dia-nodisponible", texto: "pasado",       reservable: false }
};

// "2027-01-07" -> "07 de enero de 2027" (se trocea el texto: new Date("AAAA-MM-DD") usaría UTC y puede dar el día anterior)
function textoFecha(clave) {
  const partes = clave.split("-");
  return partes[2] + " de " + NOMBRES_MESES[Number(partes[1]) - 1] + " de " + partes[0];
}

// ---------- 2.2 Calendario base ----------
function diasDelMes(anio, mes) {
  // El día 0 del mes siguiente es el último día de este mes: da 28, 29, 30 o 31 (y los bisiestos salen solos)
  return new Date(anio, mes + 1, 0).getDate();
}

function primerDiaSemana(anio, mes) {
  const diaJS = new Date(anio, mes, 1).getDay();   // JavaScript: 0 = domingo ... 6 = sábado
  return (diaJS + 6) % 7;                          // nuestra semana: 0 = lunes ... 6 = domingo
}

function dibujarCalendario() {
  const contenedor = document.getElementById("calendario");
  const totalDias = diasDelMes(anioActual, mesActual);
  const huecosInicio = primerDiaSemana(anioActual, mesActual);

  // Primera fila: mes y año. Segunda fila: días de la semana.
  let html = '<table class="table table-bordered calendario mb-0">';
  html += '<thead>';
  html += '<tr><th colspan="7" class="cabecera-mes">' + NOMBRES_MESES[mesActual] + " de " + anioActual + "</th></tr>";
  html += "<tr>";
  for (const nombre of NOMBRES_DIAS) {
    html += '<th scope="col">' + nombre + "</th>";
  }
  html += "</tr></thead><tbody><tr>";

  // Celdas vacías hasta la columna del día 1
  let columna = 0;
  for (let i = 0; i < huecosInicio; i++) {
    html += '<td class="dia-otro-mes"></td>';
    columna++;
  }

  // Días del mes: nueva fila cada 7 celdas
  for (let dia = 1; dia <= totalDias; dia++) {
    const clave = claveFecha(anioActual, mesActual, dia);
    const esHoy = dia === hoy.getDate() && mesActual === hoy.getMonth() && anioActual === hoy.getFullYear();
    const estado = estadoDelDia(anioActual, mesActual, dia);
    const info = ESTADOS[estado];
    const texto = textoFecha(clave) + ": " + info.texto;
    html += '<td data-fecha="' + clave + '" data-estado="' + estado + '" class="' + info.clase +
            (info.reservable ? " dia-reservable" : "") + (esHoy ? " dia-hoy" : "") +
            (clave === diaSeleccionado ? " dia-seleccionado" : "") +
            '" title="' + texto + '" aria-label="' + texto + '">' + dia +
            "<small>" + info.texto + "</small></td>";
    columna++;
    if (columna === 7 && dia < totalDias) {
      html += "</tr><tr>";
      columna = 0;
    }
  }

  // Celdas vacías para completar la última fila
  while (columna < 7) {
    html += '<td class="dia-otro-mes"></td>';
    columna++;
  }

  html += "</tr></tbody></table>";
  contenedor.innerHTML = html;
}

// ---------- 2.3 Navegación ----------
function rellenarSelectores() {
  const selectorMes = document.getElementById("selector-mes");
  const selectorAnio = document.getElementById("selector-anio");

  selectorMes.innerHTML = "";
  NOMBRES_MESES.forEach(function (nombre, indice) {
    const opcion = document.createElement("option");
    opcion.value = indice;            // 0 a 11
    opcion.textContent = nombre;
    selectorMes.appendChild(opcion);
  });

  selectorAnio.innerHTML = "";
  for (let anio = hoy.getFullYear() - 1; anio <= hoy.getFullYear() + 3; anio++) {
    const opcion = document.createElement("option");
    opcion.value = anio;
    opcion.textContent = anio;
    selectorAnio.appendChild(opcion);
  }
  sincronizarSelectores();
}

// Hace que los desplegables muestren el mes y el año que se ven en el calendario
function sincronizarSelectores() {
  document.getElementById("selector-mes").value = mesActual;
  document.getElementById("selector-anio").value = anioActual;
}

function cambiarMes(salto) {
  mesActual += salto;
  if (mesActual > 11) {        // de diciembre a enero: cambia el año
    mesActual = 0;
    anioActual++;
  } else if (mesActual < 0) {  // de enero a diciembre: cambia el año
    mesActual = 11;
    anioActual--;
  }
  sincronizarSelectores();
  dibujarCalendario();
}

// ---------- 2.4 Estado de cada día ----------
function estadoDelDia(anio, mes, dia) {
  const clave = claveFecha(anio, mes, dia);
  const hoyClave = claveFecha(hoy.getFullYear(), hoy.getMonth(), hoy.getDate());
  if (clave < hoyClave) return "pasado";                       // "AAAA-MM-DD" se compara bien como texto
  if (bloqueoDelDia(clave)) return "bloqueado";
  if (DIAS_SEMANA_CERRADOS.includes(new Date(anio, mes, dia).getDay())) return "cerrado";
  const libres = FRANJAS.length - reservasDelDia(clave).length;
  if (libres <= 0) return "completo";
  if (libres === 1) return "pocas";
  return "disponible";
}

// ---------- 2.5 Selección del día ----------
function mostrarMensaje(texto) {
  const caja = document.getElementById("mensaje");
  caja.textContent = texto;
  caja.classList.remove("d-none");
}
function ocultarMensaje() {
  document.getElementById("mensaje").classList.add("d-none");
}

function seleccionarDia(clave, celda) {
  const anterior = document.querySelector("#calendario .dia-seleccionado");
  if (anterior) anterior.classList.remove("dia-seleccionado");   // solo puede haber un día seleccionado
  celda.classList.remove("dia-resaltado");
  celda.classList.add("dia-seleccionado");
  diaSeleccionado = clave;
  ocultarMensaje();
  console.log("Día seleccionado: " + textoFecha(clave));
  const partes = clave.split("-");
  document.getElementById("fecha").value = partes[2] + "/" + partes[1] + "/" + partes[0];
  mostrarDetalleDia(clave);
}

function avisarNoReservable(clave, estado) {
  let motivo = "";
  if (estado === "pasado") motivo = "ese día ya ha pasado.";
  else if (estado === "bloqueado") motivo = bloqueoDelDia(clave).motivo + ".";
  else if (estado === "cerrado") motivo = "el huerto no da servicio los fines de semana.";
  else if (estado === "completo") motivo = "todas las franjas están reservadas.";
  mostrarMensaje("No se puede reservar el " + textoFecha(clave) + ": " + motivo);
}

function mostrarDetalleDia(clave) {
  const reservas = reservasDelDia(clave);
  let html = '<h2 class="h6">' + RECURSO.nombre + " · " + textoFecha(clave) + '</h2><ul class="list-group">';
  FRANJAS.forEach(function (franja) {
    const ocupada = reservas.some(function (r) { return r.franja === franja; });
    html += '<li class="list-group-item d-flex justify-content-between">' + franja +
            (ocupada ? '<span class="badge hc-estado hc-estado-reservado">Reservada</span>'
                     : '<span class="badge hc-estado hc-estado-disponible">Libre</span>') + "</li>";
  });
  document.getElementById("detalle-dia").innerHTML = html + "</ul>";
}

// Acciones comunes a las dos versiones: reciben la celda y deciden
function alPulsarDia(celda) {
  const clave = celda.dataset.fecha;
  const estado = celda.dataset.estado;
  if (!ESTADOS[estado].reservable) {
    avisarNoReservable(clave, estado);
    return;
  }
  seleccionarDia(clave, celda);
}

function resaltar(celda, activar) {
  if (!ESTADOS[celda.dataset.estado].reservable) return;       // no se resaltan días no reservables
  if (celda.classList.contains("dia-seleccionado")) return;    // ni el seleccionado
  celda.classList.toggle("dia-resaltado", activar);
}

// ---------- 2.6 y 2.7 Eventos: un solo listener en la tabla (delegación) ----------
function registrarEventos() {
  // Controles del calendario
  document.getElementById("mes-anterior").addEventListener("click", function () { cambiarMes(-1); });
  document.getElementById("mes-siguiente").addEventListener("click", function () { cambiarMes(1); });
  document.getElementById("selector-mes").addEventListener("change", function (evento) {
    mesActual = Number(evento.target.value);     // .value es texto: se pasa a número
    dibujarCalendario();
  });
  document.getElementById("selector-anio").addEventListener("change", function (evento) {
    anioActual = Number(evento.target.value);
    dibujarCalendario();
  });

  // Delegación: UN solo listener por evento en #calendario, aunque el mes se redibuje.
  // closest() sube desde donde se hizo clic (puede ser el <small>) hasta la celda con data-fecha.
  const calendario = document.getElementById("calendario");
  calendario.addEventListener("click", function (evento) {
    const celda = evento.target.closest("td[data-fecha]");
    if (celda) alPulsarDia(celda);
  });
  calendario.addEventListener("mouseover", function (evento) {
    const celda = evento.target.closest("td[data-fecha]");
    if (celda) resaltar(celda, true);
  });
  calendario.addEventListener("mouseout", function (evento) {
    const celda = evento.target.closest("td[data-fecha]");
    if (celda) resaltar(celda, false);
  });
}

// ---------- Arranque ----------
function iniciar() {
  rellenarSelectores();
  dibujarCalendario();
  registrarEventos();
}
document.addEventListener("DOMContentLoaded", iniciar);
