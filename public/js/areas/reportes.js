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
