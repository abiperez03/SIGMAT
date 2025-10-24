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

// app.js - calendario funcional demo (Bootstrap 5)

(() => {
  const year = 2025; // por ahora fijo según tu petición (luego carga desde BD)
  const monthNames = [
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
  const calendarContainer = document.getElementById("calendarContainer");
  const monthSelect = document.getElementById("monthSelect");
  const currentMonthLabel = document.getElementById("currentMonthLabel");
  const yearDisplay = document.getElementById("yearDisplay");

  // Demo: datos de solicitudes por fecha (clave YYYY-MM-DD => array solicitudes)
  // En producción deberás sustituir este objeto con datos traídos de la base de datos.
  const demoRequests = {
    "2025-08-15": [
      { id: 90, service: "Cambio de aceite", type: "Mecánico" },
      { id: 121, service: "Limpieza Filtros", type: "Mantenimiento" },
      { id: 350, service: "Revisión Eléctrica", type: "Eléctrico" },
    ],
    "2025-08-22": [{ id: 201, service: "Calibración", type: "Técnico" }],
    "2025-03-10": [{ id: 501, service: "Inspección", type: "General" }],
    // añade más para pruebas
  };

  // Demo: estado de algunos días (disponible / not-available / no-service)
  // Puedes también generar esto desde BD. Por defecto: disponible.
  const demoStatus = {
    "2025-08-15": "not-available",
    "2025-08-22": "no-service",
    "2025-08-10": "not-available",
    "2025-12-25": "not-available",
    "2025-01-01": "no-service",
    "2025-03-10": "not-available",
  };

  // Create month select for navigation
  function populateMonthSelect() {
    monthNames.forEach((m, i) => {
      const opt = document.createElement("option");
      opt.value = i;
      opt.textContent = m;
      monthSelect.appendChild(opt);
    });
  }

  // Helper: format YYYY-MM-DD
  function formatYMD(y, m, d) {
    const mm = (m + 1).toString().padStart(2, "0");
    const dd = d.toString().padStart(2, "0");
    return `${y}-${mm}-${dd}`;
  }

  // Build calendar months
  function buildCalendar(yearToBuild = year) {
    calendarContainer.innerHTML = ""; // limpiar

    for (let m = 0; m < 12; m++) {
      // column wrapper
      const col = document.createElement("div");
      col.className = "col-month mb-3";
      // responsive columns controlled by CSS media queries
      col.style.padding = "6px";

      const card = document.createElement("div");
      card.className = "month-card";

      // month header
      const header = document.createElement("div");
      header.className = "month-header mb-2";
      const title = document.createElement("div");
      title.className = "month-title";
      title.textContent = `${monthNames[m]} ${yearToBuild}`;
      const empt = document.createElement("div");
      header.appendChild(title);
      header.appendChild(empt);
      card.appendChild(header);

      // weekdays
      const weekdays = document.createElement("div");
      weekdays.className = "weekdays";
      ["Lun", "Mar", "Mié", "Jue", "Vie", "Sáb", "Dom"].forEach((w) => {
        const el = document.createElement("div");
        el.textContent = w;
        weekdays.appendChild(el);
      });
      card.appendChild(weekdays);

      // days grid
      const daysGrid = document.createElement("div");
      daysGrid.className = "days-grid";

      // first day of month (0 = Sunday) -> but we need Monday-first
      const first = new Date(yearToBuild, m, 1);
      const lastDay = new Date(yearToBuild, m + 1, 0).getDate();
      // convert to Monday-first index (0=Mon..6=Sun)
      const startIndex = (first.getDay() + 6) % 7;

      // Fill blanks
      for (let b = 0; b < startIndex; b++) {
        const empty = document.createElement("div");
        empty.className = "day empty";
        daysGrid.appendChild(empty);
      }

      // Fill actual days
      for (let d = 1; d <= lastDay; d++) {
        const dateKey = formatYMD(yearToBuild, m, d);
        const dayBtn = document.createElement("button");
        dayBtn.className = "day";
        dayBtn.setAttribute("data-date", dateKey);
        dayBtn.textContent = d;

        // determine status: demoStatus or available
        const st = demoStatus[dateKey] || "available";
        dayBtn.classList.add(st);

        // if red (not-available), add click handler to show requests (if any)
        if (st === "not-available") {
          dayBtn.setAttribute("aria-haspopup", "dialog");
          dayBtn.addEventListener("click", () => {
            openDayRequests(dateKey);
          });
        } else {
          // Others: maybe open info or just disabled pointer
          if (st === "available" || st === "no-service") {
            dayBtn.addEventListener("click", () => {
              // small visual feedback
              const bs = bootstrap.Toast ? null : null;
              // For demo, we won't do anything; could show tooltip
            });
          }
        }

        daysGrid.appendChild(dayBtn);
      }

      card.appendChild(daysGrid);
      col.appendChild(card);
      calendarContainer.appendChild(col);
    }
  }

  // Open modal that lists requests for a date
  const dayRequestsModalEl = document.getElementById("dayRequestsModal");
  const dayRequestsModal = new bootstrap.Modal(dayRequestsModalEl);
  const requestsListEl = document.getElementById("requestsList");
  const dayRequestsTitle = document.getElementById("dayRequestsTitle");

  function openDayRequests(dateKey) {
    // show title
    dayRequestsTitle.textContent = `Fecha: ${dateKey}`;
    requestsListEl.innerHTML = "";

    const arr = demoRequests[dateKey] || [];

    if (arr.length === 0) {
      const li = document.createElement("li");
      li.className = "list-group-item small text-muted";
      li.textContent = "No hay solicitudes para este día.";
      requestsListEl.appendChild(li);
    } else {
      arr.forEach((req) => {
        const li = document.createElement("li");
        li.className =
          "list-group-item d-flex justify-content-between align-items-center";
        const left = document.createElement("div");
        left.innerHTML = `<strong>#${req.id}</strong><div class="small text-muted">${req.service}</div>`;
        const right = document.createElement("div");
        right.className = "request-actions";

        // Ver button
        const verBtn = document.createElement("button");
        verBtn.className = "btn btn-sm btn-outline-primary me-1";
        verBtn.textContent = "Ver";
        verBtn.addEventListener("click", () => {
          openViewRequestModal(req);
        });

        // Atender link (placeholder)
        const atenderBtn = document.createElement("a");
        atenderBtn.className = "btn btn-sm btn-primary";
        atenderBtn.textContent = "Atender";
        // Set a placeholder link - change to actual route later
        atenderBtn.href = "#";
        atenderBtn.addEventListener("click", (e) => {
          e.preventDefault();
          // En producción: redirige a tu formulario real
          alert(
            `Ir a atender solicitud #${req.id} (aquí redirige a formulario real).`
          );
        });

        right.appendChild(verBtn);
        right.appendChild(atenderBtn);

        li.appendChild(left);
        li.appendChild(right);

        requestsListEl.appendChild(li);
      });
    }

    dayRequestsModal.show();
  }

  // View request modal
  const viewRequestModalEl = document.getElementById("viewRequestModal");
  const viewRequestModal = new bootstrap.Modal(viewRequestModalEl);

  function openViewRequestModal(req) {
    // fill fields
    document.getElementById("reqNumber").value = req.id;
    document.getElementById("reqService").value = req.service;
    document.getElementById("reqType").value = req.type;
    document.getElementById("reqPRO").checked = false;

    // hide day list modal and show view modal
    dayRequestsModal.hide();
    viewRequestModal.show();
  }

  // Save request button (demo)
  document.getElementById("saveRequestBtn").addEventListener("click", () => {
    // En producción: guarda cambios (PRO flag, etc.) en la BD
    alert("Guardado simulado. Aquí debes enviar a backend.");
    viewRequestModal.hide();
  });

  // Month navigation
  let currentMonth = 7; // Agosto (0-based). Use 7 because user screenshot shows Agosto; set to current month if you prefer.
  function updateMonthControls() {
    monthSelect.value = currentMonth;
    currentMonthLabel.textContent = `${monthNames[currentMonth]} ${year}`;
  }

  document.getElementById("prevMonthBtn").addEventListener("click", () => {
    currentMonth = (currentMonth + 11) % 12;
    updateMonthControls();
    scrollToMonth(currentMonth);
  });
  document.getElementById("nextMonthBtn").addEventListener("click", () => {
    currentMonth = (currentMonth + 1) % 12;
    updateMonthControls();
    scrollToMonth(currentMonth);
  });

  monthSelect.addEventListener("change", () => {
    currentMonth = parseInt(monthSelect.value, 10);
    updateMonthControls();
    scrollToMonth(currentMonth);
  });

  // Scroll to the month card (smooth)
  function scrollToMonth(mIndex) {
    const cols = Array.from(calendarContainer.children);
    if (cols[mIndex]) {
      cols[mIndex].scrollIntoView({ behavior: "smooth", block: "center" });
    }
  }

  // Init
  populateMonthSelect();
  buildCalendar(year);
  yearDisplay.textContent = String(year);
  updateMonthControls();

  // On load, scroll to the currentMonth
  setTimeout(() => scrollToMonth(currentMonth), 300);

  // Responsividad adicional: si el viewport es muy estrecho, reduce tamanos (ya manejado por CSS)
})();
