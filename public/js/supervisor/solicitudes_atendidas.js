console.log("✅ Script inicio.js cargado correctamente");

// Manejo del menú, activación y búsqueda.
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("btn-hamburger");
    const menuItems = document.querySelectorAll("#menu .menu-item");
    const btnSearch = document.getElementById("btn-search");
    const searchInput = document.getElementById("search-input");
    const searchModal = document.getElementById("searchModal")
        ? new bootstrap.Modal(document.getElementById("searchModal"))
        : null;
    const searchResultText = document.getElementById("searchResultText");

    // 1) Menu active state
    menuItems.forEach((item) => {
        item.addEventListener("click", function () {
            menuItems.forEach((i) => i.classList.remove("active"));
            this.classList.add("active");
        });
    });

    // 2) Botón hamburger
    if (hamburger) {
        hamburger.addEventListener("click", function () {
            sidebar.classList.toggle("mobile-open");
        });
    }

    // 3) Click fuera del sidebar
    document.addEventListener("click", function (e) {
        const target = e.target;
        const isClickInsideSidebar =
            sidebar.contains(target) ||
            (hamburger && hamburger.contains(target));
        if (window.innerWidth <= 767 && !isClickInsideSidebar) {
            sidebar.classList.remove("mobile-open");
        }
    });

    // 4) Búsqueda
    if (btnSearch) {
        btnSearch.addEventListener("click", function () {
            const query = searchInput ? searchInput.value.trim() : "";
            if (searchResultText) {
                searchResultText.textContent = !query
                    ? "Escribe algo para buscar."
                    : `Buscando: "${query}"`;
            }
            if (searchModal) searchModal.show();
        });
    }

    // 5) Soporte touch
    let touchStartX = 0;
    sidebar.addEventListener("touchstart", (e) => {
        touchStartX = e.touches[0].clientX;
    });

    // 6) Expandir/cerrar sidebar hover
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

//---------------------------------------------------------------------------------------------------------------

//TERMINA CODIGO PARA MENU----------------------------------------------------------------------------------------------

// ================================================
// SIGMAT - Solicitudes Atendidas JavaScript (SUPERVISOR)
// ================================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Iniciando sistema de Solicitudes Atendidas (Supervisor)...');
    
    // Inicializar componentes
    inicializarBusqueda();
    inicializarOrdenamiento();
    inicializarBotonesVer();
    
    console.log('✅ Sistema iniciado correctamente');
});

// ================================================
// NORMALIZACIÓN DE TEXTO
// ================================================

function normalizeText(text) {
    return text
        .toString()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase()
        .trim();
}

// ================================================
// PARSEO DE FECHAS
// ================================================

function parseSpanishDate(text) {
    if (!text) return new Date(NaN);
    let t = normalizeText(text).replace(/,/g, '').replace(/\s+de\s+/g, ' ').replace(/\s+/g, ' ').trim();
    const months = {
        'enero':0,'febrero':1,'marzo':2,'abril':3,'mayo':4,'junio':5,
        'julio':6,'agosto':7,'septiembre':8,'setiembre':8,'octubre':9,'noviembre':10,'diciembre':11
    };
    
    // yyyy-mm-dd
    if (/^\d{4}-\d{2}-\d{2}$/.test(t)) return new Date(t);
    
    // dd/mm/yyyy
    if (/^\d{1,2}\/\d{1,2}\/\d{4}$/.test(t)) {
        const [d,m,y] = t.split('/');
        return new Date(parseInt(y), parseInt(m)-1, parseInt(d));
    }
    
    // dd mes yyyy
    const parts = t.split(' ');
    for (let i=0;i<parts.length;i++){
        if (months.hasOwnProperty(parts[i])) {
            const m = months[parts[i]];
            let day = parseInt(parts[i-1]) || null;
            let year = parseInt(parts[i+1]) || null;
            if (day && year) return new Date(year, m, day);
        }
    }
    return new Date(NaN);
}

// ================================================
// BÚSQUEDA
// ================================================

function inicializarBusqueda() {
    const buscarInput = document.getElementById('buscar');
    const tbody = document.getElementById('tablaSolicitudes');
    
    if (!buscarInput || !tbody) return;
    
    buscarInput.addEventListener('keyup', () => {
        const q = normalizeText(buscarInput.value);
        tbody.querySelectorAll('tr').forEach(tr => {
            const rowText = normalizeText(tr.textContent);
            tr.style.display = rowText.includes(q) ? '' : 'none';
        });
    });
    
    console.log('✅ Búsqueda inicializada');
}

// ================================================
// ORDENAMIENTO
// ================================================

function inicializarOrdenamiento() {
    const ordenarEl = document.getElementById('ordenar');
    const tbody = document.getElementById('tablaSolicitudes');
    
    if (!ordenarEl || !tbody) return;
    
    let orderDesc = true;
    
    function sortTable(desc = true) {
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const dateCol = 2; // columna Fecha de solicitud
        
        rows.sort((a,b) => {
            const da = parseSpanishDate(a.cells[dateCol].innerText.trim());
            const db = parseSpanishDate(b.cells[dateCol].innerText.trim());
            return desc ? db - da : da - db;
        });
        
        rows.forEach(r => tbody.appendChild(r));
    }
    
    ordenarEl.addEventListener('click', e => {
        e.preventDefault();
        orderDesc = !orderDesc;
        ordenarEl.textContent = orderDesc ? 'Reciente ▼' : 'Antiguo ▲';
        sortTable(orderDesc);
    });
    
    // Orden inicial
    sortTable(orderDesc);
    
    console.log('✅ Ordenamiento inicializado');
}

// ================================================
// BOTÓN VER - MODAL DETALLE
// ================================================

function inicializarBotonesVer() {
    const botonesVer = document.querySelectorAll('.btn-ver');
    
    botonesVer.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const solicitudId = this.getAttribute('data-id');
            cargarDetalleSolicitud(solicitudId);
        });
    });
    
    console.log('✅ Botones Ver inicializados');
}

async function cargarDetalleSolicitud(solicitudId) {
    try {
        console.log(`📄 Cargando detalle de solicitud #${solicitudId}...`);
        
        const response = await fetch(`/supervisor/solicitudes/${solicitudId}/detalle`);
        
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message || 'Error al cargar solicitud');
        }
        
        const data = result.solicitud;
        
        // Llenar los campos del modal
        document.querySelector('#modalVer input[name="area"]').value = data.area || 'N/A';
        document.querySelector('#modalVer input[name="folio"]').value = data.folio || 'N/A';
        document.querySelector('#modalVer input[name="solicitante"]').value = data.usuario.nombre || 'N/A';
        document.querySelector('#modalVer input[name="tipo_solicitud"]').value = data.tipo_solicitud || 'N/A';
        document.querySelector('#modalVer input[name="fecha"]').value = data.fecha_elaboracion || 'N/A';
        document.querySelector('#modalVer textarea[name="descripcion"]').value = data.descripcion || 'Sin descripción';
        
        // Mostrar imagen si existe
        const imagenContainer = document.querySelector('#modalVer .imagen-container');
        if(data.imagen_url) {
            imagenContainer.innerHTML = `<img src="${data.imagen_url}" class="img-fluid" alt="Imagen adjunta">`;
        } else {
            imagenContainer.innerHTML = '<i class="bi bi-image fs-1 text-muted"></i><p class="text-muted mt-2">Sin imagen</p>';
        }
        
        console.log('✅ Detalle cargado correctamente');
        
    } catch (error) {
        console.error('❌ Error al cargar detalle:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo cargar los detalles de la solicitud',
            confirmButtonColor: '#3871c1'
        });
    }
}

console.log('📦 Script de Solicitudes Atendidas (Supervisor) cargado completamente');