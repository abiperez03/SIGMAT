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

// descargas_usuario.js
document.addEventListener("DOMContentLoaded", () => {
  const inputBuscar = document.getElementById("buscar");
  const ordenarLink = document.getElementById("ordenar");
  const tbody = document.getElementById("tabla-solicitudes");

  // BUSCAR: filtra por todo el texto de la fila
  inputBuscar.addEventListener("keyup", () => {
    const q = inputBuscar.value.trim().toLowerCase();
    Array.from(tbody.querySelectorAll("tr")).forEach((tr) => {
      tr.style.display = tr.textContent.toLowerCase().includes(q) ? "" : "none";
    });
  });

  // ORDENAR por fecha (columna 3 = índice 3)
  let orderDesc = true;
  ordenarLink.addEventListener("click", (e) => {
    e.preventDefault();
    orderDesc = !orderDesc;
    ordenarLink.textContent = orderDesc ? "Reciente ▼" : "Antiguo ▼";
    sortByDate(orderDesc);
  });

  // función de ordenación robusta para formatos en español
  function sortByDate(desc = true) {
    const rows = Array.from(tbody.querySelectorAll("tr"));
    rows.sort((a, b) => {
      const ta = a.cells[3].innerText.trim(); // columna Fecha (índice 3)
      const tb = b.cells[3].innerText.trim();
      const da = parseSpanishDate(ta);
      const db = parseSpanishDate(tb);
      const na = isNaN(+da) ? (desc ? -Infinity : Infinity) : +da;
      const nb = isNaN(+db) ? (desc ? -Infinity : Infinity) : +db;
      return desc ? nb - na : na - nb;
    });
    rows.forEach((r) => tbody.appendChild(r));
  }

  // Parser de fechas en español (dd/mm/yyyy, dd month yyyy, yyyy-mm-dd)
  function parseSpanishDate(text) {
    if (!text) return new Date(NaN);
    let t = text.toLowerCase().replace(/,/g, "").trim();
    t = t.replace(/\s+de\s+/g, " ");
    const months = {
      enero: 0,
      febrero: 1,
      marzo: 2,
      abril: 3,
      mayo: 4,
      junio: 5,
      julio: 6,
      agosto: 7,
      septiembre: 8,
      setiembre: 8,
      octubre: 9,
      noviembre: 10,
      diciembre: 11,
    };
    // yyyy-mm-dd
    if (/^\d{4}-\d{2}-\d{2}$/.test(t)) return new Date(t);
    // dd/mm/yyyy
    if (/^\d{1,2}\/\d{1,2}\/\d{4}$/.test(t)) {
      const [d, m, y] = t.split("/");
      return new Date(parseInt(y, 10), parseInt(m, 10) - 1, parseInt(d, 10));
    }
    const parts = t.split(/\s+/);
    for (let i = 0; i < parts.length; i++) {
      if (months.hasOwnProperty(parts[i])) {
        const m = months[parts[i]];
        let day = null,
          year = null;
        if (i > 0 && /^\d{1,2}$/.test(parts[i - 1]))
          day = parseInt(parts[i - 1], 10);
        if (i < parts.length - 1 && /^\d{4}$/.test(parts[i + 1]))
          year = parseInt(parts[i + 1], 10);
        if (day && year) return new Date(year, m, day);
      }
    }
    // fallback: números
    const nums = t.match(/\d{1,4}/g);
    if (nums && nums.length >= 3) {
      const n1 = parseInt(nums[0], 10),
        n2 = parseInt(nums[1], 10),
        n3 = parseInt(nums[2], 10);
      if (n1 <= 31 && n3 >= 1000) return new Date(n3, n2 - 1, n1);
      if (n1 >= 1000) return new Date(n1, n2 - 1, n3);
    }
    return new Date(NaN);
  }

  // Inicial ordenar por reciente
  sortByDate(orderDesc);

  // COMPORTAMIENTO de abrir PDF en nueva ventana:
  // Los enlaces ya tienen target="_blank". Si quieres hacer tracking o comprobación
  // puedes interceptar clicks aquí:
  document.querySelectorAll(".pdf-link").forEach((a) => {
    a.addEventListener("click", (e) => {
      // demo: dejamos que abra la pestaña normalmente
      // si quieres mostrar un spinner o registrar el click, hazlo aquí
      // ejemplo (no obligatorio):
      // window.open(a.href, '_blank', 'noopener');
    });
  });
});
