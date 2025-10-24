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

// config_area.js
document.addEventListener("DOMContentLoaded", () => {
  // Simulación de notificaciones (reemplazar con fetch al backend)
  let notifications = [
    { id: 1, unread: true, area: "Área A", message: "Solicitud F001" },
    { id: 2, unread: true, area: "Área A", message: "Solicitud urgente F002" },
    { id: 3, unread: false, area: "Área B", message: "Cambio de estado F003" },
  ];

  // Elementos
  const badge = document.getElementById("badgeCountArea");
  const btnBell = document.getElementById("btnBellArea");

  const modalRecord = new bootstrap.Modal(
    document.getElementById("modalRecordatorioArea")
  );
  const btnMarcarTodas = document.getElementById("btnMarcarTodasArea");
  const recordText = document.getElementById("recordatorioTextoArea");

  const guardarBtn = document.getElementById("guardarArea");
  const confirmModal = new bootstrap.Modal(
    document.getElementById("confirmModalArea")
  );
  const confirmBody = document.getElementById("confirmBodyArea");

  // Helpers
  function countUnread() {
    return notifications.filter((n) => n.unread).length;
  }

  function renderBadge() {
    const n = countUnread();
    badge.innerText = n;
    // Ocultar badge si no hay notificaciones
    if (n === 0) badge.classList.add("visually-hidden");
    else badge.classList.remove("visually-hidden");
  }

  // Inicial render
  renderBadge();

  // Campanita - muestra modal recordatorio
  btnBell.addEventListener("click", () => {
    const unread = notifications.filter((n) => n.unread).length;
    if (unread === 0) {
      recordText.innerHTML = "No tienes notificaciones pendientes.";
      btnMarcarTodas.classList.add("d-none");
    } else {
      recordText.innerHTML = `Tienes ${unread} notificaciones sin leer.<br>¿Marcar todas como leídas?`;
      btnMarcarTodas.classList.remove("d-none");
    }
    modalRecord.show();
  });

  // Marcar todas como leídas
  btnMarcarTodas.addEventListener("click", () => {
    notifications = notifications.map((n) => ({ ...n, unread: false }));
    renderBadge();
    modalRecord.hide();
    // En producción: llamar PATCH /api/notifications/mark-all?area=...
  });

  // Guardar configuración
  guardarBtn.addEventListener("click", async () => {
    const config = {
      formato: document.getElementById("selectFormato").value,
      maxAdjuntos: Number(document.getElementById("maxAdjuntos").value),
      tipos: {
        recibidas: document.getElementById("tipo1").checked,
        urgentes: document.getElementById("tipo2").checked,
        mensajes: document.getElementById("tipo3").checked,
      },
      canal: document.getElementById("canalArea").value,
      activarCorreo: document.getElementById("activarCorreoArea").checked,
    };

    // Mostrar resumen en modal de confirmación
    confirmBody.innerHTML = `
      <div>Se guardaron las preferencias para el área.</div>
      <ul class="mt-2 mb-0 small text-muted">
        <li>Formato: <strong>${config.formato.toUpperCase()}</strong></li>
        <li>Máx. archivos: <strong>${config.maxAdjuntos}</strong></li>
        <li>Canal: <strong>${config.canal}</strong></li>
        <li>Tipos: ${
          [
            config.tipos.recibidas ? "Recibidas" : null,
            config.tipos.urgentes ? "Urgentes" : null,
            config.tipos.mensajes ? "Mensajes" : null,
          ]
            .filter(Boolean)
            .join(", ") || "Ninguno"
        }</li>
        <li>Correo activado: <strong>${
          config.activarCorreo ? "Sí" : "No"
        }</strong></li>
      </ul>
    `;
    confirmModal.show();

    
  });

  
});

// agregar categorias
const formCategoria = document.getElementById('formCategoria');
const listaCategorias = document.getElementById('listaCategorias');
const nombreInput = document.getElementById('nombreCategoria');
const descripcionInput = document.getElementById('descripcionCategoria');

const modal = document.getElementById('modalEliminar');
const btnCancelar = document.getElementById('cancelarEliminar');
const btnConfirmar = document.getElementById('confirmarEliminar');

let categoriaAEliminar = null;

// Agregar categoría
formCategoria.addEventListener('submit', (e) => {
  e.preventDefault();

  const nombre = nombreInput.value.trim();
  const descripcion = descripcionInput.value.trim();

  if (nombre === "") {
    alert("Por favor ingresa un nombre para la categoría.");
    return;
  }

  const li = document.createElement('li');
  li.classList.add('categoria-item');

  const texto = descripcion ? `${nombre} - ${descripcion}` : nombre;
  li.innerHTML = `
    <span>${texto}</span>
    <button class="btn-eliminar-cat" title="Eliminar categoría">
      <i class="bi bi-trash"></i>
    </button>
  `;

  // Evento eliminar con modal
  li.querySelector('.btn-eliminar-cat').addEventListener('click', () => {
    categoriaAEliminar = li;
    modal.style.display = 'flex';
  });

  listaCategorias.appendChild(li);
  nombreInput.value = "";
  descripcionInput.value = "";
});

// Cerrar modal
btnCancelar.addEventListener('click', () => {
  modal.style.display = 'none';
  categoriaAEliminar = null;
});

// Confirmar eliminación
btnConfirmar.addEventListener('click', () => {
  if (categoriaAEliminar) {
    categoriaAEliminar.remove();
    categoriaAEliminar = null;
  }
  modal.style.display = 'none';
});

// Cerrar modal si se hace clic fuera
window.addEventListener('click', (e) => {
  if (e.target === modal) {
    modal.style.display = 'none';
  }
});
