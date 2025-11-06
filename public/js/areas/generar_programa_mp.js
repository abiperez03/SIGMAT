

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
