console.log("✅ Script inicio.js cargado correctamente");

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

//---------------------------------------------------------------------------------------------------------------

//TERMINA CODIGO PARA MENU----------------------------------------------------------------------------------------------

// ===== Datos simulados de reportes =====
const reportsData = [
  { period: "Enero - Junio 2025", type: "Correctivo", area: "Cómputo", title: "REPORTE ENE-JUN 2025 CÓMPUTO CORRECTIVO" },
  { period: "Enero - Junio 2025", type: "Preventivo", area: "Mantenimiento", title: "REPORTE ENE-JUN 2025 MANTENIMIENTO PREVENTIVO" },
  { period: "Agosto - Diciembre 2025", type: "Preventivo", area: "Recursos y Materiales", title: "REPORTE AGO-DIC 2025 RECURSOS PREVENTIVO" },
  { period: "Enero - Junio 2026", type: "Correctivo", area: "Mantenimiento", title: "REPORTE ENE-JUN 2026 MANTENIMIENTO CORRECTIVO" },
];

// ===== Referencias =====
const periodSelect = document.getElementById("periodSelect");
const typeSelect = document.getElementById("typeSelect");
const areaSelect = document.getElementById("areaSelect");
const resultsList = document.getElementById("resultsList");

// ===== Cargar periodos desde localStorage =====
function loadPeriods() {
  const periods = JSON.parse(localStorage.getItem("periods")) || [];
  periodSelect.innerHTML = `<option value="">Todos</option>`;
  periods.forEach((p) => {
    const opt = document.createElement("option");
    opt.value = p.name;
    opt.textContent = p.name;
    periodSelect.appendChild(opt);
  });
}
loadPeriods();

// ===== Mostrar resultados =====
function renderReports(filters = {}) {
  resultsList.innerHTML = "";
  const filtered = reportsData.filter((r) => {
    return (
      (!filters.period || r.period === filters.period) &&
      (!filters.type || r.type === filters.type) &&
      (!filters.area || r.area === filters.area)
    );
  });

  if (filtered.length === 0) {
    resultsList.innerHTML = "<li>No se encontraron reportes.</li>";
    return;
  }

  filtered.forEach((report) => {
    const li = document.createElement("li");
    li.classList.add("result-item");
    li.innerHTML = `
      <span class="result-title">${report.title}</span>
      <div class="result-actions">
        <button class="export-btn excel">
          <img src="https://img.icons8.com/color/48/microsoft-excel-2019--v1.png" alt="Excel"/>
          Exportar a Excel
        </button>
        <button class="export-btn pdf">
          <img src="https://img.icons8.com/color/48/pdf.png" alt="PDF"/>
          Exportar a PDF
        </button>
      </div>
    `;
    resultsList.appendChild(li);
  });
}

// ===== Eventos =====
document.getElementById("btnSearch").addEventListener("click", () => {
  renderReports({
    period: periodSelect.value,
    type: typeSelect.value === "Todos" ? null : typeSelect.value,
    area: areaSelect.value === "Todas" ? null : areaSelect.value,
  });
});

document.getElementById("btnReset").addEventListener("click", () => {
  periodSelect.value = "";
  typeSelect.value = "Todos";
  areaSelect.value = "Todas";
  renderReports();
});

// ===== Inicializar =====
renderReports();
