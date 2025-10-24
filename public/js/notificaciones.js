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

  // 1) Menu active state: al hacer click resalta la opción
  menuItems.forEach((item) => {
    item.addEventListener("click", function (e) {
      //e.preventDefault();
      menuItems.forEach((i) => i.classList.remove("active"));
      this.classList.add("active");

      // aquí puedes cargar la vista o cambiar el contenido del main
      // ejemplo: leer data-name
      const name = this.getAttribute("data-name");
      // demo: cambiar contenido del placeholder
      const contentTitle = document.querySelector(".placeholder-area h3");
      if (contentTitle) contentTitle.textContent = `Vista: ${name}`;
    });
  });

  // 2) Botón hamburger (móvil): abrir/cerrar sidebar
  hamburger.addEventListener("click", function () {
    if (sidebar.classList.contains("mobile-open")) {
      sidebar.classList.remove("mobile-open");
    } else {
      sidebar.classList.add("mobile-open");
    }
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

  // 4) Búsqueda: abre modal con texto
  btnSearch.addEventListener("click", function () {
    // Primero revisa si existe el input normal
    const q = searchInput ? searchInput.value.trim() : "";

    // Si no hay nada en el input normal, revisa el del modal
    const qModal = searchInputModal ? searchInputModal.value.trim() : "";

    const query = q || qModal; // Usa el que tenga algo escrito

    if (!query) {
      searchResultText.textContent = "Escribe algo para buscar.";
    } else {
      searchResultText.textContent = `Buscando: "${query}" (conecta aquí tu lógica o API).`;
    }

    searchModal.show();
  });

  // 5) Soporte para tocar el sidebar en dispositivos touch: si el usuario toca pequeño margen, expandir
  let touchStartX = 0;
  sidebar.addEventListener("touchstart", (e) => {
    touchStartX = e.touches[0].clientX;
  });

  // 6) Si quieres forzar expandir el sidebar por JS (por ejemplo al pasar con mouse)
  // mostrar texto cuando se expanda por hover: ya se maneja con CSS :hover
  // pero si quieres control por JS para mantener expandido luego de tocar:
  sidebar.addEventListener("mouseenter", () => {
    if (window.innerWidth > 767) sidebar.classList.add("expanded");
  });
  sidebar.addEventListener("mouseleave", () => {
    if (window.innerWidth > 767) sidebar.classList.remove("expanded");
  });

  // 7) Ajustes cuando se redimensiona la pantalla
  window.addEventListener("resize", () => {
    if (window.innerWidth > 767) {
      sidebar.classList.remove("mobile-open");
    }
  });
});

//TERMINA CODIGO PARA MENU----------------------------------------------------------------------------------------------

// notificaciones.js

// Simulación inicial de notificaciones.
// En producción: reemplaza esta data con fetch('/api/notifications?area=...') y procesa JSON.
const sampleNotifications = [
  {
    id: 1,
    area: "Cómputo",
    type: "urgent", // urgent | change | pending | attended
    title: "Solicitud urgente",
    message:
      "Solicitud URGENTE para evento académico registrada en el área de Cómputo (folio F032C)",
    time: "2025-09-21T12:57:00Z",
    unread: true,
  },
  {
    id: 2,
    area: "Recursos",
    type: "change",
    title: "Cambio de estado",
    message: "La solicitud F015R de Recursos Materiales cambió a En proceso",
    time: "2025-09-21T11:00:00Z",
    unread: true,
  },
  {
    id: 3,
    area: "Mantenimiento",
    type: "attended",
    title: "Solicitud atendida",
    message:
      "La solicitud F022M de Mantenimiento fue atendida por el equipo de mantenimiento.",
    time: "2025-09-21T10:00:00Z",
    unread: false,
  },
  {
    id: 4,
    area: "Cómputo",
    type: "pending",
    title: "Pendiente",
    message:
      "La solicitud F030C de Cómputo está pendiente de confirmación de equipo técnico.",
    time: "2025-09-20T16:30:00Z",
    unread: true,
  },
];

// Mapeo estilos por tipo
const typeMeta = {
  urgent: {
    icon: "exclamation-lg",
    class: "icon-urgent",
    titlePrefix: "Solicitud urgente",
  },
  change: {
    icon: "arrow-repeat",
    class: "icon-change",
    titlePrefix: "Cambio de estado",
  },
  pending: { icon: "clock", class: "icon-pending", titlePrefix: "Pendiente" },
  attended: {
    icon: "check-lg",
    class: "icon-attended",
    titlePrefix: "Solicitud atendida",
  },
};

// Estado actual
let notifications = [...sampleNotifications];
let currentFilter = "all";
let currentArea = "Todas";

// Helpers
function timeAgo(iso) {
  const then = new Date(iso);
  const now = new Date();
  const diff = Math.floor((now - then) / 1000);
  if (diff < 60) return `hace ${diff} segundos`;
  if (diff < 3600) return `hace ${Math.floor(diff / 60)} minutos`;
  if (diff < 86400) return `hace ${Math.floor(diff / 3600)} horas`;
  if (diff < 2592000) return `hace ${Math.floor(diff / 86400)} días`;
  return then.toLocaleDateString();
}

function countUnread(arr) {
  return arr.filter((n) => n.unread).length;
}

// Render principal
function renderNotifications() {
  const container = document.getElementById("notiContainer");
  container.innerHTML = "";

  // Filtrar por area
  const areaFiltered =
    currentArea === "Todas"
      ? notifications
      : notifications.filter((n) => n.area === currentArea);

  // Filtrar por estado
  let filtered = areaFiltered;
  if (currentFilter === "urgent")
    filtered = areaFiltered.filter((n) => n.type === "urgent");
  if (currentFilter === "pending")
    filtered = areaFiltered.filter((n) => n.type === "pending");
  if (currentFilter === "attended")
    filtered = areaFiltered.filter((n) => n.type === "attended");

  // Orden: más recientes arriba
  filtered.sort((a, b) => new Date(b.time) - new Date(a.time));

  const emptyState = document.getElementById("emptyState");
  if (filtered.length === 0) {
    emptyState.classList.remove("d-none");
  } else {
    emptyState.classList.add("d-none");
  }

  // Actualizar badge global (por área y filtro "Todas")
  document.getElementById("badgeCount").innerText = countUnread(areaFiltered);

  // Construir HTML
  filtered.forEach((n) => {
    const meta = typeMeta[n.type] || typeMeta.pending;
    const item = document.createElement("div");
    item.className = "noti-card";

    item.innerHTML = `
      <div>
        <div class="noti-icon ${meta.class}">
          <i class="bi bi-${meta.icon}"></i>
        </div>
      </div>
      <div class="noti-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="me-2">
            <div class="noti-title">${meta.titlePrefix}
              <span class="noti-area">${n.area}</span>
            </div>
            <div class="noti-text">${n.message}</div>
          </div>
          <div class="text-end">
            <div class="noti-time">${timeAgo(n.time)}</div>
            <div class="mt-2">
              <button class="btn btn-sm btn-link mark-read" data-id="${n.id}">${
      n.unread ? "Marcar leído" : "Leído"
    }</button>
              <button class="btn btn-sm btn-outline-secondary ver-detalle" data-id="${
                n.id
              }">Ver</button>
            </div>
          </div>
        </div>
      </div>
    `;

    container.appendChild(item);
  });

  // enlazar botones
  document.querySelectorAll(".mark-read").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const id = Number(e.currentTarget.dataset.id);
      markAsRead(id);
    });
  });

  document.querySelectorAll(".ver-detalle").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const id = Number(e.currentTarget.dataset.id);
      openDetail(id);
    });
  });
}

// Marcar como leído (actualiza UI y podría enviar al servidor)
function markAsRead(id) {
  const idx = notifications.findIndex((n) => n.id === id);
  if (idx >= 0) {
    notifications[idx].unread = false;
    // En producción: enviar PATCH /api/notifications/:id { unread: false }
    // fetch(`/api/notifications/${id}`, { method: 'PATCH', body: JSON.stringify({ unread: false }) })
    renderNotifications();
  }
}

// Abrir detalle (ejemplo modal simple con alert; en producción sustituir por modal bootstrap con detalles)
function openDetail(id) {
  const n = notifications.find((x) => x.id === id);
  if (!n) return;
  // Aquí podrías abrir un modal con info más completa
  const detalle = `
Área: ${n.area}
Título: ${n.title}
Mensaje: ${n.message}
Fecha: ${new Date(n.time).toLocaleString()}
`;
  alert(detalle);
}

// Inicializar eventos UI
function initUI() {
  // Tabs filtro
  document.querySelectorAll("#filtroTabs .nav-link").forEach((tab) => {
    tab.addEventListener("click", (e) => {
      e.preventDefault();
      document
        .querySelectorAll("#filtroTabs .nav-link")
        .forEach((t) => t.classList.remove("active"));
      tab.classList.add("active");
      currentFilter = tab.dataset.filter;
      renderNotifications();
    });
  });

  // Selector area
  document.getElementById("areaSelect").addEventListener("change", (e) => {
    currentArea = e.target.value;
    renderNotifications();
  });

  // Botón campana
  document.getElementById("btnBell").addEventListener("click", () => {
    const unread = notifications.filter((n) => n.unread);
    const texto = document.getElementById("recordatorioTexto");

    if (unread.length === 0) {
      texto.innerHTML = "No tienes notificaciones pendientes.";
      document.getElementById("btnMarcarTodas").classList.add("d-none");
    } else {
      texto.innerHTML = `Tienes ${unread.length} notificaciones sin leer.<br>¿Marcar todas como leídas?`;
      document.getElementById("btnMarcarTodas").classList.remove("d-none");
    }

    const modal = new bootstrap.Modal(
      document.getElementById("modalRecordatorio")
    );
    modal.show();
  });

  // Botón "Sí, marcar"
  document.getElementById("btnMarcarTodas").addEventListener("click", () => {
    notifications = notifications.map((n) => ({ ...n, unread: false }));
    renderNotifications();

    // Cierra modal después de marcar
    const modal = bootstrap.Modal.getInstance(
      document.getElementById("modalRecordatorio")
    );
    modal.hide();
  });

  // Inicial render
  renderNotifications();
}

// Si quieres, aquí obtienes notificaciones reales desde el servidor.
// Ejemplo (comentar/descomentar en producción):
/*
async function fetchNotifications(area = 'Todas'){
  const areaParam = area === 'Todas' ? '' : `?area=${encodeURIComponent(area)}`;
  const resp = await fetch(`/api/notifications${areaParam}`);
  const data = await resp.json();
  notifications = data;
  renderNotifications();
}
*/

document.addEventListener("DOMContentLoaded", () => {
  initUI();
});
