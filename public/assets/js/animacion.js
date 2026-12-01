/**
 * Buscador en tiempo real, alertas SweetAlert2, menú lateral y animaciones
 */
document.addEventListener("DOMContentLoaded", () => {
  // 1. Buscador en tiempo real (filtra tarjetas de dispositivos y filas de tablas)
  const inputBuscar = document.querySelector(".search-input");
  const elementosFiltrables = document.querySelectorAll(
    ".device-card, tbody tr",
  );

  if (inputBuscar) {
    inputBuscar.addEventListener("input", (e) => {
      const texto = e.target.value.toLowerCase();
      elementosFiltrables.forEach((el) => {
        const contenido = el.textContent.toLowerCase();
        el.style.display = contenido.includes(texto) ? "" : "none";
      });
    });
  }

  // 2. Confirmación visual al eliminar con SweetAlert2
  const botonesEliminar = document.querySelectorAll(".btn-delete");

  if (botonesEliminar.length > 0) {
    botonesEliminar.forEach((btn) => {
      btn.addEventListener("click", () => {
        const tarjeta = btn.closest(".device-card");
        const fila = btn.closest("tr");
        const elemento = tarjeta || fila;

        const titulo =
          tarjeta?.querySelector(".device-name")?.textContent ||
          fila?.cells[1]?.textContent ||
          "este registro";

        Swal.fire({
          title: "¿Eliminar registro?",
          text: `Estás a punto de eliminar "${titulo.trim()}". Esta acción no se puede deshacer.`,
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#dc2626",
          cancelButtonColor: "#64748b",
          confirmButtonText: "Sí, eliminar",
          cancelButtonText: "Cancelar",
        }).then((result) => {
          if (result.isConfirmed && elemento) {
            elemento.style.transition =
              "opacity 0.2s ease, transform 0.2s ease";
            elemento.style.opacity = "0";
            elemento.style.transform = "scale(0.95)";
            setTimeout(() => elemento.remove(), 200);

            Swal.fire({
              title: "¡Eliminado!",
              text: "El registro ha sido quitado de la vista.",
              icon: "success",
              timer: 1400,
              showConfirmButton: false,
            });
          }
        });
      });
    });
  }

  // 3. Expandir / colapsar menú lateral
  const btnSidebar = document.querySelector(".btn-toggle-sidebar");
  const sidebar = document.querySelector(".sidebar");
  if (btnSidebar && sidebar) {
    btnSidebar.addEventListener("click", () =>
      sidebar.classList.toggle("expanded"),
    );
  }

  // 4. Entrada suave del contenido principal
  const mainContent = document.querySelector("main");
  if (mainContent) {
    mainContent.style.opacity = "0";
    mainContent.style.transform = "translateY(10px)";
    mainContent.style.transition = "opacity 0.35s ease, transform 0.35s ease";

    requestAnimationFrame(() => {
      mainContent.style.opacity = "1";
      mainContent.style.transform = "translateY(0)";
    });
  }

  // 5. Aparición escalonada para tarjetas y filas de tablas
  const elementosAnimados = document.querySelectorAll(
    ".device-card, .card, tbody tr",
  );
  elementosAnimados.forEach((el, index) => {
    el.style.opacity = "0";
    el.style.transform = "translateY(14px)";
    el.style.transition =
      "opacity 0.4s ease, transform 0.4s ease, box-shadow 0.25s ease";

    const delay = Math.min(index * 55, 400);
    setTimeout(() => {
      el.style.opacity = "1";
      el.style.transform = "translateY(0)";
    }, delay);
  });

  // 6. Efecto de elevación en tarjetas al pasar el cursor
  const tarjetasHover = document.querySelectorAll(
    ".device-card .card, .card-hover",
  );
  tarjetasHover.forEach((card) => {
    card.addEventListener("mouseenter", () => {
      card.style.transform = "translateY(-4px)";
      card.style.boxShadow = "0 10px 20px rgba(14, 22, 40, 0.08)";
    });

    card.addEventListener("mouseleave", () => {
      card.style.transform = "translateY(0)";
      card.style.boxShadow = "";
    });
  });
});
