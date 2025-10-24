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

// === Folio placeholder (simulación) ===
if (!localStorage.getItem("folioCounter"))
  localStorage.setItem("folioCounter", "2");

const tipoSelect = document.querySelector("select.form-select"); // tu select no tenía id
const folioBadge = document.getElementById("folioBadge");
const inputImagen = document.querySelector('input[type="file"]'); // tu input file
const firmaPreview = document.getElementById("firmaPreview");
const btnOpenSignature = document.getElementById("btn-firma"); // en tu HTML sí está como btn-firma
const signatureCanvas = document.getElementById("signatureCanvas");
const clearSignatureBtn = document.getElementById("clearSignatureBtn");
const saveSignatureBtn = document.getElementById("saveSignatureBtn");
const formSolicitud = document.querySelector("form"); // tu <form> no tenía id
const signatureModal = new bootstrap.Modal(document.getElementById("signatureModal"));

function updateFolio() {
  const counter = parseInt(localStorage.getItem("folioCounter") || "2", 10);
  const tipo =
    tipoSelect.value === "Mantenimiento"
      ? "F"
      : tipoSelect.value === "Centro de cómputo"
      ? "C"
      : "R";
  // Folio en formato F01M, C01M, etc.
  folioBadge.textContent = `${tipo}${String(counter).padStart(2, "0")}M`;
}
updateFolio();
tipoSelect.addEventListener("change", updateFolio);

// === Imagen preview al seleccionar archivo ===
inputImagen.addEventListener("change", function (e) {
  const file = e.target.files[0];
  if (!file) {
    return;
  }
  const url = URL.createObjectURL(file);
  const preview = document.createElement("img");
  preview.src = url;
  preview.className = "mt-2 border rounded";
  preview.style.maxHeight = "120px";

  // Quitar previas si había
  if (inputImagen.nextSibling) {
    inputImagen.parentNode.querySelectorAll("img").forEach((el) => el.remove());
  }
  inputImagen.parentNode.appendChild(preview);
});

// === Firma ===
const ctx = signatureCanvas.getContext("2d");
let drawing = false;
let lastX = 0,
  lastY = 0;

function resizeCanvas() {
  const ratio = Math.max(window.devicePixelRatio || 1, 1);
  const rect = signatureCanvas.getBoundingClientRect();
  signatureCanvas.width = rect.width * ratio;
  signatureCanvas.height = rect.height * ratio;
  ctx.scale(ratio, ratio);
  ctx.lineWidth = 2.5;
  ctx.lineJoin = "round";
  ctx.lineCap = "round";
  ctx.strokeStyle = "#111";
}

//  Botón Firmar
btnOpenSignature.addEventListener("click", () => {
  const firmaGuardada = localStorage.getItem("firmaUsuario");
  if (firmaGuardada) {
    // Ya hay firma en el perfil → mostrarla
    firmaPreview.src = firmaGuardada;
    firmaPreview.classList.remove("d-none");
  } else {
    // No hay firma → abrir modal
    signatureModal.show();
    setTimeout(resizeCanvas, 150);
    ctx.clearRect(0, 0, signatureCanvas.width, signatureCanvas.height);
  }
});

function getPos(e) {
  const rect = signatureCanvas.getBoundingClientRect();
  if (e.touches && e.touches[0]) {
    return {
      x: e.touches[0].clientX - rect.left,
      y: e.touches[0].clientY - rect.top,
    };
  } else {
    return { x: e.clientX - rect.left, y: e.clientY - rect.top };
  }
}

signatureCanvas.addEventListener("mousedown", (e) => {
  drawing = true;
  const pos = getPos(e);
  lastX = pos.x;
  lastY = pos.y;
});
signatureCanvas.addEventListener(
  "touchstart",
  (e) => {
    e.preventDefault();
    drawing = true;
    const pos = getPos(e);
    lastX = pos.x;
    lastY = pos.y;
  },
  { passive: false }
);

function drawLineTo(x, y) {
  ctx.beginPath();
  ctx.moveTo(lastX, lastY);
  ctx.lineTo(x, y);
  ctx.stroke();
  lastX = x;
  lastY = y;
}

signatureCanvas.addEventListener("mousemove", (e) => {
  if (!drawing) return;
  const pos = getPos(e);
  drawLineTo(pos.x, pos.y);
});
signatureCanvas.addEventListener(
  "touchmove",
  (e) => {
    if (!drawing) return;
    const pos = getPos(e);
    drawLineTo(pos.x, pos.y);
  },
  { passive: false }
);

document.addEventListener("mouseup", () => {
  drawing = false;
});
signatureCanvas.addEventListener("touchend", () => {
  drawing = false;
});

clearSignatureBtn.addEventListener("click", () => {
  ctx.clearRect(0, 0, signatureCanvas.width, signatureCanvas.height);
});

saveSignatureBtn.addEventListener("click", () => {
  const dataUrl = signatureCanvas.toDataURL("image/png");
  firmaPreview.src = dataUrl;
  firmaPreview.classList.remove("d-none");
  localStorage.setItem("firmaUsuario", dataUrl); //guardar firma
  signatureModal.hide();
});

// === Guardar borrador / Enviar (simulación) ===
formSolicitud.addEventListener("submit", function (e) {
  e.preventDefault();
  const payload = {
    tipo: tipoSelect.value,
    folio: folioBadge.textContent,
    area: document.querySelector("input[placeholder='Área']").value || "", // ajusta si agregas id
    nombre: document.getElementById("nombreSolicitante").value,
    fecha: document.querySelector("input[type='date']").value,
    descripcion: document.querySelector("textarea").value,
    urgente: document.getElementById("urgente").checked,
    firma: localStorage.getItem("firmaUsuario") || null,
  };

  // Simulación: incrementar folio
  const ctr = parseInt(localStorage.getItem("folioCounter") || "2", 10);
  localStorage.setItem("folioCounter", String(ctr + 1));
  updateFolio();

  // Aviso visual
  const toastEl = document.createElement("div");
  toastEl.className = "alert alert-success position-fixed bottom-0 end-0 m-3";
  toastEl.textContent =
    "Solicitud enviada (simulación). Folio generado: " + payload.folio;
  document.body.appendChild(toastEl);
  setTimeout(() => toastEl.remove(), 3000);
});
