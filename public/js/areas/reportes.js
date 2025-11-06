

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

// ===== Datos simulados =====
const reportsData = [
  {
    year: 2025,
    month: 1,
    type: "Correctivo",
    title: "REPORTE DE ENERO 2025 CÓMPUTO CORRECTIVO",
  },
  {
    year: 2025,
    month: 3,
    type: "Correctivo",
    title: "REPORTE DE MARZO 2025 CÓMPUTO CORRECTIVO",
  },
  {
    year: 2025,
    month: 5,
    type: "Correctivo",
    title: "REPORTE DE MAYO 2025 CÓMPUTO CORRECTIVO",
  },
  {
    year: 2026,
    month: 2,
    type: "Preventivo",
    title: "REPORTE DE FEBRERO 2026 CÓMPUTO PREVENTIVO",
  },
];

// ===== Selects =====
const yearSelect = document.getElementById("yearSelect");
const monthSelect = document.getElementById("monthSelect");
const typeSelect = document.getElementById("typeSelect");
const resultsList = document.getElementById("resultsList");

// ===== Llenar años dinámicamente =====
const currentYear = new Date().getFullYear();
for (let y = 2025; y <= currentYear + 5; y++) {
  const opt = document.createElement("option");
  opt.value = y;
  opt.textContent = y;
  yearSelect.appendChild(opt);
}

// ===== Llenar meses =====
const months = [
  "Enero",
  "Febrero",
  "Marzo",
  "Abril",
  "Mayo",
  "Junio",
  "Julio",
  "Agosto",
  "Septiembre",
  "Octubre",
  "Noviembre",
  "Diciembre",
];
months.forEach((m, i) => {
  const opt = document.createElement("option");
  opt.value = i + 1;
  opt.textContent = m;
  monthSelect.appendChild(opt);
});

// ===== Mostrar resultados =====
function renderReports(filters = {}) {
  resultsList.innerHTML = "";
  const filtered = reportsData.filter((r) => {
    return (
      (!filters.year || r.year == filters.year) &&
      (!filters.month || r.month == filters.month) &&
      (!filters.type || r.type === filters.type)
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
    year: yearSelect.value,
    month: monthSelect.value,
    type: typeSelect.value === "Todos" ? null : typeSelect.value,
  });
});

document.getElementById("btnReset").addEventListener("click", () => {
  yearSelect.value = "";
  monthSelect.value = "";
  typeSelect.value = "Todos";
  renderReports();
});

// ===== Inicializar =====
renderReports();
