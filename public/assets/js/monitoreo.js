/**
 * HU3 (Incremento 5): Monitoreo en tiempo real.
 * Carga los dispositivos, permite comprobar el ping de uno (POST /api/monitoreo/ping/{id})
 * o de toda la red (POST /api/monitoreo/ping-all), y actualiza el badge de estado y la latencia.
 */

const ESTADOS_CONEXION = {
  "1": { texto: "Conectado", clase: "bg-success", icono: "fa-circle" },
  CONECTADO: { texto: "Conectado", clase: "bg-success", icono: "fa-circle" },
  EN_LINEA: { texto: "Conectado", clase: "bg-success", icono: "fa-circle" },
  "0": { texto: "Desconectado", clase: "bg-danger", icono: "fa-circle" },
  DESCONECTADO: { texto: "Desconectado", clase: "bg-danger", icono: "fa-circle" },
  FUERA_DE_LINEA: { texto: "Desconectado", clase: "bg-danger", icono: "fa-circle" },
  "2": { texto: "Advertencia", clase: "bg-warning text-dark", icono: "fa-triangle-exclamation" },
  ADVERTENCIA: { texto: "Advertencia", clase: "bg-warning text-dark", icono: "fa-triangle-exclamation" },
  DESCONOCIDO: { texto: "Sin comprobar", clase: "bg-secondary", icono: "fa-question-circle" },
};

/** Tiempo de refresco automático del monitoreo (CA-03: cada 5 minutos). */
const INTERVALO_AUTOMATICO_MS = 5 * 60 * 1000;

function configEstadoConexion(valor) {
  const clave = String(valor ?? "").trim().toUpperCase();
  return ESTADOS_CONEXION[clave] || ESTADOS_CONEXION.DESCONOCIDO;
}

function badgeConexion(valor) {
  const cfg = configEstadoConexion(valor);
  return `<span class="badge ${cfg.clase}"><i class="fa-solid ${cfg.icono} me-1" style="font-size: 7px;"></i>${cfg.texto}</span>`;
}

function celdaLatencia(latenciaMs) {
  if (latenciaMs === null || latenciaMs === undefined || latenciaMs === "") {
    return "—";
  }
  return `${escapeHtml(latenciaMs)} ms`;
}

function filaMonitoreo(dispositivo) {
  const rawId = dispositivo.dis_id;
  const id = escapeHtml(rawId);
  const ip = escapeHtml(dispositivo.dis_ip || "Sin IP");
  const area = escapeHtml(dispositivo.dis_ubi || "Sin área");
  const nombre = escapeHtml(dispositivo.dis_nombre || "Sin nombre");

  return `
    <tr data-id="${id}">
      <td class="text-center celda-estado">${badgeConexion(dispositivo.dis_stat)}</td>
      <td class="text-center celda-ip">${ip}</td>
      <td class="celda-area">${area}</td>
      <td class="celda-nombre">${nombre}</td>
      <td class="text-center celda-latencia">—</td>
      <td class="text-center">
        <button type="button" class="btn btn-sm btn-outline-primary btn-ping" data-id="${id}"
                title="Comprobar Ping">
          <i class="fa-solid fa-satellite-dish me-1"></i>Comprobar Ping
        </button>
      </td>
    </tr>`;
}

function initMonitoreo() {
  const vista = document.getElementById("vistaMonitoreo");
  if (!vista) return;

  const assetRoot = vista.dataset.assetRoot || "/assets";
  const cuerpo = document.getElementById("cuerpoMonitoreo");
  const botonEscanear = document.getElementById("btnEscanearRed");
  const alerta = document.getElementById("monitoreoAlerta");
  const etiquetaActualizado = document.getElementById("monitoreoActualizado");
  const filasPorId = new Map();
  let temporizadorAlerta = null;

  const mostrarAlerta = (mensaje, tipo = "danger") => {
    if (!alerta) return;
    alerta.className = `alert alert-${tipo} mb-3`;
    alerta.textContent = mensaje;
    alerta.classList.remove("d-none");
    clearTimeout(temporizadorAlerta);
    if (tipo === "success") {
      temporizadorAlerta = setTimeout(() => alerta.classList.add("d-none"), 3500);
    }
  };

  const ocultarAlerta = () => {
    if (!alerta) return;
    clearTimeout(temporizadorAlerta);
    alerta.classList.add("d-none");
  };

  const marcarActualizado = () => {
    if (!etiquetaActualizado) return;
    const hora = new Date().toLocaleTimeString();
    etiquetaActualizado.textContent = `Última actualización: ${hora}`;
  };

  const aplicarResultado = (fila, resultado) => {
    if (!fila || !resultado) return;
    const celdaEstado = fila.querySelector(".celda-estado");
    if (celdaEstado) {
      celdaEstado.innerHTML = badgeConexion(resultado.dis_stat ?? resultado.estado);
    }
    const celdaLat = fila.querySelector(".celda-latencia");
    if (celdaLat) {
      celdaLat.textContent = celdaLatencia(resultado.latencia_ms);
    }
  };

  const cargarDispositivos = async () => {
    try {
      const json = await solicitarApi("dispositivos", assetRoot);
      const dispositivos = Array.isArray(json.data) ? json.data : [];
      filasPorId.clear();

      if (!dispositivos.length) {
        cuerpo.innerHTML = `
          <tr>
            <td colspan="6" class="text-center text-muted py-4">
              No hay dispositivos registrados todavía.
            </td>
          </tr>`;
        return true;
      }

      cuerpo.innerHTML = dispositivos.map(filaMonitoreo).join("");
      cuerpo.querySelectorAll("tr[data-id]").forEach((fila) => filasPorId.set(fila.dataset.id, fila));
      ocultarAlerta();
      return true;
    } catch (error) {
      filasPorId.clear();
      cuerpo.innerHTML = `
        <tr>
          <td colspan="6" class="text-center text-danger py-4">
            No se pudieron cargar los dispositivos: ${escapeHtml(error.message)}
          </td>
        </tr>`;
      mostrarAlerta(`No se pudieron cargar los dispositivos: ${error.message}`);
      return false;
    }
  };

  const comprobarPing = async (id, fila, boton) => {
    if (boton) {
      boton.disabled = true;
      boton.dataset.contenidoOriginal = boton.innerHTML;
      boton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>Comprobando...';
    }

    try {
      const json = await solicitarApi("monitoreo/ping", assetRoot, `/${encodeURIComponent(id)}`, {
        method: "POST",
      });
      aplicarResultado(fila, json.data);
      mostrarAlerta(json.message || `Dispositivo ${id} verificado.`, "success");
      marcarActualizado();
    } catch (error) {
      mostrarAlerta(`No se pudo comprobar el ping de ${id}: ${error.message}`, "danger");
    } finally {
      if (boton) {
        boton.disabled = false;
        boton.innerHTML = boton.dataset.contenidoOriginal
          || '<i class="fa-solid fa-satellite-dish me-1"></i>Comprobar Ping';
      }
    }
  };

  const escanearRed = async () => {
    if (botonEscanear) {
      botonEscanear.disabled = true;
      botonEscanear.dataset.contenidoOriginal = botonEscanear.innerHTML;
      botonEscanear.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span>Escaneando...';
    }

    try {
      const json = await solicitarApi("monitoreo/ping-all", assetRoot, "", { method: "POST" });
      const resultados = Array.isArray(json.data?.dispositivos) ? json.data.dispositivos : [];
      resultados.forEach((resultado) => {
        aplicarResultado(filasPorId.get(String(resultado.dis_id)), resultado);
      });
      marcarActualizado();
      mostrarAlerta(json.message || "Escaneo de red completado.", "success");
    } catch (error) {
      mostrarAlerta(`No se pudo escanear la red: ${error.message}`, "danger");
    } finally {
      if (botonEscanear) {
        botonEscanear.disabled = false;
        botonEscanear.innerHTML = botonEscanear.dataset.contenidoOriginal
          || '<i class="fa-solid fa-tower-broadcast me-1"></i>Escanear Toda la Red';
      }
    }
  };

  cuerpo.addEventListener("click", (event) => {
    const boton = event.target.closest(".btn-ping");
    if (!boton) return;
    const fila = boton.closest("tr[data-id]");
    comprobarPing(boton.dataset.id, fila, boton);
  });

  botonEscanear?.addEventListener("click", escanearRed);

  // Carga inicial: los dispositivos registrados aparecen automáticamente y se verifica la red.
  cargarDispositivos().then((cargado) => {
    if (cargado) escanearRed();
  });

  // Registro automático del monitoreo cada 5 minutos (CA-03).
  setInterval(() => {
    if (document.hidden) return;
    escanearRed();
  }, INTERVALO_AUTOMATICO_MS);
}

document.addEventListener("DOMContentLoaded", initMonitoreo);
