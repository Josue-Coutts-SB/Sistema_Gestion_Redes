/**
 * Carga y renderizado dinámico de incidencias desde GET /api/incidencias
 */

const CATEGORIAS_INCIDENCIA = {
<<<<<<< HEAD
=======
  "01": "Conectividad",
  "02": "Rendimiento",
  "03": "Hardware",
  "04": "Configuración",
  "05": "Seguridad",
  "06": "Otro",
>>>>>>> f00ae3fa27a6071435174a089cf88c1b442ad988
  CN: "Conectividad",
  CO: "Conectividad",
  HW: "Hardware",
  RD: "Rendimiento",
  RE: "Rendimiento",
<<<<<<< HEAD
  SG: "Seguridad",
  SE: "Seguridad",
  OT: "Otra",
};

const ESTADOS_INCIDENCIA = {
  "1": { texto: "Pendiente", clase: "text-bg-warning" },
  P: { texto: "Pendiente", clase: "text-bg-warning" },
  A: { texto: "Pendiente", clase: "text-bg-warning" },
  "2": { texto: "En atención", clase: "text-bg-info" },
  E: { texto: "En atención", clase: "text-bg-info" },
  "3": { texto: "Solucionada", clase: "text-bg-success" },
  S: { texto: "Solucionada", clase: "text-bg-success" },
  R: { texto: "Solucionada", clase: "text-bg-success" },
=======
  CF: "Configuración",
  SG: "Seguridad",
  SE: "Seguridad",
  OT: "Otro",
};

const ESTADOS_INCIDENCIA = {
  P: { texto: "En proceso", clase: "text-bg-warning" },
  T: { texto: "Terminada", clase: "text-bg-success" },
  C: { texto: "Cerrada", clase: "text-bg-secondary" },
  "1": { texto: "En proceso", clase: "text-bg-warning" },
  "2": { texto: "En proceso", clase: "text-bg-warning" },
  "3": { texto: "Terminada", clase: "text-bg-success" },
>>>>>>> f00ae3fa27a6071435174a089cf88c1b442ad988
  "0": { texto: "Cerrada", clase: "text-bg-secondary" },
};

let incidenciasCargadas = [];

function obtenerCategoriaIncidencia(codigo) {
  const clave = String(codigo ?? "").trim().toUpperCase();
  return CATEGORIAS_INCIDENCIA[clave] || clave || "Sin categoría";
}

function obtenerEstadoIncidencia(codigo) {
  const clave = String(codigo ?? "").trim().toUpperCase();
  return (
    ESTADOS_INCIDENCIA[clave] || {
      texto: clave || "Sin estado",
      clase: "text-bg-secondary",
    }
  );
}

function formatearFechaIncidencia(fechaSql) {
  if (!fechaSql) return "Sin fecha";
  const fecha = new Date(String(fechaSql).replace(" ", "T"));
  if (Number.isNaN(fecha.getTime())) return escapeHtml(fechaSql);
  return fecha.toLocaleDateString("es-ES", {
    day: "2-digit",
    month: "short",
    year: "numeric",
  });
}

/**
 * Construye una fila <tr> con los campos de la incidencia.
 */
<<<<<<< HEAD
function crearFilaIncidencia(incidencia) {
=======
function crearFilaIncidencia(incidencia, editUrl = "incidencias/editar") {
>>>>>>> f00ae3fa27a6071435174a089cf88c1b442ad988
  const id = escapeHtml(incidencia.incid_id);
  const dispositivo = escapeHtml(
    incidencia.dispositivo_nombre || incidencia.dis_id || "Sin dispositivo"
  );
  const ip = escapeHtml(incidencia.dispositivo_ip || "");
  const fecha = formatearFechaIncidencia(incidencia.incid_feing);
  const titulo = escapeHtml(incidencia.incid_titulo || "");
  const descripcion = escapeHtml(incidencia.incid_desc || "");
  const categoria = escapeHtml(obtenerCategoriaIncidencia(incidencia.incid_tipo));
  const estado = obtenerEstadoIncidencia(incidencia.incid_stat);

  const detalleTexto =
    titulo && descripcion && titulo !== descripcion
      ? `<strong class="d-block">${titulo}</strong><span>${descripcion}</span>`
      : titulo || descripcion || "Sin descripción";

  return `
    <tr data-id="${id}">
      <td>
        <span class="d-block fw-semibold">${dispositivo}</span>
        ${ip ? `<small class="text-secondary">${ip}</small>` : ""}
      </td>
      <td class="text-nowrap">${fecha}</td>
      <td>${detalleTexto}</td>
      <td>${categoria}</td>
      <td class="text-center">
        <span class="badge ${estado.clase}">${escapeHtml(estado.texto)}</span>
      </td>
      <td class="text-center">
<<<<<<< HEAD
        <a href="formActualizarIncidencias.php?id=${encodeURIComponent(incidencia.incid_id ?? "")}"
=======
        <a href="${escapeHtml(editUrl)}?id=${encodeURIComponent(incidencia.incid_id ?? "")}"
>>>>>>> f00ae3fa27a6071435174a089cf88c1b442ad988
           class="btn btn-sm btn-outline-primary"
           aria-label="Actualizar incidencia de ${dispositivo}"
           title="Actualizar">
          <i class="fa-solid fa-pen" aria-hidden="true"></i>
        </a>
      </td>
    </tr>
  `;
}

/**
 * Recorre el array de incidencias e inserta cada fila en el <tbody> indicado.
 */
function renderizarIncidencias(incidencias, tbody) {
  if (!tbody) return;

  if (!Array.isArray(incidencias) || incidencias.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="6" class="text-center text-secondary py-4">
          No se encontraron incidencias registradas.
        </td>
      </tr>
    `;
    return;
  }

<<<<<<< HEAD
  tbody.innerHTML = incidencias.map(crearFilaIncidencia).join("");
=======
  const editUrl = tbody.dataset.editUrl || "incidencias/editar";
  tbody.innerHTML = incidencias
    .map((inc) => crearFilaIncidencia(inc, editUrl))
    .join("");
>>>>>>> f00ae3fa27a6071435174a089cf88c1b442ad988
}

function aplicarFiltrosIncidencias() {
  const tbody = document.getElementById("tablaIncidencias");
  if (!tbody) return;

  const texto = (document.getElementById("buscar-incidencia")?.value || "")
    .trim()
    .toLowerCase();
  const estadoFiltro = document.getElementById("filtro-estado")?.value || "Todos los estados";
  const categoriaFiltro =
    document.getElementById("filtro-categoria")?.value || "Todas las categorías";

  const filtradas = incidenciasCargadas.filter((inc) => {
    const estadoTexto = obtenerEstadoIncidencia(inc.incid_stat).texto;
    const categoriaTexto = obtenerCategoriaIncidencia(inc.incid_tipo);

    const coincideEstado =
      estadoFiltro === "Todos los estados" || estadoTexto === estadoFiltro;
    const coincideCategoria =
      categoriaFiltro === "Todas las categorías" || categoriaTexto === categoriaFiltro;

    const contenido = [
      inc.dispositivo_nombre,
      inc.dispositivo_ip,
      inc.dis_id,
      inc.incid_titulo,
      inc.incid_desc,
      categoriaTexto,
      estadoTexto,
    ]
      .filter(Boolean)
      .join(" ")
      .toLowerCase();

    return coincideEstado && coincideCategoria && contenido.includes(texto);
  });

  renderizarIncidencias(filtradas, tbody);
}

/**
 * Consulta GET /api/incidencias y renderiza el listado real en la tabla.
 */
async function cargarIncidencias() {
  const tbody = document.getElementById("tablaIncidencias");
  if (!tbody) return;

  const assetRoot = tbody.dataset.assetRoot || "/assets";

  try {
    const json = await solicitarApi("incidencias", assetRoot);
    incidenciasCargadas = Array.isArray(json.data) ? json.data : [];
    aplicarFiltrosIncidencias();
  } catch (error) {
    tbody.innerHTML = `
      <tr>
        <td colspan="6" class="text-center text-danger py-4">
          No se pudieron cargar las incidencias: ${escapeHtml(error.message)}
        </td>
      </tr>
    `;
  }
}

document.addEventListener("DOMContentLoaded", () => {
  cargarIncidencias();

  document
    .getElementById("buscar-incidencia")
    ?.addEventListener("input", aplicarFiltrosIncidencias);
  document
    .getElementById("filtro-estado")
    ?.addEventListener("change", aplicarFiltrosIncidencias);
  document
    .getElementById("filtro-categoria")
    ?.addEventListener("change", aplicarFiltrosIncidencias);
});
