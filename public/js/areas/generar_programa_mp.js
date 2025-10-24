// Manejo del menú, activación y búsqueda.
// Se asume que el HTML tiene los ids: sidebar, btn-hamburger, btn-search, search-input

document.addEventListener("DOMContentLoaded", function () {
  const sidebar = document.getElementById("sidebar");
  const hamburger = document.getElementById("btn-hamburger");
  const menuItems = document.querySelectorAll("#menu .menu-item");
  const btnSearch = document.getElementById("btn-search");
  const searchInput = document.getElementById("search-input");
  const searchModal = new bootstrap.Modal(
    document.getElementById("searchModal")
  );
  const searchResultText = document.getElementById("searchResultText");

  // Selecciona el área de contenido donde se quiere buscar
  const contentArea = document.querySelector(".placeholder-area");

  // 1) Menu active state: al hacer click resalta la opción
  menuItems.forEach((item) => {
    item.addEventListener("click", function () {
      menuItems.forEach((i) => i.classList.remove("active"));
      this.classList.add("active");

      const name = this.getAttribute("data-name");
      const contentTitle = document.querySelector(".placeholder-area h3");
      if (contentTitle) contentTitle.textContent = `Vista: ${name}`;
    });
  });

  // 2) Botón hamburger (móvil): abrir/cerrar sidebar
  hamburger.addEventListener("click", function () {
    sidebar.classList.toggle("mobile-open");
  });

  // 3) Si el usuario hace click fuera del sidebar en móvil, cerrarlo
  document.addEventListener("click", function (e) {
    const target = e.target;
    const isClickInsideSidebar =
      sidebar.contains(target) || hamburger.contains(target);
    if (window.innerWidth <= 767 && !isClickInsideSidebar) {
      sidebar.classList.remove("mobile-open");
    }
  });

  // 4) Búsqueda con botón: abre modal con lo que escribió
  btnSearch.addEventListener("click", function () {
    const query = searchInput ? searchInput.value.trim() : "";

    if (!query) {
      searchResultText.textContent = "Escribe algo para buscar.";
    } else {
      searchResultText.textContent = `Buscando: "${query}" (conecta aquí tu lógica o API).`;
    }

    searchModal.show();
  });

// 4-b) 🔎 Búsqueda en tiempo real dentro del <main>
if (searchInput) {
  searchInput.addEventListener("input", function () {
    const query = this.value.trim();

    // Selecciona el área completa del main
    const mainContent = document.querySelector("main");
    if (!mainContent) return;

    // Restaurar contenido original
    const allTexts = mainContent.querySelectorAll("[data-original-text]");
    allTexts.forEach(el => {
      el.innerHTML = el.getAttribute("data-original-text");
    });

    if (!query) return;

    // Buscar en párrafos, encabezados, listas, etc. dentro de <main>
    const elements = mainContent.querySelectorAll("p, h1, h2, h3, h4, h5, h6, li, div");

    elements.forEach(el => {
      const text = el.textContent;
      if (!el.hasAttribute("data-original-text")) {
        el.setAttribute("data-original-text", el.innerHTML);
      }

      if (text.toLowerCase().includes(query.toLowerCase())) {
        const regex = new RegExp(`(${query})`, "gi");
        el.innerHTML = text.replace(regex, "<mark>$1</mark>");
      }
    });
  });
}

  // 5) Soporte touch en sidebar
  let touchStartX = 0;
  sidebar.addEventListener("touchstart", (e) => {
    touchStartX = e.touches[0].clientX;
  });

  // 6) Expandir/cerrar sidebar con hover en escritorio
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

document.addEventListener('DOMContentLoaded', function () {
  const tbody = document.querySelector('#progTable tbody');
  const addRowBtn = document.getElementById('addRowBtn');
  const guardarBtn = document.getElementById('guardarBtn');
  const resetBtn = document.getElementById('resetBtn');

  // 🔹 Renumerar columna No.
  function renumerar() {
    const rows = tbody.querySelectorAll('tr');
    rows.forEach((r, idx) => {
      const cellNo = r.querySelector('td:first-child');
      if (cellNo) cellNo.textContent = idx + 1;
    });
  }

  // 🔹 Añadir nueva fila
  addRowBtn.addEventListener('click', () => {
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
      <td data-label="No.">1</td>
      <td data-label="Servicio" class="text-start">
        <input type="text" class="form-control form-control-sm" placeholder="Describir servicio">
      </td>
      <td data-label="Tipo">
        <select class="form-select form-select-sm">
          <option value="">--</option>
          <option value="preventivo">Preventivo</option>
          <option value="correctivo">Correctivo</option>
          <option value="otro">Externo</option>
        </select>
      </td>
      <td data-label="E">
        <select class="form-select form-select-sm">
          <option value="P">P</option>
          <option value="R">R</option>
          <option value="O">O</option>
        </select>
      </td>
      <td data-label="Fecha">
        <input type="date" class="form-control form-control-sm">
      </td>
      <td data-label="Acciones">
        <div class="d-flex gap-1 justify-content-center">
          <button class="btn btn-sm btn-danger removeRow" title="Eliminar fila">
            <i class="bi bi-trash"></i>
          </button>
        </div>
      </td>
    `;

    tbody.appendChild(newRow);
    renumerar();
  });

  // 🔹 Eliminar fila
  tbody.addEventListener('click', function (e) {
    const rem = e.target.closest('.removeRow');
    if (rem) {
      const row = rem.closest('tr');
      row.remove();
      renumerar();
    }
  });

  // 🔹 Reset: vuelve al estado inicial
  resetBtn.addEventListener('click', () => {
    if (!confirm('¿Restablecer la tabla al estado inicial?')) return;
    tbody.innerHTML = '';
    addRowBtn.click(); // Añadir una fila limpia
  });

  // 🔹 Guardar: recopila datos
  guardarBtn.addEventListener('click', () => {
    const semestre = document.getElementById('semestre').value.trim();
    const anio = document.getElementById('anio').value.trim();
    const fechaElab = document.getElementById('fechaElab').value;
    const fechaAprob = document.getElementById('fechaAprob').value;
    const elaboro = document.getElementById('elaboro').value.trim();
    const aprobo = document.getElementById('aprobo').value.trim();

    const filas = [];
    tbody.querySelectorAll('tr').forEach(r => {
      const servicio = r.querySelector('td[data-label="Servicio"] input')?.value || '';
      const tipo = r.querySelector('td[data-label="Tipo"] select')?.value || '';
      const eVal = r.querySelector('td[data-label="E"] select')?.value || '';
      const fecha = r.querySelector('td[data-label="Fecha"] input')?.value || '';
      filas.push({ servicio, tipo, eVal, fecha });
    });

    const payload = { semestre, anio, fechaElab, fechaAprob, elaboro, aprobo, filas };
    console.log('Datos a guardar:', payload);

    // Simulación de guardado
    guardarBtn.classList.add('btn-success');
    guardarBtn.disabled = true;
    guardarBtn.innerHTML = '<i class="bi bi-check-lg me-2"></i> Guardado (simulado)';
    setTimeout(() => {
      guardarBtn.classList.remove('btn-success');
      guardarBtn.disabled = false;
      guardarBtn.innerHTML = '<i class="bi bi-save me-2"></i> Guardar';
      alert('Programa de mantenimiento guardado (simulación).');
    }, 900);
  });

  // 🔹 Inicializar con una fila
  if (!tbody.querySelector('tr')) addRowBtn.click();
});
