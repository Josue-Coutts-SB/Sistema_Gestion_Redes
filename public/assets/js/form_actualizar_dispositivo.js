document.addEventListener("DOMContentLoaded", () => {
  const page = document.getElementById("paginaActualizarDispositivo");
  const form = document.getElementById("formActualizarDispositivo");
  if (!page || !form) return;

  const apiUrl = page.dataset.apiUrl;
  const deviceId = page.dataset.deviceId;
  const listUrl = page.dataset.listUrl;
  const alert = document.getElementById("errorActualizarDispositivo");
  const saveButton = document.getElementById("btnGuardarCambios");
  const resultModalElement = document.getElementById("modalResultadoActualizacion");
  const resultModal = bootstrap.Modal.getOrCreateInstance(resultModalElement);
  const discardModalElement = document.getElementById("modalDescartarCambios");
  const discardModal = bootstrap.Modal.getOrCreateInstance(discardModalElement);
  let device = null;
  let initialState = "";
  let saved = false;

  const showError = (message) => {
    alert.textContent = message;
    alert.classList.remove("d-none");
  };

  const getFormState = () =>
    JSON.stringify(
      ["dis_nombre", "dis_ip", "dis_mac", "dis_sisop", "dis_obs", "dis_ubi", "dis_img"].map((name) => [
        name,
        form.elements.namedItem(name)?.value ?? "",
      ]),
    );

  const isValidIpv4 = (value) => {
    const parts = value.split(".");
    return (
      parts.length === 4 &&
      parts.every((part) => /^\d{1,3}$/.test(part) && Number(part) <= 255)
    );
  };

  const canonicalType = (value) => {
    const key = String(value ?? "").trim().toUpperCase().replaceAll("_", " ");
    const aliases = {
      ROUTER: "RO",
      SWITCH: "SW",
      LAPTOP: "LA",
      COMPUTADORA: "PC",
      "PUNTO DE ACCESO": "AP",
    };
    return aliases[key] || key;
  };

  const showDeviceState = (value) => {
    const state = String(value ?? "").trim().toLowerCase();
    const labels = {
      conectado: "Conectado",
      en_linea: "Conectado",
      fuera_de_linea: "Desconectado",
      desconectado: "Desconectado",
      advertencia: "Advertencia",
      desconocido: "Sin comprobar",
      "1": "Conectado",
      "0": "Desconectado",
      "2": "Sin comprobar",
    };
    const text = document.querySelector("#estadoActual strong");
    if (text) text.textContent = labels[state] || state || "Sin comprobar";
  };

  const loadDevice = async () => {
    saveButton.disabled = true;
    try {
      const response = await fetch(
        `${apiUrl}/${encodeURIComponent(deviceId)}`,
        { headers: { Accept: "application/json" } },
      );
      const payload = await response.json();
      if (!response.ok || !payload.success || !payload.data) {
        throw new Error(payload.message || "No fue posible cargar el dispositivo.");
      }

      device = payload.data;
      form.elements.namedItem("dis_id").value = device.dis_id ?? "";
      form.elements.namedItem("dis_feing").value = device.dis_feing ?? "";
      form.elements.namedItem("dis_nombre").value = device.dis_nombre ?? "";
      form.elements.namedItem("dis_ip").value = device.dis_ip ?? "";
      form.elements.namedItem("dis_mac").value = device.dis_mac ?? "";
      form.elements.namedItem("dis_sisop").value = device.dis_sisop ?? "";
      form.elements.namedItem("dis_obs").value = device.dis_obs ?? "";
      form.elements.namedItem("dis_ubi").value = device.dis_ubi ?? "";
      form.elements.namedItem("dis_img").value = device.dis_img ?? "";

      const tipo = device.dis_tipo ?? "";
      const tipoCode = canonicalType(tipo);
      const tipoRadio = Array.from(
        form.querySelectorAll('input[name="tipoVisual"]'),
      ).find((input) => input.value === tipoCode);
      if (tipoRadio) tipoRadio.checked = true;
      document.getElementById("tipoActualTexto").textContent =
        `Tipo actual: ${tipo || "Sin especificar"}. No se puede modificar.`;
      showDeviceState(device.dis_stat);

      initialState = getFormState();
      saveButton.disabled = false;
    } catch (error) {
      showError(error.message || "No fue posible cargar el dispositivo.");
    }
  };

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    alert.classList.add("d-none");
    form.classList.add("was-validated");

    const ipInput = form.elements.namedItem("dis_ip");
    ipInput.setCustomValidity(
      isValidIpv4(ipInput.value.trim()) ? "" : "Ingresa una dirección IPv4 válida.",
    );
    if (!form.checkValidity()) {
      form.querySelector(":invalid")?.focus();
      return;
    }

    const mac = form.elements.namedItem("dis_mac").value.trim();
    if (mac && !/^([0-9a-f]{2}[:-]){5}[0-9a-f]{2}$/i.test(mac)) {
      showError("La dirección MAC debe tener el formato AA:BB:CC:DD:EE:FF.");
      return;
    }

    const data = {
      dis_id: device.dis_id,
      dis_feing: device.dis_feing,
      dis_tipo: device.dis_tipo,
      dis_nombre: form.elements.namedItem("dis_nombre").value.trim(),
      dis_ip: ipInput.value.trim(),
      dis_mac: mac,
      dis_sisop: form.elements.namedItem("dis_sisop").value.trim() || null,
      dis_obs: form.elements.namedItem("dis_obs").value.trim() || null,
      dis_ubi: form.elements.namedItem("dis_ubi").value.trim(),
      dis_img: form.elements.namedItem("dis_img").value.trim() || null,
      dis_stat: device.dis_stat,
    };

    saveButton.disabled = true;
    saveButton.textContent = "Guardando...";
    try {
      const response = await fetch(`${apiUrl}/${encodeURIComponent(deviceId)}`, {
        method: "PUT",
        headers: {
          Accept: "application/json",
          "Content-Type": "application/json",
        },
        body: JSON.stringify(data),
      });
      const payload = await response.json();
      if (!response.ok || !payload.success) {
        const details = Object.values(payload.errors || {})
          .flat()
          .join(" ");
        throw new Error(details || payload.message || "No fue posible guardar los cambios.");
      }

      saved = true;
      document.getElementById("mensajeResultadoActualizacion").textContent =
        payload.message || "El dispositivo se actualizó correctamente.";
      resultModal.show();
    } catch (error) {
      showError(error.message || "No fue posible guardar los cambios.");
    } finally {
      saveButton.disabled = false;
      saveButton.textContent = "Guardar cambios";
    }
  });

  form.elements.namedItem("dis_ip").addEventListener("input", (event) => {
    event.target.setCustomValidity("");
  });

  document.querySelector("[data-cancel-device-form]")?.addEventListener("click", (event) => {
    if (!initialState || getFormState() === initialState) return;
    event.preventDefault();
    discardModal.show();
  });

  resultModalElement.addEventListener("hidden.bs.modal", () => {
    if (saved) window.location.assign(listUrl);
  });

  window.addEventListener("beforeunload", (event) => {
    if (!saved && initialState && getFormState() !== initialState) {
      event.preventDefault();
      event.returnValue = "";
    }
  });

  loadDevice();
});
