document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("formAgregarDispositivo");
  if (!form) return;

  const modalElement = document.getElementById("resultadoRegistro");
  const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
  const modalTitle = document.getElementById("resultadoRegistroTitulo");
  const modalMessage = document.getElementById("resultadoRegistroMensaje");
  const submitButton = form.querySelector('button[type="submit"]');
  const typeSelector = form.querySelector(".type-selector-grid");
  const typeError = document.getElementById("dis_tipoError");
  const description = document.getElementById("dis_obs");
  const characterCount = document.getElementById("contadorCaracteres");
  const imageInput = document.getElementById("inputImagen");
  const imagePreview = document.getElementById("previewImagen");
  const imagePlaceholder = document.getElementById("placeholderImagen");
  let redirectAfterModal = false;
  let previewUrl = null;

  const ipv4Pattern =
    /^(?:(?:25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)\.){3}(?:25[0-5]|2[0-4]\d|1\d\d|[1-9]?\d)$/;

  function setInvalid(input, message) {
    input.classList.add("is-invalid");
    input.setAttribute("aria-invalid", "true");
    const feedback = document.getElementById(`${input.id}Error`);
    if (feedback && message) feedback.textContent = message;
  }

  function clearInvalid(input) {
    input.classList.remove("is-invalid");
    input.removeAttribute("aria-invalid");
  }

  function showResult(title, message, errors, success) {
    modalTitle.textContent = title;
    modalMessage.replaceChildren();
    const summary = document.createElement("p");
    summary.className = "mb-0";
    summary.textContent = message;
    modalMessage.append(summary);

    if (errors && typeof errors === "object") {
      const entries = Object.entries(errors);
      if (entries.length) {
        const list = document.createElement("ul");
        list.className = "mb-0 mt-3";
        entries.forEach(([field, reason]) => {
          const item = document.createElement("li");
          item.textContent = `${field}: ${reason}`;
          list.append(item);
        });
        modalMessage.append(list);
      }
    }

    redirectAfterModal = success;
    modal.show();
  }

  function validateForm() {
    let isValid = true;
    const requiredFields = ["dis_nombre", "dis_ip", "dis_ubi"];

    requiredFields.forEach((id) => {
      const input = document.getElementById(id);
      const value = input.value.trim();
      if (!value) {
        setInvalid(input, "Este campo es obligatorio.");
        isValid = false;
      } else {
        clearInvalid(input);
      }
    });

    const ipInput = document.getElementById("dis_ip");
    if (ipInput.value.trim() && !ipv4Pattern.test(ipInput.value.trim())) {
      setInvalid(ipInput, "Ingresa una dirección IPv4 válida.");
      isValid = false;
    }

    const selectedType = form.querySelector('input[name="dis_tipo"]:checked');
    typeSelector.classList.toggle("is-invalid", !selectedType);
    typeSelector.setAttribute("aria-invalid", String(!selectedType));
    typeError.hidden = Boolean(selectedType);
    if (!selectedType) isValid = false;

    return isValid;
  }

  ["dis_nombre", "dis_ip", "dis_ubi"].forEach((id) => {
    const input = document.getElementById(id);
    input.addEventListener("input", () => clearInvalid(input));
  });

  form.querySelectorAll('input[name="dis_tipo"]').forEach((input) => {
    input.addEventListener("change", () => {
      typeSelector.classList.remove("is-invalid");
      typeSelector.setAttribute("aria-invalid", "false");
      typeError.hidden = true;
    });
  });

  if (description && characterCount) {
    const updateCharacterCount = () => {
      characterCount.textContent = String(description.value.length);
    };
    description.addEventListener("input", updateCharacterCount);
    updateCharacterCount();
  }

  function previewImage(file) {
    if (!file) return;
    if (!["image/jpeg", "image/png"].includes(file.type) || file.size > 5 * 1024 * 1024) {
      imageInput.value = "";
      showResult(
        "Imagen no válida",
        "Selecciona un archivo JPG o PNG de máximo 5 MB.",
        null,
        false,
      );
      return;
    }

    if (previewUrl) URL.revokeObjectURL(previewUrl);
    previewUrl = URL.createObjectURL(file);
    imagePreview.src = previewUrl;
    imagePreview.style.display = "block";
    imagePlaceholder.style.display = "none";
  }

  document.getElementById("btnSeleccionarImg").addEventListener("click", () => {
    imageInput.click();
  });
  imageInput.addEventListener("change", () => previewImage(imageInput.files[0]));

  const dropzone = document.getElementById("dropzoneImagen");
  dropzone.addEventListener("dragover", (event) => event.preventDefault());
  dropzone.addEventListener("drop", (event) => {
    event.preventDefault();
    previewImage(event.dataTransfer.files[0]);
  });

  modalElement.addEventListener("hidden.bs.modal", () => {
    if (redirectAfterModal) {
      window.location.assign(form.dataset.listUrl);
    }
  });

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    if (!validateForm()) {
      const firstInvalid = form.querySelector(".is-invalid");
      firstInvalid?.scrollIntoView({ behavior: "smooth", block: "center" });
      return;
    }

    const payload = {
      dis_nombre: document.getElementById("dis_nombre").value.trim(),
      dis_tipo: form.querySelector('input[name="dis_tipo"]:checked').value,
      dis_ip: document.getElementById("dis_ip").value.trim(),
      dis_ubi: document.getElementById("dis_ubi").value.trim(),
      dis_obs: description.value.trim() || null,
      dis_img: document.getElementById("rutaImagen").value.trim() || null,
      dis_mac: null,
      dis_sisop: null,
      dis_stat: "2",
    };

    submitButton.disabled = true;
    submitButton.textContent = "Guardando...";

    try {
      const response = await fetch(form.dataset.apiUrl, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload),
      });

      let result;
      try {
        result = await response.json();
      } catch {
        result = { message: "El servidor devolvió una respuesta no válida." };
      }

      if (response.status === 201 && result.success) {
        showResult(
          "Dispositivo registrado",
          result.message || "El dispositivo se registró correctamente.",
          null,
          true,
        );
      } else {
        showResult(
          "No se pudo registrar el dispositivo",
          result.message || `La solicitud terminó con el código HTTP ${response.status}.`,
          result.errors,
          false,
        );

        const serverErrors = result.errors || {};
        ["dis_nombre", "dis_ip", "dis_ubi"].forEach((field) => {
          if (serverErrors[field]) {
            setInvalid(document.getElementById(field), serverErrors[field]);
          }
        });
        if (serverErrors.dis_tipo) {
          typeSelector.classList.add("is-invalid");
          typeSelector.setAttribute("aria-invalid", "true");
          typeError.hidden = false;
          typeError.textContent = serverErrors.dis_tipo;
        }
      }
    } catch {
      showResult(
        "Error de conexión",
        "No fue posible comunicarse con el servidor. Verifica tu conexión e inténtalo nuevamente.",
        null,
        false,
      );
    } finally {
      submitButton.disabled = false;
      submitButton.textContent = "Guardar dispositivo";
    }
  });
});
