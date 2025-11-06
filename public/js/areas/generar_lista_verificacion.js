

// Manejo del menú, activación y búsqueda.
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("btn-hamburger");
    const menuItems = document.querySelectorAll("#menu .menu-item");
    const btnSearch = document.getElementById("btn-search");
    const searchInput = document.getElementById("search-input");
    const searchModal = document.getElementById("searchModal")
        ? new bootstrap.Modal(document.getElementById("searchModal"))
        : null;
    const searchResultText = document.getElementById("searchResultText");

    // 1) Menu active state
    menuItems.forEach((item) => {
        item.addEventListener("click", function () {
            menuItems.forEach((i) => i.classList.remove("active"));
            this.classList.add("active");
        });
    });

    // 2) Botón hamburger
    if (hamburger) {
        hamburger.addEventListener("click", function () {
            sidebar.classList.toggle("mobile-open");
        });
    }

    // 3) Click fuera del sidebar
    document.addEventListener("click", function (e) {
        const target = e.target;
        const isClickInsideSidebar =
            sidebar.contains(target) ||
            (hamburger && hamburger.contains(target));
        if (window.innerWidth <= 767 && !isClickInsideSidebar) {
            sidebar.classList.remove("mobile-open");
        }
    });

    // 4) Búsqueda
    if (btnSearch) {
        btnSearch.addEventListener("click", function () {
            const query = searchInput ? searchInput.value.trim() : "";
            if (searchResultText) {
                searchResultText.textContent = !query
                    ? "Escribe algo para buscar."
                    : `Buscando: "${query}"`;
            }
            if (searchModal) searchModal.show();
        });
    }

    // 5) Soporte touch
    let touchStartX = 0;
    sidebar.addEventListener("touchstart", (e) => {
        touchStartX = e.touches[0].clientX;
    });

    // 6) Expandir/cerrar sidebar hover
    sidebar.addEventListener("mouseenter", () => {
        if (window.innerWidth > 767) sidebar.classList.add("expanded");
    });
    sidebar.addEventListener("mouseleave", () => {
        if (window.innerWidth > 767) sidebar.classList.remove("expanded");
    });

    // 7) Ajustes al redimensionar
    window.addEventListener("resize", () => {
        if (window.innerWidth > 767) {
            sidebar.classList.remove("mobile-open");
        }
    });
});

//TERMINA CODIGO PARA MENU----------------------------------------------------------------------------------------------

document.addEventListener("DOMContentLoaded", () => {
  const table = document.getElementById("verificacionTable").querySelector("tbody");
  const addRowBtn = document.getElementById("addRow");

  let rowCount = 1;

  // Añadir nueva fila
  addRowBtn.addEventListener("click", () => {
    const newRow = document.createElement("tr");

    newRow.innerHTML = `
      <td><input type="text" class="form-control" placeholder="Escribir..."></td>
      <td><input type="text" class="form-control" placeholder="Escribir..."></td>
      <td><input type="date" class="form-control"></td>
      <td>
        <div class="btn-group" role="group">
          <input type="radio" class="btn-check" name="atendido${rowCount}" id="si${rowCount}">
          <label class="btn btn-outline-success btn-sm" for="si${rowCount}">Sí</label>
          <input type="radio" class="btn-check" name="atendido${rowCount}" id="no${rowCount}">
          <label class="btn btn-outline-danger btn-sm" for="no${rowCount}">No</label>
        </div>
      </td>
      <td>
        <button class="btn btn-danger btn-sm removeRow"><i class="bi bi-trash"></i></button>
      </td>
    `;

    table.appendChild(newRow);
    rowCount++;
  });

  // Eliminar fila
  table.addEventListener("click", (e) => {
    if (e.target.closest(".removeRow")) {
      e.target.closest("tr").remove();
    }
  });

  // Botón guardar (demo)
  document.getElementById("guardar").addEventListener("click", () => {
    alert("Formulario preparado para guardar en base de datos (función aún no implementada).");
  });
});
