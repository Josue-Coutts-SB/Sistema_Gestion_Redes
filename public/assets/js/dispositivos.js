/**
 * Carga y renderizado dinámico de dispositivos desde GET /api/dispositivos
 */

const TIPOS_DISPOSITIVO = {
  RO: { icono: "fa-wifi", clase: "bg-info-subtle text-info", etiqueta: "Router" },
  ROUTER: { icono: "fa-wifi", clase: "bg-info-subtle text-info", etiqueta: "Router" },
  SW: { icono: "fa-network-wired", clase: "bg-primary-subtle text-primary", etiqueta: "Switch" },
  SWITCH: { icono: "fa-network-wired", clase: "bg-primary-subtle text-primary", etiqueta: "Switch" },
  AP: { icono: "fa-tower-broadcast", clase: "bg-success-subtle text-success", etiqueta: "Punto de acceso" },
  "PUNTO DE ACCESO": { icono: "fa-tower-broadcast", clase: "bg-success-subtle text-success", etiqueta: "Punto de acceso" },
  PC: { icono: "fa-desktop", clase: "bg-primary-subtle text-primary", etiqueta: "Computadora" },
  COMPUTADORA: { icono: "fa-desktop", clase: "bg-primary-subtle text-primary", etiqueta: "Computadora" },
  LA: { icono: "fa-laptop", clase: "bg-primary-subtle text-primary", etiqueta: "Laptop" },
  LAPTOP: { icono: "fa-laptop", clase: "bg-primary-subtle text-primary", etiqueta: "Laptop" },
  SR: { icono: "fa-server", clase: "bg-secondary-subtle text-secondary", etiqueta: "Servidor" },
};

const ESTADOS_DISPOSITIVO = {
  "1": { texto: "Conectado", clase: "text-success" },
  CONECTADO: { texto: "Conectado", clase: "text-success" },
  EN_LINEA: { texto: "Conectado", clase: "text-success" },
  "0": { texto: "Desconectado", clase: "text-danger" },
  DESCONECTADO: { texto: "Desconectado", clase: "text-danger" },
  FUERA_DE_LINEA: { texto: "Desconectado", clase: "text-danger" },
  ADVERTENCIA: { texto: "Advertencia", clase: "text-warning" },
  DESCONOCIDO: { texto: "Sin comprobar", clase: "text-warning" },
  "2": { texto: "Sin comprobar", clase: "text-warning" },
};

function obtenerConfigTipo(tipo) {
  const clave = String(tipo ?? "").trim().toUpperCase().replaceAll("_", " ");
  return (
    TIPOS_DISPOSITIVO[clave] || {
      icono: "fa-server",
      clase: "bg-secondary-subtle text-secondary",
      etiqueta: clave || "Equipo",
    }
  );
}

function obtenerConfigEstado(estado) {
  const clave = String(estado ?? "").trim().toUpperCase();
  return (
    ESTADOS_DISPOSITIVO[clave] || {
      texto: "Sin comprobar",
      clase: "text-warning",
    }
  );
}

/**
 * Construye el HTML de una tarjeta de dispositivo con los campos del registro.
 */
function crearTarjetaDispositivo(dispositivo, assetRoot, editUrl = "dispositivos/editar") {
  const rawId = dispositivo.dis_id;
  const id = escapeHtml(rawId);
  const nombre = escapeHtml(dispositivo.dis_nombre || "Sin nombre");
  const ip = escapeHtml(dispositivo.dis_ip || "Sin IP");
  const ubicacion = escapeHtml(dispositivo.dis_ubi || "Sin ubicación");
  const tipo = obtenerConfigTipo(dispositivo.dis_tipo);
  const estado = obtenerConfigEstado(dispositivo.dis_stat);
  const imagen = String(dispositivo.dis_img ?? "").trim();
  const imagenSegura = /^(https?:\/\/|\/|[A-Za-z0-9_./-]+$)/i.test(imagen)
    ? escapeHtml(imagen)
    : "";

  return `
    <div class="col-12 col-md-6 col-lg-4 device-card" data-id="${id}">
      <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="rounded-3 ${tipo.clase} d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
            <i class="fa-solid ${tipo.icono}"></i>
          </div>
          <div>
            <h2 class="h6 fw-bold mb-0 device-name">${nombre}</h2>
            <small class="text-muted d-block">${ip}</small>
            <small class="text-primary fw-medium"><i class="fa-solid fa-location-dot me-1"></i>${ubicacion}</small>
          </div>
        </div>
        <div class="bg-light rounded-3 mb-3 overflow-hidden d-flex align-items-center justify-content-center" style="height: 140px;">
          ${imagenSegura
            ? `<img src="${imagenSegura}" alt="${nombre}" class="w-100 h-100 object-fit-contain">`
            : `<div class="text-muted text-center px-2">
                <i class="fa-solid ${tipo.icono} fs-2 mb-1 d-block"></i>
                <small>${escapeHtml(tipo.etiqueta)}</small>
              </div>`}
        </div>
        <p class="text-muted small flex-grow-1 mb-3">ID ${id}</p>
        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
          <span class="${estado.clase} small fw-semibold">
            <i class="fa-solid fa-circle me-1" style="font-size: 8px;"></i>${estado.texto}
          </span>
          <div>
            <a href="${escapeHtml(editUrl)}?id=${encodeURIComponent(rawId ?? "")}" class="btn btn-sm btn-outline-secondary me-1" title="Editar">
              <i class="fa-solid fa-pen"></i>
            </a>
            <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="${id}" title="Eliminar">
              <i class="fa-regular fa-trash-can"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  `;
}

/**
 * Recorre el array de dispositivos e inserta cada uno en el contenedor indicado.
 */
function renderizarDispositivos(dispositivos, contenedor) {
  if (!contenedor) return;

  if (!Array.isArray(dispositivos) || dispositivos.length === 0) {
    contenedor.innerHTML = `
      <div class="col-12">
        <div class="alert alert-light border text-center text-muted py-4 mb-0">
          No hay dispositivos registrados todavía.
        </div>
      </div>
    `;
    return;
  }

  const assetRoot = contenedor.dataset.assetRoot || "/assets";
  const editUrl = contenedor.dataset.editUrl || "dispositivos/editar";
  contenedor.innerHTML = dispositivos
    .map((dispositivo) => crearTarjetaDispositivo(dispositivo, assetRoot, editUrl))
    .join("");
}

/**
 * Consulta GET a la API de dispositivos y renderiza el resultado en la vista.
 */
async function cargarDispositivos() {
  const contenedor = document.getElementById("listaDispositivos");
  if (!contenedor) return;

  const assetRoot = contenedor.dataset.assetRoot || "/assets";

  try {
    const json = await solicitarApi("dispositivos", assetRoot);
    renderizarDispositivos(json.data, contenedor);
  } catch (error) {
    contenedor.innerHTML = `
      <div class="col-12">
        <div class="alert alert-danger mb-0">
          No se pudieron cargar los dispositivos: ${escapeHtml(error.message)}
        </div>
      </div>
    `;
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const contenedor = document.getElementById("listaDispositivos");
  const inputBuscar = document.querySelector(".search-input");
  const modalConfirmarElemento = document.getElementById("confirmarEliminacionDispositivo");
  const modalResultadoElemento = document.getElementById("resultadoEliminacionDispositivo");
  const modalConfirmar = modalConfirmarElemento
    ? bootstrap.Modal.getOrCreateInstance(modalConfirmarElemento)
    : null;
  const modalResultado = modalResultadoElemento
    ? bootstrap.Modal.getOrCreateInstance(modalResultadoElemento)
    : null;
  const botonEliminar = document.getElementById("btnConfirmarEliminarDispositivo");
  let dispositivoPendiente = null;

  cargarDispositivos();

  if (inputBuscar && contenedor) {
    inputBuscar.addEventListener("input", (e) => {
      const texto = e.target.value.toLowerCase();
      contenedor.querySelectorAll(".device-card").forEach((tarjeta) => {
        const coincide = tarjeta.textContent.toLowerCase().includes(texto);
        tarjeta.style.display = coincide ? "" : "none";
      });
    });
  }

  if (contenedor) {
    contenedor.addEventListener("click", async (e) => {
      const boton = e.target.closest(".btn-delete");
      if (!boton) return;

      const id = boton.dataset.id;
      const tarjeta = boton.closest(".device-card");
      const nombre = tarjeta?.querySelector(".device-name")?.textContent?.trim() || id;
      dispositivoPendiente = { id, nombre, tarjeta };
      document.getElementById("nombreDispositivoEliminar").textContent = nombre;
      document.getElementById("errorEliminarDispositivo").classList.add("d-none");
      modalConfirmar?.show();
    });
  }

  botonEliminar?.addEventListener("click", async () => {
    if (!dispositivoPendiente) return;

    const error = document.getElementById("errorEliminarDispositivo");
    botonEliminar.disabled = true;
    botonEliminar.textContent = "Eliminando...";

    try {
      const assetRoot = contenedor?.dataset.assetRoot || "/assets";
      await solicitarApi(
        "dispositivos",
        assetRoot,
        `/${encodeURIComponent(dispositivoPendiente.id)}`,
        { method: "DELETE" },
      );
      dispositivoPendiente.tarjeta?.remove();
      document.getElementById("resultadoEliminacionMensaje").textContent =
        `El dispositivo "${dispositivoPendiente.nombre}" se eliminó correctamente.`;
      if (modalConfirmarElemento && modalResultado) {
        modalConfirmarElemento.addEventListener(
          "hidden.bs.modal",
          () => modalResultado.show(),
          { once: true },
        );
        modalConfirmar.hide();
      } else {
        modalResultado?.show();
      }
      dispositivoPendiente = null;
    } catch (requestError) {
      error.textContent = requestError.message;
      error.classList.remove("d-none");
    } finally {
      botonEliminar.disabled = false;
      botonEliminar.textContent = "Eliminar dispositivo";
    }
  });
});
