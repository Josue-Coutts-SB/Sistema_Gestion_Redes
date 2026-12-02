/**
 * Carga y renderizado dinámico de incidencias desde GET /api/incidencias
 */

const CATEGORIAS_INCIDENCIA = {
  "01": "Conectividad",
  "02": "Rendimiento",
  "03": "Hardware",
  "04": "Configuración",
  "05": "Seguridad",
  "06": "Otro",
  CN: "Conectividad",
  CO: "Conectividad",
  HW: "Hardware",
  RD: "Rendimiento",
  RE: "Rendimiento",
  CF: "Configuración",
  SG: "Seguridad",
  SE: "Seguridad",
  OT: "Otro",
};

const ESTADOS_INCIDENCIA = {
  "1": { texto: "Pendiente", clase: "text-bg-warning" },
  "2": { texto: "En atención", clase: "text-bg-primary" },
  "3": { texto: "Solucionada", clase: "text-bg-success" },
  "0": { texto: "Cerrada", clase: "text-bg-secondary" },
  P: { texto: "En proceso", clase: "text-bg-warning" },
  T: { texto: "Terminada", clase: "text-bg-success" },
  C: { texto: "Cerrada", clase: "text-bg-secondary" },
  S: { texto: "Solucionada", clase: "text-bg-success" },
  R: { texto: "Solucionada", clase: "text-bg-success" },
};

const PRIORIDADES_INCIDENCIA = {
  BJ: { texto: "Baja", clase: "text-bg-secondary" },
  BA: { texto: "Baja", clase: "text-bg-secondary" },
  BAJA: { texto: "Baja", clase: "text-bg-secondary" },
  MD: { texto: "Media", clase: "text-bg-primary" },
  ME: { texto: "Media", clase: "text-bg-primary" },
  MEDIA: { texto: "Media", clase: "text-bg-primary" },
  AL: { texto: "Alta", clase: "text-bg-warning" },
  ALTA: { texto: "Alta", clase: "text-bg-warning" },
  CR: { texto: "Crítica", clase: "text-bg-danger" },
  CRITICA: { texto: "Crítica", clase: "text-bg-danger" },
  "CRÍTICA": { texto: "Crítica", clase: "text-bg-danger" },
};

let incidenciasCargadas = [];

function obtenerCategoriaIncidencia(codigo) {
  const clave = String(codigo ?? "").trim().toUpperCase();
  return CATEGORIAS_INCIDENCIA[clave] || clave || "Sin categoría";
}

function obtenerPrioridadIncidencia(codigo) {
  const clave = String(codigo ?? "").trim().toUpperCase();
  return (
    PRIORIDADES_INCIDENCIA[clave] || {
      texto: clave || "Sin prioridad",
      clase: "text-bg-secondary",
    }
  );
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
function crearFilaIncidencia(incidencia, editUrl = "incidencias/editar") {
  const id = escapeHtml(incidencia.incid_id);
  const dispositivo = escapeHtml(
    incidencia.dispositivo_nombre || incidencia.dis_id || "Sin dispositivo"
  );
  const ip = escapeHtml(incidencia.dispositivo_ip || "");
  const fecha = formatearFechaIncidencia(incidencia.incid_feing);
  const titulo = escapeHtml(incidencia.incid_titulo || "");
  const descripcion = escapeHtml(incidencia.incid_desc || "");
  const categoria = escapeHtml(obtenerCategoriaIncidencia(incidencia.incid_tipo));
  const prioridad = obtenerPrioridadIncidencia(incidencia.incid_prioridad);
  const estado = obtenerEstadoIncidencia(incidencia.incid_stat);

  const detalleTexto =
    titulo && descripcion && titulo !== descripcion
      ? `<strong class="d-block">${titulo}</strong><span>${descripcion}</span>`
      : titulo || descripcion || "Sin descripción";

  return `
    <tr data-id="${id}">
      <td class="text-center text-nowrap fw-semibold">${id || "Sin ID"}</td>
      <td>
        <span class="d-block fw-semibold">${dispositivo}</span>
        ${ip ? `<small class="text-secondary">${ip}</small>` : ""}
      </td>
      <td class="text-nowrap">${fecha}</td>
      <td>${detalleTexto}</td>
      <td>${categoria}</td>
      <td class="text-center">
        <span class="badge ${prioridad.clase}">${escapeHtml(prioridad.texto)}</span>
      </td>
      <td class="text-center">
        <span class="badge ${estado.clase}">${escapeHtml(estado.texto)}</span>
      </td>
      <td class="text-center text-nowrap">
        <div class="d-inline-flex gap-1">
          <a href="${escapeHtml(editUrl)}?id=${encodeURIComponent(incidencia.incid_id ?? "")}"
             class="btn btn-sm btn-outline-primary"
             aria-label="Actualizar incidencia de ${dispositivo}"
             title="Actualizar">
            <i class="fa-solid fa-pen" aria-hidden="true"></i>
          </a>
          <button type="button"
                  class="btn btn-sm btn-outline-danger btn-delete-incidencia"
                  data-id="${escapeHtml(incidencia.incid_id ?? "")}"
                  data-detalle="${titulo || dispositivo}"
                  aria-label="Eliminar incidencia ${id}"
                  title="Eliminar">
            <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
          </button>
        </div>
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
        <td colspan="8" class="text-center text-secondary py-4">
          No se encontraron incidencias registradas.
        </td>
      </tr>
    `;
    return;
  }

  const editUrl = tbody.dataset.editUrl || "incidencias/editar";
  tbody.innerHTML = incidencias
    .map((inc) => crearFilaIncidencia(inc, editUrl))
    .join("");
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
    const prioridadTexto = obtenerPrioridadIncidencia(inc.incid_prioridad).texto;

    const coincideEstado =
      estadoFiltro === "Todos los estados" || estadoTexto === estadoFiltro;
    const coincideCategoria =
      categoriaFiltro === "Todas las categorías" || categoriaTexto === categoriaFiltro;

    const contenido = [
      inc.incid_id,
      inc.dispositivo_nombre,
      inc.dispositivo_ip,
      inc.dis_id,
      inc.incid_titulo,
      inc.incid_desc,
      categoriaTexto,
      prioridadTexto,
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
        <td colspan="8" class="text-center text-danger py-4">
          No se pudieron cargar las incidencias: ${escapeHtml(error.message)}
        </td>
      </tr>
    `;
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const tbody = document.getElementById("tablaIncidencias");
  const modalConfirmarElemento = document.getElementById("confirmarEliminacionIncidencia");
  const modalResultadoElemento = document.getElementById("resultadoEliminacionIncidencia");
  const modalConfirmar = modalConfirmarElemento
    ? bootstrap.Modal.getOrCreateInstance(modalConfirmarElemento)
    : null;
  const modalResultado = modalResultadoElemento
    ? bootstrap.Modal.getOrCreateInstance(modalResultadoElemento)
    : null;
  const botonConfirmarEliminar = document.getElementById("btnConfirmarEliminarIncidencia");
  let incidenciaPendiente = null;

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

  tbody?.addEventListener("click", (event) => {
    const boton = event.target.closest(".btn-delete-incidencia");
    if (!boton) return;

    const id = (boton.dataset.id || "").trim();
    if (!id) return;

    const detalle = (boton.dataset.detalle || "").trim();
    incidenciaPendiente = { id, detalle };

    const detalleTexto = document.getElementById("detalleIncidenciaEliminar");
    if (detalleTexto) {
      detalleTexto.textContent = detalle ? `#${id} (${detalle})` : `#${id}`;
    }
    document.getElementById("errorEliminarIncidencia")?.classList.add("d-none");
    modalConfirmar?.show();
  });

  botonConfirmarEliminar?.addEventListener("click", async () => {
    if (!incidenciaPendiente) return;

    const errorEl = document.getElementById("errorEliminarIncidencia");
    botonConfirmarEliminar.disabled = true;
    botonConfirmarEliminar.textContent = "Eliminando...";

    try {
      const assetRoot = tbody?.dataset.assetRoot || "/assets";
      await solicitarApi(
        "incidencias",
        assetRoot,
        `/${encodeURIComponent(incidenciaPendiente.id)}`,
        { method: "DELETE" }
      );

      incidenciasCargadas = incidenciasCargadas.filter(
        (inc) => String(inc.incid_id ?? "") !== incidenciaPendiente.id
      );
      aplicarFiltrosIncidencias();

      const mensajeEl = document.getElementById("resultadoEliminacionIncidenciaMensaje");
      if (mensajeEl) {
        mensajeEl.textContent = incidenciaPendiente.detalle
          ? `La incidencia #${incidenciaPendiente.id} (${incidenciaPendiente.detalle}) se eliminó correctamente.`
          : `La incidencia #${incidenciaPendiente.id} se eliminó correctamente.`;
      }

      if (modalConfirmarElemento && modalResultado) {
        modalConfirmarElemento.addEventListener(
          "hidden.bs.modal",
          () => modalResultado.show(),
          { once: true }
        );
        modalConfirmar?.hide();
      } else {
        modalResultado?.show();
      }

      incidenciaPendiente = null;
    } catch (error) {
      if (errorEl) {
        errorEl.textContent = error.message || "No se pudo eliminar la incidencia.";
        errorEl.classList.remove("d-none");
      }
    } finally {
      botonConfirmarEliminar.disabled = false;
      botonConfirmarEliminar.textContent = "Eliminar incidencia";
    }
  });
});
