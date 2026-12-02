/**
 * Funciones de utilidad comunes para la interfaz web y consumo de la API REST
 */

function escapeHtml(str) {
  if (str === null || str === undefined) return "";
  return String(str)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

/**
 * Ejecuta fetch esperando JSON válido y lanza un error legible si recibe HTML o fallo HTTP.
 */
async function fetchJsonSeguro(url, opciones = {}) {
  const respuesta = await fetch(url, opciones);
  const contentType = respuesta.headers.get("content-type") || "";
  if (!contentType.includes("application/json")) {
    throw new Error(`La URL ${url} no devolvió JSON (HTTP ${respuesta.status}).`);
  }
  const json = await respuesta.json();
  if (!respuesta.ok || !json.success) {
    throw new Error(json.message || "Error en la solicitud a la API.");
  }
  return json;
}

/**
 * Consulta un recurso REST (/api/<recurso><sufijo>) con respaldo automático a localhost:8000.
 */
async function solicitarApi(recurso, assetRoot = "/assets", sufijo = "", opciones = {}) {
  const basePublic = String(assetRoot || "/assets").replace(/\/assets\/?$/, "");
  const urlPrincipal = `${basePublic}/api/${recurso}${sufijo}`;
  try {
    return await fetchJsonSeguro(urlPrincipal, opciones);
  } catch (errPrincipal) {
    if (window.location.port !== "8000") {
      return await fetchJsonSeguro(`http://localhost:8000/api/${recurso}${sufijo}`, opciones);
    }
    throw errPrincipal;
  }
}

function badgeEstado(estado) {
  switch (estado) {
    case "en_linea":
      return '<span class="badge bg-success"><i class="bi bi-circle-fill me-1 small"></i> En Línea</span>';
    case "fuera_de_linea":
      return '<span class="badge bg-danger"><i class="bi bi-circle-fill me-1 small"></i> Fuera de Línea</span>';
    case "advertencia":
      return '<span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle-fill me-1 small"></i> Advertencia</span>';
    default:
      return '<span class="badge bg-secondary"><i class="bi bi-question-circle me-1 small"></i> Desconocido</span>';
  }
}

function badgeGravedadClass(gravedad) {
  switch (gravedad) {
    case "critica":
      return "bg-danger";
    case "alta":
      return "bg-warning text-dark";
    case "media":
      return "bg-primary";
    case "baja":
      return "bg-secondary";
    default:
      return "bg-light text-dark";
  }
}

function badgeEstadoIncidencia(estado) {
  switch (estado) {
    case "abierta":
      return '<span class="badge bg-danger">Abierta</span>';
    case "en_proceso":
      return '<span class="badge bg-warning text-dark">En Proceso</span>';
    case "resuelta":
      return '<span class="badge bg-success">Resuelta</span>';
    default:
      return `<span class="badge bg-secondary">${estado}</span>`;
  }
}

// Verificación automática de salud de la API
document.addEventListener("DOMContentLoaded", async () => {
  const healthBadge = document.getElementById("apiHealthBadge");
  if (!healthBadge) return;

  try {
    const basePath = window.APP_BASE_PATH || "";
    const res = await fetch(`${basePath}/api/health`);
    const data = await res.json();

    if (data.status === "online" && data.database && data.database.connected) {
      healthBadge.className = "badge bg-success";
      healthBadge.innerHTML = `<i class="bi bi-check-circle me-1"></i> API y DB Conectada`;
    } else {
      healthBadge.className = "badge bg-warning text-dark";
      healthBadge.innerHTML = `<i class="bi bi-exclamation-triangle me-1"></i> DB Desconectada`;
      healthBadge.title =
        data.database?.message || "Revise credenciales en .env";
    }
  } catch (e) {
    healthBadge.className = "badge bg-danger";
    healthBadge.innerHTML = `<i class="bi bi-x-circle me-1"></i> API Inalcanzable`;
  }
});

const deviceTypeStyles = {
    router: { icon: 'bi-router-fill', className: 'router' },
    switch: { icon: 'bi-hdd-network-fill', className: 'switch' },
    access_point: { icon: 'bi-wifi', className: 'access-point' },
    servidor: { icon: 'bi-server', className: 'computer' },
    computadora: { icon: 'bi-pc-display', className: 'computer' },
    otro: { icon: 'bi-hdd-network', className: 'other' }
};

const deviceStateLabels = {
    en_linea: { label: 'Conectado', className: 'online' },
    fuera_de_linea: { label: 'Desconectado', className: 'offline' },
    advertencia: { label: 'Advertencia', className: 'warning' },
    desconocido: { label: 'Sin comprobar', className: 'unknown' }
};

function getDeviceTypeStyle(type) {
    const key = String(type || 'otro').toLowerCase().replaceAll(' ', '_');
    return deviceTypeStyles[key] || deviceTypeStyles.otro;
}

function renderDeviceCard(device) {
    const typeStyle = getDeviceTypeStyle(device.tipo);
    const state = deviceStateLabels[device.estado] || deviceStateLabels.desconocido;
    const name = escapeHtml(device.nombre || 'Dispositivo sin nombre');
    const ip = escapeHtml(device.ip || 'IP no disponible');
    const location = escapeHtml(device.ubicacion || 'Ubicación no especificada');
    const id = Number(device.id);
    const idText = escapeHtml(id);

    return `
        <article class="device-card">
            <div class="device-card__top">
                <div class="device-card__identity">
                    <span class="device-card__icon device-card__icon--${typeStyle.className}">
                        <i class="bi ${typeStyle.icon}" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <h2 class="device-card__name" title="${name}">${name}</h2>
                        <p class="device-card__ip">${ip}</p>
                    </div>
                </div>
                <span class="device-card__status device-card__status--${state.className}">${state.label}</span>
            </div>
            <div class="device-card__visual" aria-hidden="true">
                <i class="bi ${typeStyle.icon}"></i>
            </div>
            <div class="device-card__details">
                <span class="device-card__location" title="${location}">${location}</span>
                <span>ID ${idText}</span>
            </div>
            <div class="device-card__actions">
                <a class="device-card__action device-card__action--edit"
                   href="/dispositivos/${id}/editar"
                   aria-label="Editar ${name}"
                   title="Editar dispositivo">
                    <i class="bi bi-pencil-fill" aria-hidden="true"></i>
                </a>
                <button class="device-card__action device-card__action--delete"
                        type="button"
                        data-delete-device
                        data-device-id="${id}"
                        data-device-name="${name}"
                        aria-label="Eliminar ${name}"
                        title="Eliminar dispositivo">
                    <i class="bi bi-trash-fill" aria-hidden="true"></i>
                </button>
            </div>
        </article>
    `;
}

function showDeviceAlert(element, message, type = 'danger') {
    if (!element) return;
    element.className = `alert alert-${type} page-alert`;
    element.textContent = message;
}

function hideDeviceAlert(element) {
    if (!element) return;
    element.classList.add('d-none');
}

function initDeviceList() {
    const page = document.querySelector('[data-device-list]');
    if (!page) return;

    const grid = document.getElementById('deviceCardGrid');
    const count = document.getElementById('deviceCount');
    const search = document.getElementById('deviceSearch');
    const alert = document.getElementById('deviceListAlert');
    const deleteAlert = document.getElementById('deleteDeviceAlert');
    const deleteModalElement = document.getElementById('deleteDeviceModal');
    const resultModalElement = document.getElementById('deviceResultModal');
    const confirmDeleteButton = document.getElementById('confirmDeleteDevice');
    const deleteModal = window.bootstrap?.Modal.getOrCreateInstance(deleteModalElement);
    const resultModal = window.bootstrap?.Modal.getOrCreateInstance(resultModalElement);
    let devices = [];
    let selectedDevice = null;

    const render = () => {
        const query = (search?.value || '').trim().toLocaleLowerCase();
        const filtered = devices.filter((device) => {
            const searchable = [device.nombre, device.ip, device.tipo, device.ubicacion]
                .filter(Boolean)
                .join(' ')
                .toLocaleLowerCase();
            return searchable.includes(query);
        });

        count.textContent = `${filtered.length} ${filtered.length === 1 ? 'dispositivo' : 'dispositivos'}`;
        if (!filtered.length) {
            grid.innerHTML = `
                <div class="device-empty">
                    <i class="bi bi-hdd-network" aria-hidden="true"></i>
                    ${query ? 'No encontramos dispositivos con esa búsqueda.' : 'Todavía no hay dispositivos registrados.'}
                </div>`;
            return;
        }

        grid.innerHTML = filtered.map(renderDeviceCard).join('');
};

    const loadDevices = async () => {
        try {
            const response = await fetch('/api/dispositivos', {
                headers: { Accept: 'application/json' }
            });
            const payload = await response.json();
            if (!response.ok || !payload.success || !Array.isArray(payload.data)) {
                throw new Error(payload.message || 'No fue posible cargar los dispositivos.');
            }
            devices = payload.data;
            hideDeviceAlert(alert);
            render();
        } catch (error) {
            count.textContent = 'No se pudo cargar la lista';
            grid.innerHTML = `
                <div class="device-empty">
                    <i class="bi bi-cloud-slash" aria-hidden="true"></i>
                    ${escapeHtml(error.message || 'No fue posible conectar con la API.')}
                </div>`;
            showDeviceAlert(alert, error.message || 'No fue posible conectar con la API.');
        }
    };

    search?.addEventListener('input', render);
    grid.addEventListener('click', (event) => {
        const button = event.target.closest('[data-delete-device]');
        if (!button) return;

        selectedDevice = {
            id: Number(button.dataset.deviceId),
            name: button.dataset.deviceName || 'este dispositivo'
        };
        document.getElementById('deleteDeviceName').textContent = selectedDevice.name;
        hideDeviceAlert(alert);
        hideDeviceAlert(deleteAlert);
        deleteModal?.show();
    });

    confirmDeleteButton?.addEventListener('click', async () => {
        if (!selectedDevice) return;

        confirmDeleteButton.disabled = true;
        confirmDeleteButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1" aria-hidden="true"></span> Eliminando...';
        try {
            const response = await fetch(`/api/dispositivos/${selectedDevice.id}`, {
                method: 'DELETE',
                headers: { Accept: 'application/json' }
            });
            const payload = await response.json();
            if (!response.ok || !payload.success) {
                throw new Error(payload.message || 'No fue posible eliminar el dispositivo.');
            }

            const deletedName = selectedDevice.name;
            devices = devices.filter((device) => Number(device.id) !== selectedDevice.id);
            render();
            deleteModal?.hide();
            document.getElementById('deviceResultTitle').textContent = 'Dispositivo eliminado';
            document.getElementById('deviceResultMessage').textContent =
                payload.data?.mensaje || `${deletedName} se eliminó correctamente.`;
            resultModal?.show();
            selectedDevice = null;
        } catch (error) {
            showDeviceAlert(deleteAlert, error.message || 'No fue posible eliminar el dispositivo.');
        } finally {
            confirmDeleteButton.disabled = false;
            confirmDeleteButton.textContent = 'Eliminar dispositivo';
        }
    });

    loadDevices();
}

function isValidIpAddress(value) {
    if (value.includes(':')) {
        try {
            new URL(`http://[${value}]/`);
            return true;
        } catch {
            return false;
        }
    }

    const parts = value.split('.');
    return parts.length === 4 && parts.every((part) => {
        if (!/^\d{1,3}$/.test(part)) return false;
        const number = Number(part);
        return number >= 0 && number <= 255;
    });
}

function initDeviceForm() {
    const page = document.querySelector('[data-device-form]');
    const form = document.getElementById('deviceForm');
    if (!page || !form) return;

    const mode = page.dataset.mode;
    const deviceId = Number(page.dataset.deviceId || 0);
    const alert = document.getElementById('deviceFormAlert');
    const saveButton = document.getElementById('saveDeviceButton');
    const resultModalElement = document.getElementById('deviceFormResultModal');
    const resultModal = window.bootstrap?.Modal.getOrCreateInstance(resultModalElement);
    const discardModalElement = document.getElementById('discardDeviceModal');
    const discardModal = window.bootstrap?.Modal.getOrCreateInstance(discardModalElement);
    let originalFormState = '';
    let saved = false;

    const getFormState = () => JSON.stringify(
        Array.from(new FormData(form).entries()).sort(([left], [right]) => left.localeCompare(right))
    );

    const setValue = (name, value) => {
        const field = form.elements.namedItem(name);
        if (field) field.value = value ?? '';
    };

    const showFormError = (message) => showDeviceAlert(alert, message);

    const loadDevice = async () => {
        saveButton.disabled = true;
        try {
            const response = await fetch(`/api/dispositivos/${deviceId}`, {
                headers: { Accept: 'application/json' }
            });
            const payload = await response.json();
            if (!response.ok || !payload.success || !payload.data) {
                throw new Error(payload.message || 'No fue posible cargar los datos del dispositivo.');
            }

            const device = payload.data;
            setValue('id', device.id);
            setValue('created_at', device.created_at);
            setValue('nombre', device.nombre);
            setValue('ip', device.ip);
            setValue('tipo', device.tipo);
            setValue('mac', device.mac);
            setValue('ubicacion', device.ubicacion);
            setValue('estado', device.estado || 'desconocido');
            originalFormState = getFormState();
            saveButton.disabled = false;
        } catch (error) {
            showFormError(error.message || 'No fue posible cargar el dispositivo.');
        }
    };

    if (mode === 'edit') {
        loadDevice();
    } else {
        originalFormState = getFormState();
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        hideDeviceAlert(alert);
        form.classList.add('was-validated');

        const ipField = form.elements.namedItem('ip');
        ipField.setCustomValidity(isValidIpAddress(ipField.value.trim()) ? '' : 'Ingresa una dirección IP válida.');
        if (!form.checkValidity()) {
            form.querySelector(':invalid')?.focus();
            return;
        }

        const formData = new FormData(form);
        const data = {
            nombre: String(formData.get('nombre') || '').trim(),
            ip: String(formData.get('ip') || '').trim(),
            mac: String(formData.get('mac') || '').trim(),
            tipo: String(formData.get('tipo') || '').trim(),
            ubicacion: String(formData.get('ubicacion') || '').trim(),
            estado: String(formData.get('estado') || 'desconocido')
        };

        saveButton.disabled = true;
        saveButton.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span>Guardando...</span>';
        try {
            const response = await fetch(
                mode === 'edit' ? `/api/dispositivos/${deviceId}` : '/api/dispositivos',
                {
                    method: mode === 'edit' ? 'PUT' : 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                }
            );
            const payload = await response.json();
            if (!response.ok || !payload.success) {
                throw new Error(payload.message || 'No fue posible guardar el dispositivo.');
            }

            saved = true;
            document.getElementById('deviceFormResultTitle').textContent =
                mode === 'edit' ? 'Cambios guardados' : 'Dispositivo registrado';
            document.getElementById('deviceFormResultMessage').textContent =
                payload.data?.mensaje || (mode === 'edit'
                    ? 'El dispositivo se actualizó correctamente.'
                    : 'El dispositivo se registró correctamente.');
            resultModal?.show();
        } catch (error) {
            showFormError(error.message || 'No fue posible guardar el dispositivo.');
        } finally {
            saveButton.disabled = false;
            saveButton.innerHTML = `<i class="bi bi-check2" aria-hidden="true"></i><span>${mode === 'edit' ? 'Guardar cambios' : 'Registrar dispositivo'}</span>`;
        }
    });

    form.elements.namedItem('ip')?.addEventListener('input', (event) => {
        event.target.setCustomValidity('');
    });

    document.querySelector('[data-cancel-device-form]')?.addEventListener('click', () => {
        if (originalFormState && getFormState() !== originalFormState) {
            discardModal?.show();
            return;
        }
        window.location.assign('/dispositivos');
    });

    window.addEventListener('beforeunload', (event) => {
        if (!saved && originalFormState && getFormState() !== originalFormState) {
            event.preventDefault();
            event.returnValue = '';
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initDeviceList();
    initDeviceForm();
});
