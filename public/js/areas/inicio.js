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

// ======================
// Variables globales
// ======================
let mostrarCantidad = 10;
let offset = 0;
let ordenActual = 'reciente';
let hayMasSolicitudes = true;

// ======================
// Crear gráfica de dona
// ======================
function crearGraficaDona(pendiente, enProceso, atendida) {
    const donutElement = document.querySelector('.donut');
    if (!donutElement) return;

    const total = pendiente + enProceso + atendida;
    if (total === 0) {
        donutElement.style.background = '#e0e0e0';
        return;
    }

    const pendienteDeg = (pendiente / total) * 360;
    const enProcesoDeg = (enProceso / total) * 360;

    const colorPendiente = '#6fa578';
    const colorEnProceso = '#bfe0d1';
    const colorAtendida = '#b0ddea';

    let gradiente = `conic-gradient(
        ${colorPendiente} 0deg ${pendienteDeg}deg,
        ${colorEnProceso} ${pendienteDeg}deg ${pendienteDeg + enProcesoDeg}deg,
        ${colorAtendida} ${pendienteDeg + enProcesoDeg}deg 360deg
    )`;

    donutElement.style.background = gradiente;
}

// ======================
// Cargar estadísticas
// ======================
async function cargarEstadisticas() {
    try {
        const response = await fetch('/areas/estadisticas');
        const data = await response.json();

        document.querySelector('.numero').textContent = data.total;

        crearGraficaDona(data.mantenimiento, data.computo, data.recursos);

        const donutWrapDiv = document.querySelectorAll('.donut-wrap > div')[1];
        if (donutWrapDiv) {
            donutWrapDiv.innerHTML = `
                <div style="font-weight:900; font-size:22px; color:var(--azul-oscuro);">
                    Actividad reciente
                </div>
                <div style="font-size:16px; color:var(--gris-letras); margin-top:8px;">
                    <div style="margin:6px 0;"><span style="display:inline-block;width:10px;height:10px;background:#6fa578;border-radius:50%;margin-right:8px;"></span>${data.porcentajes.mantenimiento}% Pendiente</div>
                    <div style="margin:6px 0;"><span style="display:inline-block;width:10px;height:10px;background:#bfe0d1;border-radius:50%;margin-right:8px;"></span>${data.porcentajes.computo}% En proceso</div>
                    <div style="margin:6px 0;"><span style="display:inline-block;width:10px;height:10px;background:#b0ddea;border-radius:50%;margin-right:8px;"></span>${data.porcentajes.recursos}% Atendidas</div>
                </div>
            `;
        }

    } catch (error) {
        console.error('Error al cargar estadísticas:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudieron cargar las estadísticas',
            confirmButtonColor: '#82b48e'
        });
    }
}

// ======================
// Cargar solicitudes
// ======================
async function cargarSolicitudes(reset = false) {
    if (reset) {
        offset = 0;
        hayMasSolicitudes = true;
    }

    try {
        const response = await fetch(`/areas/solicitudes/listar?orden=${ordenActual}&limite=${mostrarCantidad}&offset=${offset}`);
        const data = await response.json();

        const body = document.getElementById('listBody');
        
        if (reset) {
            body.innerHTML = '';
        }

        if (data.solicitudes.length === 0 && reset) {
            body.innerHTML = '<div class="text-center py-5"><i class="bi bi-inbox" style="font-size:48px;color:#999;"></i><p class="mt-3">No hay solicitudes</p></div>';
            return;
        }

        data.solicitudes.forEach(solicitud => {
            body.appendChild(crearFila(solicitud));
        });

        hayMasSolicitudes = data.hayMas;
        offset += data.solicitudes.length;

        actualizarBotonMostrarMas();

    } catch (error) {
        console.error('Error al cargar solicitudes:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudieron cargar las solicitudes',
            confirmButtonColor: '#82b48e'
        });
    }
}

// ======================
// Crear fila de solicitud
// ======================
function crearFila(solicitud) {
    const container = document.createElement('div');
    container.className = 'row-item';
    
    const iconoUrgente = solicitud.es_urgente ? '<i class="bi bi-exclamation-circle-fill me-2 text-danger"></i>' : '';
    
    container.innerHTML = `
        <div style="display:flex; align-items:center; width:100%;">
            <div style="width:35%; padding-left:20px;">
                ${iconoUrgente}<span class="folio">${solicitud.folio}</span>
                <div class="fecha">${solicitud.fecha}</div>
            </div>
            <div style="width:40%; text-align:center;">
                <div style="font-weight:600; color:#033653; font-size:15px;">${solicitud.fecha_completa}</div>
                <div style="font-size:13px; color:#8a8a8a; margin-top:2px;">Área: ${solicitud.area}</div>
            </div>
            <div style="width:25%; text-align:center; display:flex; flex-direction:column; align-items:center;">
                <div class="estatus ${solicitud.estado_clase}">${solicitud.estado}</div>
                <button class="btn btn-sm mt-2" style="background:transparent; color:#3871c1; border:none; font-weight:600; cursor:pointer;" onclick="verDetalle(${solicitud.id})">Ver</button>
            </div>
        </div>
    `;
    return container;
}

// ======================
// Actualizar botón mostrar más
// ======================
function actualizarBotonMostrarMas() {
    const btn = document.getElementById('mostrarMasBtn');
    if (!btn) return;
    
    if (!hayMasSolicitudes) {
        btn.innerHTML = 'No hay más solicitudes';
        btn.style.cursor = 'default';
        btn.style.opacity = '.7';
    } else {
        btn.innerHTML = 'Mostrar más solicitudes <i class="bi bi-chevron-down"></i>';
        btn.style.cursor = 'pointer';
        btn.style.opacity = '1';
    }
}

// ======================
// Ver detalle con diseño mejorado
// ======================
async function verDetalle(id) {
    const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
    const detalleContent = document.getElementById('detalleContent');

    detalleContent.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
        </div>
    `;
    modal.show();

    try {
        const response = await fetch(`/areas/solicitudes/${id}/detalle`);
        const solicitud = await response.json();

        const urgente = solicitud.es_urgente ? '<span class="badge bg-danger ms-2">URGENTE</span>' : '';
        
        let imagenHTML = '';
        if (solicitud.imagen) {
            imagenHTML = `
                <div class="detalle-item">
                    <strong>Imagen:</strong><br>
                    <img src="${solicitud.imagen}" class="img-fluid" alt="Evidencia">
                </div>
            `;
        }

        detalleContent.innerHTML = `
            <div class="detalle-item">
                <strong>Folio:</strong>
                <p>${solicitud.folio} ${urgente}</p>
            </div>
            <div class="detalle-item">
                <strong>Usuario:</strong>
                <p>${solicitud.usuario}</p>
            </div>
            <div class="detalle-item">
                <strong>Área:</strong>
                <p>${solicitud.area}</p>
            </div>
            <div class="detalle-item">
                <strong>Tipo:</strong>
                <p>${solicitud.tipo_solicitud || 'N/A'}</p>
            </div>
            <div class="detalle-item">
                <strong>Estado:</strong>
                <p><span class="estatus ${getEstadoClase(solicitud.estado)}">${solicitud.estado}</span></p>
            </div>
            <div class="detalle-item">
                <strong>Fecha elaboración:</strong>
                <p>${solicitud.fecha_elaboracion}</p>
            </div>
            <div class="detalle-item">
                <strong>Fecha creación:</strong>
                <p>${solicitud.fecha_creacion}</p>
            </div>
            <div class="detalle-item">
                <strong>Descripción:</strong>
                <p>${solicitud.descripcion || 'Sin descripción'}</p>
            </div>
            ${imagenHTML}
        `;

    } catch (error) {
        console.error('Error al cargar detalle:', error);
        detalleContent.innerHTML = '<div class="alert alert-danger">Error al cargar el detalle</div>';
    }
}

function getEstadoClase(estado) {
    const estadoLower = estado.toLowerCase();
    if (estadoLower.includes('pendiente')) return 'pendiente';
    if (estadoLower.includes('proceso')) return 'en-proceso';
    if (estadoLower.includes('atend')) return 'completado';
    return 'pendiente';
}

// ======================
// Ordenar
// ======================
function ordenarPorReciente() {
    ordenActual = ordenActual === 'reciente' ? 'antiguo' : 'reciente';
    
    const btn = document.getElementById('ordenarBtn');
    btn.textContent = ordenActual === 'reciente' ? 'Reciente' : 'Antiguo';
    
    cargarSolicitudes(true);
}

// ======================
// Eventos
// ======================
document.addEventListener('DOMContentLoaded', () => {
    cargarEstadisticas();
    cargarSolicitudes();

    const mostrarMasBtn = document.getElementById('mostrarMasBtn');
    if (mostrarMasBtn) {
        mostrarMasBtn.addEventListener('click', function() {
            if (!hayMasSolicitudes) return;
            cargarSolicitudes(false);
        });
    }

    const ordenarBtn = document.getElementById('ordenarBtn');
    if (ordenarBtn) {
        ordenarBtn.style.cursor = 'pointer';
        ordenarBtn.addEventListener('click', ordenarPorReciente);
    }

    const btnPrint = document.getElementById('btnPrint');
    if (btnPrint) {
        btnPrint.addEventListener('click', function() {
            window.print();
        });
    }

    const btnShare = document.getElementById('btnShare');
    if (btnShare) {
        btnShare.addEventListener('click', async function() {
            const shareData = {
                title: 'Lista de solicitudes - SIGMAT',
                text: 'Revisa la lista de solicitudes.',
                url: window.location.href
            };

            if (navigator.share) {
                try {
                    await navigator.share(shareData);
                } catch (err) {
                    console.warn('Compartir cancelado', err);
                }
            } else {
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    Swal.fire({
                        icon: 'success',
                        title: 'Enlace copiado',
                        text: 'El enlace ha sido copiado al portapapeles',
                        confirmButtonColor: '#82b48e',
                        timer: 2000
                    });
                } catch (e) {
                    prompt('Copia este enlace:', window.location.href);
                }
            }
        });
    }

    const btnHamburger = document.getElementById('btn-hamburger');
    const sidebar = document.getElementById('sidebar');
    if (btnHamburger && sidebar) {
        btnHamburger.addEventListener('click', () => sidebar.classList.toggle('show'));
    }
});