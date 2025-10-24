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
      allTexts.forEach((el) => {
        el.innerHTML = el.getAttribute("data-original-text");
      });

      if (!query) return;

      // Buscar en párrafos, encabezados, listas, etc. dentro de <main>
      const elements = mainContent.querySelectorAll(
        "p, h1, h2, h3, h4, h5, h6, li, div"
      );

      elements.forEach((el) => {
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

// usuario.js
document.addEventListener("DOMContentLoaded", () => {
  
  // BUSCAR por texto
  const inputBuscar = document.getElementById("buscar");
  
  inputBuscar.addEventListener("keyup", () => {
    const q = inputBuscar.value.trim().toLowerCase();
    document.querySelectorAll("#tabla-solicitudes tr").forEach((tr) => {
      tr.style.display = tr.textContent.toLowerCase().includes(q) ? "" : "none";
    });
  });

  // ORDENAR por fecha (robusto para formatos dd/mm/yyyy, dd month yyyy, yyyy-mm-dd)
  const ordenarLink = document.getElementById("ordenar");
  let orderDesc = true; // true = reciente primero

  ordenarLink.addEventListener("click", (e) => {
    e.preventDefault();
    // alternar
    orderDesc = !orderDesc;
    ordenarLink.textContent = orderDesc ? "Reciente ▼" : "Antiguo ▼";
    sortTableByDate(orderDesc);
  });

  // función de ordenación
  function sortTableByDate(desc = true) {
    const tbody = document.getElementById("tabla-solicitudes");
    const rows = Array.from(tbody.querySelectorAll("tr"));

    rows.sort((a, b) => {
      const ta = a.cells[4].innerText.trim(); // columna Fecha (índice 4)
      const tb = b.cells[4].innerText.trim();
      const da = parseSpanishDate(ta);
      const db = parseSpanishDate(tb);
      const na = isNaN(+da) ? (desc ? -Infinity : Infinity) : +da;
      const nb = isNaN(+db) ? (desc ? -Infinity : Infinity) : +db;
      return desc ? nb - na : na - nb;
    });

    rows.forEach((r) => tbody.appendChild(r));
  }

  // parser robusto fechas español
  function parseSpanishDate(text) {
    if (!text) return new Date(NaN);
    let t = text.toString().toLowerCase().replace(/,/g, "").trim();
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
    if (/^\d{4}-\d{2}-\d{2}$/.test(t)) return new Date(t);
    if (/^\d{1,2}\/\d{1,2}\/\d{4}$/.test(t)) {
      const p = t.split("/");
      return new Date(
        parseInt(p[2], 10),
        parseInt(p[1], 10) - 1,
        parseInt(p[0], 10)
      );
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
    // fallback números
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

  // INICIAL: ordenar por defecto reciente
  sortTableByDate(orderDesc);

  // --- MODALES: rellenar campos al abrir ---
  window.abrirModalVer = function (button) {
    // el button puede venir del row; buscamos la fila padre
    const tr = button.closest("tr");
    if (!tr) return;
    // mapear valores desde columnas a modal (ajusta índices según tu tabla)
    document.getElementById("ver_area").value = tr.cells[1].innerText.trim();
    document.getElementById("ver_folio").value = tr.cells[0].innerText.trim();
    document.getElementById("ver_area_solic").value =
      tr.cells[1].innerText.trim(); // ejemplo
    document.getElementById("ver_nombre").value = "Nombre Ejemplo"; // placeholder
    document.getElementById("ver_fecha").value = tr.cells[4].innerText.trim();
    document.getElementById("ver_descripcion").value =
      tr.cells[4].innerText.includes("Se solicita")
        ? "Se solicita..."
        : "Descripción ejemplo";
    // imagen y firmas: solo placeholders de diseño
    document.getElementById("ver_imagen").innerHTML =
      '<div class="text-muted">[Imagen si existe]</div>';
    document.getElementById("ver_firma_solicitante").innerHTML =
      '<div class="firma-mock">Firma solicitante</div>';
    document.getElementById("ver_firma_encargado").innerHTML =
      '<div class="firma-mock">Firma encargado</div>';

    const modal = new bootstrap.Modal(document.getElementById("modalVer"));
    modal.show();
  };

  window.abrirModalEditar = function (button) {
    const tr = button.closest("tr");
    if (!tr) return;
    document.getElementById("edit_area").value = tr.cells[1].innerText.trim();
    document.getElementById("edit_folio").value = tr.cells[0].innerText.trim();
    document.getElementById("edit_area_solic").value =
      tr.cells[1].innerText.trim();
    document.getElementById("edit_nombre").value = "Nombre Ejemplo";
    // fecha: intentar parsear a yyyy-mm-dd para input[type=date]
    const raw = tr.cells[4].innerText.trim();
    const d = parseSpanishDate(raw);
    if (!isNaN(+d)) {
      const yyyy = d.getFullYear();
      const mm = String(d.getMonth() + 1).padStart(2, "0");
      const dd = String(d.getDate()).padStart(2, "0");
      document.getElementById("edit_fecha").value = `${yyyy}-${mm}-${dd}`;
    } else {
      document.getElementById("edit_fecha").value = "";
    }
    document.getElementById("edit_descripcion").value =
      "Texto editado de ejemplo";
    // preview firma e imagen
    document.getElementById("edit_preview_firma").innerHTML =
      '<div class="firma-mock">Firma actual</div>';
    document.getElementById("preview_imagen").classList.add("d-none");
    document.getElementById("preview_imagen").innerHTML = "";

    const modal = new bootstrap.Modal(document.getElementById("modalEditar"));
    modal.show();
  };

  window.abrirModalFirmar = function (button) {
    // puedes pasar la fila si hace falta
    const modal = new bootstrap.Modal(document.getElementById("modalFirmar"));
    modal.show();
  };

  // Guardar edición (solo demo)
  document.getElementById("guardarEditar").addEventListener("click", () => {
    // Aquí iría la llamada a la API / BD. Por ahora solo demo.
    const btn = document.getElementById("guardarEditar");
    btn.disabled = true;
    btn.innerText = "Guardando...";
    setTimeout(() => {
      btn.disabled = false;
      btn.innerText = "Guardar";
      const modalEl = document.getElementById("modalEditar");
      bootstrap.Modal.getInstance(modalEl).hide();
      alert("Cambios guardados (simulado).");
    }, 900);
  });

  // Preview imagen en editar
  document.getElementById("edit_imagen").addEventListener("change", (e) => {
    const file = e.target.files[0];
    const preview = document.getElementById("preview_imagen");
    if (!file) {
      preview.innerHTML = "";
      preview.classList.add("d-none");
      return;
    }
    const reader = new FileReader();
    reader.onload = function (ev) {
      preview.innerHTML = `<img src="${ev.target.result}" alt="preview">`;
      preview.classList.remove("d-none");
    };
    reader.readAsDataURL(file);
  });

  // Seleccionar firma en modalFirmar (simulado)
  document.getElementById("confirmFirmar").addEventListener("click", () => {
    const sel = document.querySelector('input[name="firma_sel"]:checked');
    if (!sel) {
      alert("Selecciona una firma.");
      return;
    }
    // Simular asignación: cerrar modal y actualizar preview del edit si existe
    const modalEl = document.getElementById("modalFirmar");
    bootstrap.Modal.getInstance(modalEl).hide();
    // actualizar preview en modal editar (si está abierto)
    const pf = document.getElementById("edit_preview_firma");
    if (pf)
      pf.innerHTML = `<div class="firma-mock">Firma elegida: ${sel.value}</div>`;
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const inputBuscar = document.getElementById("buscar");
  const filas = document.querySelectorAll("#tabla-solicitudes tr");

  // Función para eliminar acentos
  function normalizar(texto) {
    return texto
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "");
  }

  inputBuscar.addEventListener("keyup", () => {
    const q = normalizar(inputBuscar.value.trim().toLowerCase());

    filas.forEach((tr) => {
      const textoFila = normalizar(tr.textContent.toLowerCase());
      tr.style.display = textoFila.includes(q) ? "" : "none";
    });
  });
});