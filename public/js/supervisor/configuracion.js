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

document.addEventListener("DOMContentLoaded", () => {
  /* ---------- Configuración inicial ---------- */
  const storageKey = "config_supervisor_v1";
  let state = JSON.parse(localStorage.getItem(storageKey) || "null");

  if (!state) {
    state = {
      dias: ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes"],
      horario: { inicio: "08:00", fin: "18:00" },
      limites: { normal: 48, urgente: 4 },
      activarCorreo: true,
      roles: [],
      plantillas: {} // Plantillas dinámicas
    };
    localStorage.setItem(storageKey, JSON.stringify(state));
  }

  /* ---------- Elementos DOM ---------- */
  const diasContainer = document.getElementById("diasContainer");
  const horaInicio = document.getElementById("horaInicio");
  const horaFin = document.getElementById("horaFin");
  const limiteNormal = document.getElementById("limiteNormal");
  const limiteUrgente = document.getElementById("limiteUrgente");
  const activarCorreoSupervisor = document.getElementById("activarCorreoSupervisor");
  const plantillasList = document.getElementById("plantillasList");
  const guardarBtn = document.getElementById("guardarSupervisor");

  // Modal Plantilla
  const modalPlantillaEl = document.getElementById("modalPlantilla");
  const modalPlantilla = new bootstrap.Modal(modalPlantillaEl);
  const formPlantilla = document.getElementById("formPlantilla");
  const plantillaNombre = document.getElementById("plantillaNombre");
  const inputHeader = document.getElementById("inputHeader");
  const inputFooter = document.getElementById("inputFooter");
  const previewHeader = document.getElementById("previewHeader");
  const previewFooter = document.getElementById("previewFooter");

  // Modal Confirmación
  const modalConfirm = new bootstrap.Modal(document.getElementById("modalConfirm"));
  const confirmText = document.getElementById("confirmText");

  /* ---------- Helper ---------- */
  function saveState() {
    localStorage.setItem(storageKey, JSON.stringify(state));
  }

  /* ---------- Render Días Laborales ---------- */
  const ALL_DAYS = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"];
  function renderDias() {
    diasContainer.innerHTML = "";
    ALL_DAYS.forEach((d) => {
      const id = `dia-${d}`;
      const checked = state.dias.includes(d);
      const wrapper = document.createElement("div");
      wrapper.className = "form-check me-2";
      wrapper.innerHTML = `
        <input class="form-check-input" type="checkbox" value="${d}" id="${id}" ${checked ? "checked" : ""}>
        <label class="form-check-label small" for="${id}">${d}</label>
      `;
      diasContainer.appendChild(wrapper);

      wrapper.querySelector("input").addEventListener("change", (e) => {
        const val = e.target.value;
        if (e.target.checked) {
          if (!state.dias.includes(val)) state.dias.push(val);
        } else {
          state.dias = state.dias.filter(x => x !== val);
        }
        saveState();
      });
    });
  }

  /* ---------- Plantillas ---------- */
  let editingKey = null;

  function renderPlantillas() {
    plantillasList.innerHTML = "";
    const keys = Object.keys(state.plantillas);

    if (keys.length === 0) {
      plantillasList.innerHTML = `<div class="col-12"><small class="text-muted">No hay plantillas creadas.</small></div>`;
      return;
    }

    keys.forEach(key => {
      const data = state.plantillas[key];
      const col = document.createElement("div");
      col.className = "col-12";
      col.innerHTML = `
        <div class="template-card d-flex justify-content-between align-items-center p-2 border rounded-2">
          <div><div class="fw-semibold">${data.nombre}</div></div>
          <div>
            <button class="btn btn-outline-secondary btn-sm me-2 btnEditPlantilla" data-key="${key}">
              <i class="bi bi-pencil-square me-1"></i>Editar
            </button>
            <button class="btn btn-link btn-sm text-danger btnDeletePlantilla" data-key="${key}">Eliminar</button>
          </div>
        </div>
      `;
      plantillasList.appendChild(col);
    });

    document.querySelectorAll(".btnEditPlantilla").forEach(btn => {
      btn.addEventListener("click", e => openPlantillaEditor(e.currentTarget.dataset.key));
    });

    document.querySelectorAll(".btnDeletePlantilla").forEach(btn => {
      btn.addEventListener("click", e => {
        const key = e.currentTarget.dataset.key;
        if (confirm("¿Eliminar esta plantilla?")) {
          delete state.plantillas[key];
          saveState();
          renderPlantillas();
        }
      });
    });
  }

  function openPlantillaEditor(key = null) {
    editingKey = key;
    if (key) {
      const data = state.plantillas[key];
      plantillaNombre.value = data.nombre;
      previewHeader.innerHTML = data.header ? `<img src="${data.header}" class="preview-img"/>` : "No hay encabezado";
      previewFooter.innerHTML = data.footer ? `<img src="${data.footer}" class="preview-img"/>` : "No hay pie";
      inputHeader.value = "";
      inputFooter.value = "";
    } else {
      plantillaNombre.value = "";
      previewHeader.innerHTML = "No hay encabezado";
      previewFooter.innerHTML = "No hay pie";
      inputHeader.value = "";
      inputFooter.value = "";
    }
    modalPlantilla.show();
  }

  function previewImage(inputEl, previewEl) {
    const file = inputEl.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = () => previewEl.innerHTML = `<img src="${reader.result}" class="preview-img"/>`;
    reader.readAsDataURL(file);
  }

  inputHeader.addEventListener("change", () => previewImage(inputHeader, previewHeader));
  inputFooter.addEventListener("change", () => previewImage(inputFooter, previewFooter));

  formPlantilla.addEventListener("submit", (e) => {
    e.preventDefault();
    const nombre = plantillaNombre.value.trim();
    if (!nombre) return alert("Escribe un nombre para la plantilla.");

    const data = { nombre, header: previewHeader.querySelector("img")?.src || null, footer: previewFooter.querySelector("img")?.src || null };

    if (!editingKey) editingKey = 'plantilla_' + Date.now();
    state.plantillas[editingKey] = data;

    saveState();
    renderPlantillas();
    modalPlantilla.hide();
  });

  document.getElementById("btnCrearPlantilla").addEventListener("click", () => openPlantillaEditor());

  /* ---------- Guardar configuración ---------- */
  horaInicio.addEventListener("change", () => { state.horario.inicio = horaInicio.value; saveState(); });
  horaFin.addEventListener("change", () => { state.horario.fin = horaFin.value; saveState(); });
  limiteNormal.addEventListener("change", () => { state.limites.normal = Number(limiteNormal.value); saveState(); });
  limiteUrgente.addEventListener("change", () => { state.limites.urgente = Number(limiteUrgente.value); saveState(); });
  activarCorreoSupervisor.addEventListener("change", () => { state.activarCorreo = activarCorreoSupervisor.checked; saveState(); });

  guardarBtn.addEventListener("click", () => {
    saveState();
    confirmText.innerText = "Configuración guardada correctamente.";
    modalConfirm.show();
  });

  /* ---------- Inicializar UI ---------- */
  function populateUI() {
    horaInicio.value = state.horario.inicio;
    horaFin.value = state.horario.fin;
    limiteNormal.value = state.limites.normal;
    limiteUrgente.value = state.limites.urgente;
    activarCorreoSupervisor.checked = state.activarCorreo;
    renderDias();
    renderPlantillas();
  }

  populateUI();
});
