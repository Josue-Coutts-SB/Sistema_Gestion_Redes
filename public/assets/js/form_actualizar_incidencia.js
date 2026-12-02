/**
 * Carga y actualización de incidencias en formato JSON hacia PUT /api/incidencias/{id}
 */
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("formActualizarIncidencia");
  if (!form) return;

  const alerta = document.getElementById("alertaActualizarIncidencia");
  const badgeEstado = document.getElementById("badgeEstadoIncidencia");
  const submitButton = document.getElementById("btnGuardarIncidencia");
  const inputId = document.getElementById("incid_id");
  const selectDispositivo = document.getElementById("dis_id");
  const inputFecha = document.getElementById("fecha");
  const inputTitulo = document.getElementById("incid_titulo");
  const inputDesc = document.getElementById("incid_desc");
  const contadorDesc = document.getElementById("contadorDescIncidencia");
  const selectTipo = document.getElementById("incid_tipo");
  const selectPrioridad = document.getElementById("incid_prioridad");
  const selectEstado = document.getElementById("incid_stat");

  const modalElement = document.getElementById("modalResultadoActualizacionIncidencia");
  const modal = modalElement ? bootstrap.Modal.getOrCreateInstance(modalElement) : null;
  const modalMessage = document.getElementById("mensajeResultadoActualizacionIncidencia");

  const params = new URLSearchParams(window.location.search);
  const incidId = (form.dataset.incidenciaId || params.get("id") || "").trim();

  const camposRequeridos = [
    selectDispositivo,
    inputFecha,
    inputTitulo,
    inputDesc,
    selectTipo,
    selectEstado,
  ];

  let actualizado = false;

  const ESTADOS_BADGE = {
    "1": { texto: "Pendiente", clase: "text-bg-warning" },
    "2": { texto: "En atención", clase: "text-bg-primary" },
    "3": { texto: "Solucionada", clase: "text-bg-success" },
    "0": { texto: "Cerrada", clase: "text-bg-secondary" },
  };

  function normalizarCategoria(codigo) {
    const clave = String(codigo ?? "").trim().toUpperCase();
    const mapa = {
      "01": "CN",
      CO: "CN",
      CN: "CN",
      "02": "RD",
      RE: "RD",
      RD: "RD",
      "03": "HW",
      HW: "HW",
      "04": "CF",
      CF: "CF",
      "05": "SG",
      SE: "SG",
      SG: "SG",
      "06": "OT",
      OT: "OT",
    };
    return mapa[clave] || clave;
  }

  function normalizarPrioridad(codigo) {
    const clave = String(codigo ?? "").trim().toUpperCase();
    const mapa = {
      BJ: "BJ",
      BA: "BJ",
      BAJA: "BJ",
      MD: "MD",
      ME: "MD",
      MEDIA: "MD",
      AL: "AL",
      ALTA: "AL",
      CR: "CR",
      CRITICA: "CR",
      "CRÍTICA": "CR",
    };
    return mapa[clave] || "MD";
  }

  function normalizarEstado(codigo) {
    const clave = String(codigo ?? "").trim().toUpperCase();
    const mapa = {
      "1": "1",
      P: "1",
      "2": "2",
      "3": "3",
      T: "3",
      S: "3",
      R: "3",
      "0": "0",
      C: "0",
    };
    return mapa[clave] || "1";
  }

  function actualizarBadgeEstado(codigo) {
    if (!badgeEstado) return;
    const info = ESTADOS_BADGE[codigo] || { texto: "Sin estado", clase: "text-bg-secondary" };
    badgeEstado.className = `badge ${info.clase}`;
    badgeEstado.textContent = info.texto;
  }

  function mostrarAlerta(tipo, mensaje) {
    if (!alerta) return;
    alerta.className = `alert alert-${tipo} alert-dismissible fade show`;
    alerta.replaceChildren();

    const icono = document.createElement("i");
    icono.className =
      tipo === "primary"
        ? "fa-solid fa-circle-check me-2"
        : "fa-solid fa-triangle-exclamation me-2";
    icono.setAttribute("aria-hidden", "true");

    const texto = document.createElement("span");
    texto.textContent = mensaje;

    const btnCerrar = document.createElement("button");
    btnCerrar.type = "button";
    btnCerrar.className = "btn-close";
    btnCerrar.setAttribute("data-bs-dismiss", "alert");
    btnCerrar.setAttribute("aria-label", "Cerrar");

    alerta.append(icono, texto, btnCerrar);
  }

  function ocultarAlerta() {
    if (!alerta) return;
    alerta.className = "alert d-none";
    alerta.replaceChildren();
  }

  function setInvalid(field) {
    if (!field) return;
    field.classList.add("is-invalid");
    field.setAttribute("aria-invalid", "true");
  }

  function clearInvalid(field) {
    if (!field) return;
    field.classList.remove("is-invalid");
    field.removeAttribute("aria-invalid");
  }

  function validateForm() {
    let isValid = true;
    camposRequeridos.forEach((field) => {
      const value = String(field?.value ?? "").trim();
      if (!value) {
        setInvalid(field);
        isValid = false;
      } else {
        clearInvalid(field);
      }
    });
    return isValid;
  }

  function actualizarContadorDescripcion() {
    if (inputDesc && contadorDesc) {
      contadorDesc.textContent = String(inputDesc.value.length);
    }
  }

  function construirFechaHoraSql(fechaValor, feingOriginal) {
    if (feingOriginal && feingOriginal.startsWith(fechaValor) && feingOriginal.length >= 19) {
      return feingOriginal;
    }
    const ahora = new Date();
    const hh = String(ahora.getHours()).padStart(2, "0");
    const mm = String(ahora.getMinutes()).padStart(2, "0");
    const ss = String(ahora.getSeconds()).padStart(2, "0");
    return `${fechaValor} ${hh}:${mm}:${ss}`;
  }

  async function cargarDispositivosSiFaltan() {
    if (!selectDispositivo || selectDispositivo.options.length > 1) return;

    const assetRoot = form.dataset.assetRoot || "/assets";
    try {
      let json;
      if (typeof solicitarApi === "function") {
        json = await solicitarApi("dispositivos", assetRoot);
      } else {
        const res = await fetch(form.dataset.apiDispositivosUrl, {
          headers: { Accept: "application/json" },
        });
        json = await res.json();
      }

      const lista = Array.isArray(json?.data) ? json.data : [];
      lista.forEach((disp) => {
        const opt = document.createElement("option");
        opt.value = disp.dis_id ?? "";
        const nombre = disp.dis_nombre || "Sin nombre";
        const ip = disp.dis_ip ? ` — ${disp.dis_ip}` : "";
        opt.textContent = `${nombre}${ip}`;
        selectDispositivo.append(opt);
      });
    } catch {
      mostrarAlerta("warning", "No se pudieron cargar los dispositivos desde la API.");
    }
  }

  async function cargarIncidenciaSiFalta() {
    if (!incidId || (inputTitulo && inputTitulo.value.trim() !== "")) return;

    try {
      const res = await fetch(`${form.dataset.apiUrl}/${encodeURIComponent(incidId)}`, {
        headers: { Accept: "application/json" },
      });
      const json = await res.json();
      if (!res.ok || !json.success || !json.data) {
        throw new Error(json.message || "No se pudo cargar la incidencia.");
      }

      const inc = json.data;
      if (inputId) inputId.value = inc.incid_id ?? incidId;
      if (selectDispositivo) selectDispositivo.value = inc.dis_id ?? "";
      if (inputFecha) inputFecha.value = inc.incid_feing ? String(inc.incid_feing).slice(0, 10) : "";
      if (inputTitulo) inputTitulo.value = inc.incid_titulo ?? "";
      if (inputDesc) inputDesc.value = inc.incid_desc ?? "";
      if (selectTipo) selectTipo.value = normalizarCategoria(inc.incid_tipo);
      if (selectPrioridad) selectPrioridad.value = normalizarPrioridad(inc.incid_prioridad);
      if (selectEstado) selectEstado.value = normalizarEstado(inc.incid_stat);
      form.dataset.feingOriginal = inc.incid_feing ?? "";
      form.dataset.origen = inc.incid_origen ?? "M";
      actualizarBadgeEstado(selectEstado?.value);
      actualizarContadorDescripcion();
      if (submitButton) submitButton.disabled = false;
    } catch (error) {
      mostrarAlerta("danger", error.message || "No se pudo cargar la incidencia.");
      if (submitButton) submitButton.disabled = true;
    }
  }

  inputDesc?.addEventListener("input", actualizarContadorDescripcion);
  actualizarContadorDescripcion();

  selectEstado?.addEventListener("change", () => {
    actualizarBadgeEstado(selectEstado.value);
  });

  camposRequeridos.forEach((field) => {
    const eventName = field?.tagName === "SELECT" || field?.type === "date" ? "change" : "input";
    field?.addEventListener(eventName, () => clearInvalid(field));
  });

  modalElement?.addEventListener("hidden.bs.modal", () => {
    if (actualizado && form.dataset.listUrl) {
      window.location.assign(form.dataset.listUrl);
    }
  });

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    ocultarAlerta();

    if (!incidId) {
      mostrarAlerta("danger", "No se especificó el ID de la incidencia a actualizar.");
      return;
    }

    if (!validateForm()) {
      const firstInvalid = form.querySelector(".is-invalid");
      firstInvalid?.focus();
      mostrarAlerta("danger", "Por favor completa todos los campos obligatorios.");
      return;
    }

    const payload = {
      incid_id: incidId,
      dis_id: selectDispositivo.value.trim(),
      incid_titulo: inputTitulo.value.trim(),
      incid_desc: inputDesc.value.trim(),
      incid_tipo: selectTipo.value.trim(),
      incid_prioridad: selectPrioridad?.value.trim() || "MD",
      incid_stat: selectEstado.value.trim(),
      incid_origen: form.dataset.origen || "M",
      incid_feing: construirFechaHoraSql(inputFecha.value.trim(), form.dataset.feingOriginal || ""),
    };

    const textoOriginalBtn = submitButton.innerHTML;
    submitButton.disabled = true;
    submitButton.innerHTML =
      '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Guardando...';

    try {
      const response = await fetch(`${form.dataset.apiUrl}/${encodeURIComponent(incidId)}`, {
        method: "PUT",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify(payload),
      });

      let result;
      try {
        result = await response.json();
      } catch {
        result = { success: false, message: "El servidor devolvió una respuesta no válida." };
      }

      if (response.ok && result.success) {
        const mensajeExito =
          result.data?.mensaje ||
          `La incidencia #${incidId} se actualizó correctamente.`;

        actualizado = true;
        actualizarBadgeEstado(selectEstado.value);
        mostrarAlerta("primary", `${mensajeExito} (ID: ${incidId})`);

        if (modalMessage) {
          modalMessage.replaceChildren();
          const p = document.createElement("p");
          p.className = "mb-0";
          p.textContent = `${mensajeExito} ID: ${incidId}.`;
          modalMessage.append(p);
        }

        modal?.show();
      } else {
        mostrarAlerta(
          "danger",
          result.message || `No se pudieron guardar los cambios (HTTP ${response.status}).`
        );
      }
    } catch {
      mostrarAlerta(
        "danger",
        "No fue posible comunicarse con el servidor. Verifica tu conexión e inténtalo nuevamente."
      );
    } finally {
      submitButton.disabled = false;
      submitButton.innerHTML = textoOriginalBtn;
    }
  });

  (async () => {
    if (!incidId) {
      mostrarAlerta("danger", "Se requiere un ID de incidencia válido.");
      if (submitButton) submitButton.disabled = true;
      return;
    }
    await cargarDispositivosSiFaltan();
    await cargarIncidenciaSiFalta();
  })();
});
