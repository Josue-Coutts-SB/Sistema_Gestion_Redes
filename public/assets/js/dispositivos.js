document.addEventListener("DOMContentLoaded", async () => {
  const container = document.getElementById("registeredDevices");
  const status = document.getElementById("registeredDevicesStatus");
  const apiUrl = document.querySelector("main[data-api-url]")?.dataset.apiUrl;
  if (!container || !status || !apiUrl) return;

  const typeNames = {
    PC: "Computadora",
    SW: "Switch",
    LA: "Laptop",
    RO: "Router",
    AP: "Punto de acceso",
  };

  function addText(parent, tag, className, text) {
    const element = document.createElement(tag);
    element.className = className;
    element.textContent = text;
    parent.append(element);
    return element;
  }

  function renderDevice(device) {
    const column = document.createElement("div");
    column.className = "col-12 col-md-6 col-lg-4 device-card";
    column.dataset.id = device.dis_id;

    const card = document.createElement("article");
    card.className = "card h-100 border-0 shadow-sm rounded-4 p-3";
    const header = document.createElement("div");
    header.className = "d-flex align-items-center gap-3 mb-3";
    const icon = document.createElement("div");
    icon.className =
      "rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0";
    icon.style.width = "40px";
    icon.style.height = "40px";
    const iconGlyph = document.createElement("i");
    iconGlyph.className = "fa-solid fa-network-wired";
    iconGlyph.setAttribute("aria-hidden", "true");
    icon.append(iconGlyph);

    const details = document.createElement("div");
    addText(details, "h3", "h6 fw-bold mb-1 device-name", device.dis_nombre || "Sin nombre");
    addText(details, "small", "text-muted d-block", device.dis_ip || "");
    addText(
      details,
      "small",
      "text-primary fw-medium",
      `${typeNames[device.dis_tipo] || device.dis_tipo || "Dispositivo"} · ${device.dis_ubi || "Sin ubicación"}`,
    );
    header.append(icon, details);
    card.append(header);

    if (device.dis_obs) {
      addText(card, "p", "text-muted small flex-grow-1 mb-3", device.dis_obs);
    } else {
      addText(card, "p", "text-muted small flex-grow-1 mb-3", "Sin descripción.");
    }

    const footer = document.createElement("div");
    footer.className = "pt-2 border-top";
    addText(
      footer,
      "span",
      "text-warning small fw-semibold",
      `ID ${device.dis_id} · Sin comprobar`,
    );
    card.append(footer);
    column.append(card);
    container.append(column);
  }

  try {
    const response = await fetch(apiUrl, {
      headers: { Accept: "application/json" },
    });
    const result = await response.json();

    if (!response.ok || result.success !== true || !Array.isArray(result.data)) {
      throw new Error(result.message || "La API no pudo cargar los dispositivos.");
    }

    status.remove();
    if (result.data.length === 0) {
      addText(container, "p", "text-secondary small mb-0", "Todavía no hay dispositivos registrados.");
      return;
    }

    result.data.forEach(renderDevice);
  } catch (error) {
    status.className = "alert alert-warning mb-0";
    status.textContent =
      error instanceof Error
        ? `No fue posible cargar los dispositivos registrados: ${error.message}`
        : "No fue posible cargar los dispositivos registrados.";
  }
});
