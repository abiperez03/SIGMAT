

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

//TERMINA CODIGO PARA MENU----------------------------------------------------------------------------------------------

// ================================================
// SIGMAT - Solicitudes Prioritarias JavaScript
// Adaptado a la estructura existente
// ================================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Iniciando sistema de Solicitudes Prioritarias...');
    
    // Inicializar componentes
    inicializarBusqueda();
    inicializarOrdenamiento();
    inicializarFiltros();
    inicializarBotonesVer();
    inicializarBotonesFirmar();
    inicializarCambioEstado();
    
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
        const dateCol = 2; // columna Fecha
        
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
// FILTRO POR ESTADO
// ================================================

function inicializarFiltros() {
    const filtroEstado = document.getElementById('filtro-estado');
    const tbody = document.getElementById('tablaSolicitudes');
    
    if (!filtroEstado || !tbody) return;
    
    filtroEstado.addEventListener('change', () => {
        const estadoSeleccionado = filtroEstado.value;
        
        tbody.querySelectorAll('tr').forEach(tr => {
            const estadoFila = tr.dataset.estado;
            
            if (estadoSeleccionado === 'todas' || estadoFila === estadoSeleccionado) {
                tr.style.display = '';
            } else {
                tr.style.display = 'none';
            }
        });
    });
    
    console.log('✅ Filtros inicializados');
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
        
        const response = await fetch(`/areas/solicitudes/${solicitudId}/detalle`);
        
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status}`);
        }
        
        const data = await response.json();
        
        // Llenar los campos del modal
        document.querySelector('#modalVer input[name="area"]').value = data.area || 'N/A';
        document.querySelector('#modalVer input[name="folio"]').value = data.folio || 'N/A';
        document.querySelector('#modalVer input[name="solicitante"]').value = data.usuario || 'N/A';
        document.querySelector('#modalVer input[name="tipo_solicitud"]').value = data.tipo_solicitud || 'N/A';
        document.querySelector('#modalVer input[name="fecha"]').value = data.fecha_elaboracion || 'N/A';
        document.querySelector('#modalVer input[name="estado"]').value = data.estado || 'N/A';
        document.querySelector('#modalVer textarea[name="descripcion"]').value = data.descripcion || 'Sin descripción';
        
        // Mostrar imagen si existe
        const imagenContainer = document.querySelector('#modalVer .imagen-container');
        if(data.imagen) {
            imagenContainer.innerHTML = `<img src="${data.imagen}" class="img-fluid" alt="Imagen adjunta">`;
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

// ================================================
// CAMBIAR ESTADO
// ================================================

function inicializarCambioEstado() {
    const selectsEstado = document.querySelectorAll('.estado-select');
    
    selectsEstado.forEach(select => {
        select.addEventListener('change', async function(e) {
            const nuevoEstado = this.value;
            const estadoAnterior = this.dataset.estadoActual;
            const solicitudId = this.dataset.id;
            
            if (nuevoEstado === estadoAnterior) {
                return;
            }
            
            // Confirmar cambio con SweetAlert
            const resultado = await Swal.fire({
                title: '¿Cambiar estado?',
                text: `Se cambiará el estado de la solicitud a "${formatearEstado(nuevoEstado)}"`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3871c1',
                cancelButtonColor: '#8a8a8a',
                confirmButtonText: 'Sí, cambiar',
                cancelButtonText: 'Cancelar'
            });
            
            if (resultado.isConfirmed) {
                await cambiarEstadoSolicitud(solicitudId, nuevoEstado, this);
            } else {
                this.value = estadoAnterior;
            }
        });
    });
    
    console.log('✅ Cambio de estado inicializado');
}

async function cambiarEstadoSolicitud(solicitudId, nuevoEstado, selectElement) {
    try {
        console.log(`🔄 Cambiando estado de solicitud #${solicitudId} a ${nuevoEstado}...`);
        
        Swal.fire({
            title: 'Actualizando...',
            text: 'Cambiando el estado de la solicitud',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        const response = await fetch(`/areas/solicitudes/${solicitudId}/actualizar-estado`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({
                estado: nuevoEstado
            })
        });
        
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            // Actualizar clase del select
            selectElement.className = `form-select form-select-sm estado-select estado-${nuevoEstado}`;
            selectElement.dataset.estadoActual = nuevoEstado;
            
            // Actualizar data-estado de la fila
            const fila = selectElement.closest('tr');
            if (fila) {
                fila.dataset.estado = nuevoEstado;
                
                // Obtener celda de acciones
                const celda = fila.querySelector('.acciones');
                let btnAtender = celda.querySelector('.btn-atender');
                let btnFirmar = celda.querySelector('.btn-firmar');
                
                if (nuevoEstado === 'atendida') {
                    // OCULTAR botón Atender
                    if (btnAtender) {
                        btnAtender.remove();
                    }
                    
                    // MOSTRAR botón Firmar
                    if (!btnFirmar) {
                        const nuevoBtn = document.createElement('button');
                        nuevoBtn.className = 'btn btn-accion btn-firmar';
                        nuevoBtn.dataset.id = solicitudId;
                        nuevoBtn.dataset.bsToggle = 'modal';
                        nuevoBtn.dataset.bsTarget = '#modalFirmar';
                        nuevoBtn.innerHTML = '<i class="bi bi-pen"></i> Firmar';
                        
                        nuevoBtn.addEventListener('click', function() {
                            prepararFirma(solicitudId);
                        });
                        
                        celda.appendChild(nuevoBtn);
                    }
                } else {
                    // MOSTRAR botón Atender
                    if (!btnAtender) {
                        const atenderUrl = `/areas/atender?id=${solicitudId}`;
                        const nuevoBtn = document.createElement('a');
                        nuevoBtn.href = atenderUrl;
                        nuevoBtn.className = 'btn btn-accion btn-atender';
                        nuevoBtn.innerHTML = '<i class="bi bi-wrench"></i> Atender';
                        
                        celda.appendChild(nuevoBtn);
                    }
                    
                    // OCULTAR botón Firmar
                    if (btnFirmar) {
                        btnFirmar.remove();
                    }
                }
            }
            
            Swal.fire({
                icon: 'success',
                title: '¡Actualizado!',
                text: 'El estado de la solicitud ha sido actualizado',
                confirmButtonColor: '#3871c1',
                timer: 2000
            });
            
            console.log('✅ Estado actualizado correctamente');
        } else {
            throw new Error(data.message || 'Error al actualizar el estado');
        }
        
    } catch (error) {
        console.error('❌ Error al cambiar estado:', error);
        
        const estadoAnterior = selectElement.dataset.estadoActual;
        selectElement.value = estadoAnterior;
        
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo actualizar el estado de la solicitud',
            confirmButtonColor: '#3871c1'
        });
    }
}

// ================================================
// BOTÓN FIRMAR
// ================================================

function inicializarBotonesFirmar() {
    const botonesFirmar = document.querySelectorAll('.btn-firmar');
    
    botonesFirmar.forEach(btn => {
        btn.addEventListener('click', function() {
            const solicitudId = this.getAttribute('data-id');
            prepararFirma(solicitudId);
        });
    });
    
    // Evento para confirmar firma
    const btnConfirmar = document.getElementById('btnConfirmarFirma');
    if (btnConfirmar) {
        btnConfirmar.addEventListener('click', function() {
            const solicitudId = document.getElementById('modalFirmar').dataset.solicitudId;
            if (solicitudId) {
                firmarSolicitud(solicitudId);
            }
        });
    }
    
    console.log('✅ Botones Firmar inicializados');
}

function prepararFirma(solicitudId) {
    document.getElementById('modalFirmar').dataset.solicitudId = solicitudId;
    console.log(`📝 Preparando firma para solicitud #${solicitudId}`);
}

async function firmarSolicitud(solicitudId) {
    try {
        console.log(`✍️ Firmando solicitud #${solicitudId}...`);
        
        // Validar que el encargado tenga firma
        if (!TIENE_FIRMA) {
            const resultado = await Swal.fire({
                icon: 'warning',
                title: 'Firma no configurada',
                text: 'Necesitas configurar tu firma digital antes de firmar solicitudes',
                showCancelButton: true,
                confirmButtonColor: '#3871c1',
                cancelButtonColor: '#8a8a8a',
                confirmButtonText: 'Ir a mi cuenta',
                cancelButtonText: 'Cancelar'
            });
            
            if (resultado.isConfirmed) {
                window.location.href = URL_CUENTA;
            }
            return;
        }
        
        // Cerrar modal de firma
        const modalFirmar = bootstrap.Modal.getInstance(document.getElementById('modalFirmar'));
        modalFirmar.hide();
        
        // Mostrar loading
        Swal.fire({
            title: 'Firmando...',
            text: 'Aplicando firma digital a la solicitud',
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        // Petición al servidor
        const response = await fetch(`/areas/solicitudes/${solicitudId}/firmar`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            }
        });
        
        if (!response.ok) {
            throw new Error(`Error HTTP: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            await Swal.fire({
                icon: 'success',
                title: '¡Firmada!',
                text: 'La solicitud ha sido firmada correctamente',
                confirmButtonColor: '#82b48e',
                timer: 2500
            });
            
            console.log('✅ Solicitud firmada correctamente');
        } else {
            throw new Error(data.message || 'Error al firmar la solicitud');
        }
        
    } catch (error) {
        console.error('❌ Error al firmar solicitud:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo firmar la solicitud. Intenta nuevamente',
            confirmButtonColor: '#3871c1'
        });
    }
}

// ================================================
// UTILIDADES
// ================================================

function formatearEstado(estado) {
    const estados = {
        'pendiente': 'Pendiente',
        'en_proceso': 'En Proceso',
        'atendida': 'Atendida'
    };
    return estados[estado] || estado;
}

console.log('📦 Script de Solicitudes Prioritarias cargado completamente');