/**
 * Envío del formulario de registro de incidencias en formato JSON hacia POST /api/incidencias
 */
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("formAgregarIncidencia");
  if (!form) return;

  const alerta = document.getElementById("alertaFormularioIncidencia");
  const submitButton = document.getElementById("btnRegistrarIncidencia");
  const selectDispositivo = document.getElementById("dis_id");
  const inputId = document.getElementById("incid_id");
  const inputFecha = document.getElementById("fecha");
  const inputTitulo = document.getElementById("incid_titulo");
  const inputDesc = document.getElementById("incid_desc");
  const contadorDesc = document.getElementById("contadorDescIncidencia");
  const selectTipo = document.getElementById("incid_tipo");
  const selectPrioridad = document.getElementById("incid_prioridad");
  const selectEstado = document.getElementById("incid_stat");

  const modalElement = document.getElementById("resultadoRegistroIncidencia");
  const modal = modalElement ? bootstrap.Modal.getOrCreateInstance(modalElement) : null;
  const modalMessage = document.getElementById("resultadoRegistroIncidenciaMensaje");
  const btnRegistrarOtra = document.getElementById("btnRegistrarOtraIncidencia");

  const camposRequeridos = [
    selectDispositivo,
    inputFecha,
    inputTitulo,
    inputDesc,
    selectTipo,
    selectEstado,
  ];

  let registrarOtra = false;
  let registroExitoso = false;
  let ultimoIdRegistrado = "";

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

  function setInvalid(field, message) {
    if (!field) return;
    field.classList.add("is-invalid");
    field.setAttribute("aria-invalid", "true");
    const feedback = document.getElementById(`${field.id}Error`);
    if (feedback && message) {
      feedback.textContent = message;
    }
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

  function incrementarId(idActual) {
    const num = Number.parseInt(String(idActual || "0"), 10);
    if (Number.isNaN(num)) return "";
    return String(num + 1).padStart(10, "0");
  }

  function obtenerFechaHoraSql(fechaValor) {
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
      mostrarAlerta(
        "warning",
        "No se pudieron cargar los dispositivos desde la API. Verifica la conexión con el servidor."
      );
    }
  }

  if (inputDesc && contadorDesc) {
    const actualizarContador = () => {
      contadorDesc.textContent = String(inputDesc.value.length);
    };
    inputDesc.addEventListener("input", actualizarContador);
    actualizarContador();
  }

  camposRequeridos.forEach((field) => {
    const eventName = field?.tagName === "SELECT" || field?.type === "date" ? "change" : "input";
    field?.addEventListener(eventName, () => clearInvalid(field));
  });

  btnRegistrarOtra?.addEventListener("click", () => {
    registrarOtra = true;
  });

  modalElement?.addEventListener("hidden.bs.modal", () => {
    if (!registroExitoso) return;

    if (registrarOtra) {
      const siguienteId = incrementarId(ultimoIdRegistrado || inputId?.value);
      const fechaHoy = inputFecha?.value || new Date().toISOString().slice(0, 10);
      form.reset();
      if (inputId && siguienteId) {
        inputId.value = siguienteId;
        inputId.defaultValue = siguienteId;
      }
      if (inputFecha) inputFecha.value = fechaHoy;
      if (contadorDesc) contadorDesc.textContent = "0";
      camposRequeridos.forEach(clearInvalid);
      ultimoIdRegistrado = "";
      registrarOtra = false;
      registroExitoso = false;
    } else if (form.dataset.listUrl) {
      window.location.assign(form.dataset.listUrl);
    }
  });

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    ocultarAlerta();

    if (!validateForm()) {
      const firstInvalid = form.querySelector(".is-invalid");
      firstInvalid?.focus();
      mostrarAlerta("danger", "Por favor completa todos los campos obligatorios.");
      return;
    }

    const payload = {
      incid_id: inputId?.value.trim() || undefined,
      dis_id: selectDispositivo.value.trim(),
      incid_titulo: inputTitulo.value.trim(),
      incid_desc: inputDesc.value.trim(),
      incid_tipo: selectTipo.value.trim(),
      incid_prioridad: selectPrioridad?.value.trim() || "MD",
      incid_stat: selectEstado.value.trim(),
      incid_origen: "M",
      incid_feing: obtenerFechaHoraSql(inputFecha.value.trim()),
    };

    const textoOriginalBtn = submitButton.innerHTML;
    submitButton.disabled = true;
    submitButton.innerHTML =
      '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Registrando...';

    try {
      const response = await fetch(form.dataset.apiUrl, {
        method: "POST",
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
        const incidenciaCreada = result.data?.incidencia || {};
        const idRegistrado = incidenciaCreada.incid_id || payload.incid_id || "";
        const mensajeExito =
          result.data?.mensaje ||
          `La incidencia ${idRegistrado ? `#${idRegistrado} ` : ""}se registró correctamente en la base de datos.`;

        ultimoIdRegistrado = idRegistrado;
        registroExitoso = true;
        registrarOtra = false;

        mostrarAlerta(
          "primary",
          `${mensajeExito}${idRegistrado ? ` (ID: ${idRegistrado})` : ""}`
        );

        if (modalMessage) {
          modalMessage.replaceChildren();
          const p = document.createElement("p");
          p.className = "mb-0";
          p.textContent = idRegistrado
            ? `${mensajeExito} ID asignado: ${idRegistrado}.`
            : mensajeExito;
          modalMessage.append(p);
        }

        modal?.show();
      } else {
        mostrarAlerta(
          "danger",
          result.message || `No se pudo registrar la incidencia (HTTP ${response.status}).`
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

  cargarDispositivosSiFaltan();
});
