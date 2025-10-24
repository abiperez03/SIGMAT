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

//CONTENIDO

// ======================
// Datos simulados (JSON)
// ======================
const solicitudesSimuladas = [
  { folio: "F02AC", fecha: "Hoy", sub: "Hace 2m", estatus: "Pendiente" },
  { folio: "F02AC", fecha: "Hoy", sub: "Hace 5m", estatus: "Pendiente" },
  { folio: "F02AC", fecha: "Hoy", sub: "Hace 1h", estatus: "Pendiente" },
  { folio: "F02AC", fecha: "Hoy", sub: "Hace 2h", estatus: "En proceso" },
  { folio: "F02AC", fecha: "Ayer", sub: "09:00 AM", estatus: "En proceso" },
  { folio: "F02AC", fecha: "Ayer", sub: "08:00 AM", estatus: "En proceso" },
  {
    folio: "F02AC",
    fecha: "2025-01-05",
    sub: "12:13 PM",
    estatus: "Completado",
  },
  {
    folio: "F02AC",
    fecha: "2025-01-01",
    sub: "03:00 PM",
    estatus: "Pendiente",
  },
  {
    folio: "F02AC",
    fecha: "2024-12-28",
    sub: "10:10 AM",
    estatus: "Completado",
  },
  {
    folio: "F02AC",
    fecha: "2024-12-20",
    sub: "11:30 AM",
    estatus: "Pendiente",
  },
];

// ======================
// Paginación visual
// ======================
let mostrarCantidad = 6;

function crearFila(item) {
  const container = document.createElement("div");
  container.className = "row-item";
  container.innerHTML = `
        <div class="left" style="width:75%;">
          <div style="min-width:110px;">
            <div class="folio">${item.folio}</div>
            <div class="fecha">${item.sub}</div>
          </div>
          <div style="flex:1">
            <div style="font-weight:600; color:var(--gris-letras);">${
              item.fecha
            }</div>
            <div style="font-size:13px; color:var(--gris-letras);">Área: Cómputo</div>
          </div>
        </div>
        <div style="width:23%; text-align:right;">
          <div class="estatus ${
            item.estatus === "En proceso"
              ? "en-proceso"
              : item.estatus === "Completado"
              ? "completado"
              : "pendiente"
          }">${item.estatus}</div>
          <div style="margin-top:8px;">
            <button class="btn btn-sm" style="background:transparent; color:var(--letras-azul); border:none;" onclick="verDetalle('${
              item.folio
            }')">Ver</button>
          </div>
        </div>
      `;
  return container;
}

function renderLista() {
  const body = document.getElementById("listBody");
  body.innerHTML = "";
  const items = solicitudesSimuladas.slice(0, mostrarCantidad);
  items.forEach((it) => body.appendChild(crearFila(it)));

  const btn = document.getElementById("mostrarMasBtn");
  if (mostrarCantidad >= solicitudesSimuladas.length) {
    btn.innerHTML = "No hay más solicitudes";
    btn.style.cursor = "default";
    btn.style.opacity = ".7";
  } else {
    btn.innerHTML =
      'Mostrar más solicitudes <i class="bi bi-chevron-down"></i>';
    btn.style.cursor = "pointer";
    btn.style.opacity = "1";
  }
}

// ======================
// Eventos
// ======================
document.addEventListener("DOMContentLoaded", () => {
  // Mostrar más
  document
    .getElementById("mostrarMasBtn")
    .addEventListener("click", function () {
      if (mostrarCantidad >= solicitudesSimuladas.length) return;
      mostrarCantidad += 4;
      renderLista();
      const listTable = document.querySelector(".list-table");
      listTable.style.boxShadow = "0 10px 30px rgba(3,54,83,0.06)";
      setTimeout(() => (listTable.style.boxShadow = "none"), 900);
    });

  // Ordenar
  document.getElementById("ordenarBtn").style.cursor = "pointer";
  document
    .getElementById("ordenarBtn")
    .addEventListener("click", ordenarPorReciente);

  // Imprimir
  document.getElementById("btnPrint").addEventListener("click", function () {
    window.print();
  });

  // Compartir
  document
    .getElementById("btnShare")
    .addEventListener("click", async function () {
      const shareData = {
        title: "Lista de solicitudes - SIGMAT",
        text: "Revisa la lista de solicitudes.",
        url: window.location.href,
      };

      if (navigator.share) {
        try {
          await navigator.share(shareData);
        } catch (err) {
          console.warn("Compartir cancelado", err);
        }
      } else {
        try {
          await navigator.clipboard.writeText(window.location.href);
          alert("Enlace copiado al portapapeles");
        } catch (e) {
          prompt("Copia este enlace:", window.location.href);
        }
      }
    });

  // Render inicial
  renderLista();
});

// ======================
// Función ver detalle
// ======================
function verDetalle(folio) {
  const modal = new bootstrap.Modal(document.getElementById("detalleModal"));
  document.getElementById(
    "detalleContent"
  ).textContent = `Detalle de la solicitud ${folio}. Aquí puedes mostrar información traída desde tu BD en Laravel.`;
  modal.show();
}

// ======================
// Ordenar por más reciente / antiguo
// ======================
let ordenReciente = true;

function ordenarPorReciente() {
  console.log("🔄 Ordenar clicado");

  const parseFecha = (f, sub) => {
    let ahora = new Date();

    if (f === "Hoy") {
      if (sub.includes("Hace")) {
        if (sub.includes("m")) {
          let min = parseInt(sub.replace("Hace", "").replace("m", ""));
          return new Date(ahora.getTime() - min * 60000);
        }
        if (sub.includes("h")) {
          let hrs = parseInt(sub.replace("Hace", "").replace("h", ""));
          return new Date(ahora.getTime() - hrs * 3600000);
        }
      }
      return ahora;
    }

    if (f === "Ayer") {
      let d = new Date();
      d.setDate(d.getDate() - 1);
      return new Date(`${d.toISOString().split("T")[0]} ${sub}`);
    }

    return new Date(`${f} ${sub}`);
  };

  solicitudesSimuladas.sort((a, b) => {
    const fechaA = parseFecha(a.fecha, a.sub);
    const fechaB = parseFecha(b.fecha, b.sub);
    return ordenReciente ? fechaB - fechaA : fechaA - fechaB;
  });

  ordenReciente = !ordenReciente;
  renderLista();

  // actualizar texto y flechita
  const btn = document.getElementById("ordenarBtn");
  btn.textContent = ordenReciente ? "Reciente" : "Antiguo";
  btn.classList.toggle("asc", !ordenReciente);
}

// asignar evento
document.getElementById("ordenarBtn").style.cursor = "pointer";
document
  .getElementById("ordenarBtn")
  .addEventListener("click", ordenarPorReciente);

// ======================
// Inicializar render
// ======================
renderLista();

