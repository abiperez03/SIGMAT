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
  const form = document.getElementById("perfilForm");
  const actionBtn = document.getElementById("actionBtn");
  const inputs = form.querySelectorAll(".editable");

  let editMode = true; // al inicio se puede poner en false si ya hay datos precargados

  // Inicializar modo
  toggleMode(editMode);

  // Acción principal
  actionBtn.addEventListener("click", () => {
    if (editMode) {
      // Guardar
      const datos = {};
      inputs.forEach((input) => (datos[input.id] = input.value));
      console.log("Datos guardados:", datos);

      editMode = false;
      toggleMode(editMode);
      actionBtn.textContent = "Editar";
    } else {
      // Editar
      editMode = true;
      toggleMode(editMode);
      actionBtn.textContent = "Guardar";
    }
  });

  function toggleMode(editable) {
    inputs.forEach((input) => {
      input.disabled = !editable;
    });
  }
});

// ============================
// FIRMA DIGITAL
// ============================
const canvas = document.getElementById("signaturePad");
const ctx = canvas.getContext("2d");
let drawing = false;

// Ajustar tamaño dinámico al contenedor
function resizeCanvas() {
  const data = canvas.toDataURL(); // guarda lo que había
  canvas.width = canvas.offsetWidth;
  canvas.height = 200;
  const img = new Image();
  img.src = data;
  img.onload = () => ctx.drawImage(img, 0, 0);
}
window.addEventListener("resize", resizeCanvas);
resizeCanvas();

function startDraw(e) {
  drawing = true;
  ctx.beginPath();
  ctx.moveTo(getX(e), getY(e));
}

function draw(e) {
  if (!drawing) return;
  ctx.lineWidth = 2;
  ctx.lineCap = "round";
  ctx.strokeStyle = "#000";
  ctx.lineTo(getX(e), getY(e));
  ctx.stroke();
}

function stopDraw() {
  drawing = false;
  ctx.closePath();
}

function getX(e) {
  return e.clientX
    ? e.clientX - canvas.getBoundingClientRect().left
    : e.touches[0].clientX - canvas.getBoundingClientRect().left;
}

function getY(e) {
  return e.clientY
    ? e.clientY - canvas.getBoundingClientRect().top
    : e.touches[0].clientY - canvas.getBoundingClientRect().top;
}

// Eventos para mouse
canvas.addEventListener("mousedown", startDraw);
canvas.addEventListener("mousemove", draw);
canvas.addEventListener("mouseup", stopDraw);
canvas.addEventListener("mouseout", stopDraw);

// Eventos para touch
canvas.addEventListener("touchstart", startDraw);
canvas.addEventListener("touchmove", draw);
canvas.addEventListener("touchend", stopDraw);

// Botón limpiar firma
document.getElementById("clearSignature").addEventListener("click", () => {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
});

  // ============================
  // FOTO DE PERFIL
  // ============================
  const uploadBtn = document.getElementById("uploadBtn");
  const fileInput = document.getElementById("fileInput");
  const profileImg = document.getElementById("profileImg");

  // Al hacer clic en el botón, abrimos el input oculto
  uploadBtn.addEventListener("click", () => fileInput.click());

  // Cuando se selecciona una imagen
  fileInput.addEventListener("change", () => {
    const file = fileInput.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = e => {
        profileImg.src = e.target.result; // Muestra la imagen seleccionada
      };
      reader.readAsDataURL(file);
    }
  });
