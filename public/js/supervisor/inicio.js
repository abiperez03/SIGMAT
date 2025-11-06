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

// ======================
// Variables globales
// ======================
let mostrarCantidad = 10;
let offset = 0;
let ordenActual = "reciente";
let hayMasSolicitudes = true;
let solicitudesData = [];

// ======================
// Crear gráfica de dona dinámica
// ======================
function crearGraficaDona(valores) {
    const donutElement = document.querySelector(".donut");
    if (!donutElement) return;

    const total = valores.reduce((sum, val) => sum + val, 0);

    if (total === 0) {
        donutElement.style.background = "#e0e0e0";
        return;
    }

    const colores = ["#6fa578", "#bfe0d1", "#b0ddea", "#f4a261", "#e76f51"];
    let acumulado = 0;
    let gradiente = "conic-gradient(";

    valores.forEach((valor, index) => {
        const porcentaje = (valor / total) * 100;
        const grados = (porcentaje / 100) * 360;
        const siguienteGrado = acumulado + grados;

        gradiente += `${
            colores[index % colores.length]
        } ${acumulado}deg ${siguienteGrado}deg`;

        if (index < valores.length - 1) {
            gradiente += ", ";
        }

        acumulado = siguienteGrado;
    });

    gradiente += ")";
    donutElement.style.background = gradiente;
}

// ======================
// Cargar estadísticas
// ======================
function cargarEstadisticas() {
    try {
        const smallStats = document.querySelectorAll(".small-stat .num");
        let valores = [];

        smallStats.forEach((stat) => {
            valores.push(parseInt(stat.textContent) || 0);
        });

        crearGraficaDona(valores);
    } catch (error) {
        console.error("Error al cargar estadísticas:", error);
    }
}

// ======================
// Ver detalle con modal mejorado
// ======================
window.verDetalle = async function (folio, id) {
    const modal = new bootstrap.Modal(document.getElementById("detalleModal"));
    const detalleContent = document.getElementById("detalleContent");

    detalleContent.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
        </div>
    `;
    modal.show();

    try {
        const response = await fetch(`/supervisor/solicitudes/${id}/detalle`, {
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                Accept: "application/json",
            },
        });

        const data = await response.json();

        if (data.success) {
            const solicitud = data.solicitud;
            const urgente = solicitud.es_urgente
                ? '<span class="badge bg-danger ms-2">URGENTE</span>'
                : "";

            let imagenHTML = "";
            if (solicitud.imagen_url) {
                imagenHTML = `
                    <div class="detalle-item">
                        <strong>Imagen:</strong><br>
                        <img src="${solicitud.imagen_url}" class="img-fluid" alt="Evidencia">
                    </div>
                `;
            }

            let firmaHTML = "";
            if (solicitud.firma_url) {
                firmaHTML = `
                    <div class="detalle-item">
                        <strong>Firma del solicitante:</strong><br>
                        <img src="${solicitud.firma_url}" class="img-fluid" alt="Firma" style="max-height: 100px;">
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
                    <p>${solicitud.usuario.nombre}</p>
                </div>
                <div class="detalle-item">
                    <strong>Correo:</strong>
                    <p>${solicitud.usuario.correo}</p>
                </div>
                <div class="detalle-item">
                    <strong>Área:</strong>
                    <p>${solicitud.area}</p>
                </div>
                <div class="detalle-item">
                    <strong>Tipo:</strong>
                    <p>${solicitud.tipo_solicitud || "N/A"}</p>
                </div>
                <div class="detalle-item">
                    <strong>Estado:</strong>
                    <p><span class="estatus ${getEstadoClase(
                        solicitud.estado_valor
                    )}">${solicitud.estado}</span></p>
                </div>
                <div class="detalle-item">
                    <strong>Fecha elaboración:</strong>
                    <p>${solicitud.fecha_elaboracion}</p>
                </div>
                <div class="detalle-item">
                    <strong>Fecha creación:</strong>
                    <p>${solicitud.created_at}</p>
                </div>
                <div class="detalle-item">
                    <strong>Descripción:</strong>
                    <p>${solicitud.descripcion || "Sin descripción"}</p>
                </div>
                ${imagenHTML}
                ${firmaHTML}
            `;
        } else {
            detalleContent.innerHTML =
                '<div class="alert alert-danger">Error al cargar el detalle</div>';
        }
    } catch (error) {
        console.error("Error:", error);
        detalleContent.innerHTML =
            '<div class="alert alert-danger">Error de conexión</div>';
    }
};

function getEstadoClase(estado) {
    if (estado === "pendiente") return "pendiente";
    if (estado === "en_proceso") return "en-proceso";
    if (estado === "atendida") return "completado";
    return "pendiente";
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
        const response = await fetch(
            `/supervisor/solicitudes/listar?limite=${mostrarCantidad}&offset=${offset}`,
            {
                headers: {
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                    Accept: "application/json",
                },
            }
        );

        const data = await response.json();

        if (data.success) {
            const body = document.getElementById("listBody");

            if (reset) {
                body.innerHTML = "";
            }

            if (data.solicitudes.length === 0 && reset) {
                body.innerHTML =
                    '<div class="text-center py-5"><i class="bi bi-inbox" style="font-size:48px;color:#999;"></i><p class="mt-3">No hay solicitudes</p></div>';
                return;
            }

            data.solicitudes.forEach((solicitud) => {
                body.appendChild(crearFila(solicitud));
            });

            hayMasSolicitudes = data.hasMore;
            offset += data.solicitudes.length;

            actualizarBotonMostrarMas();
        }
    } catch (error) {
        console.error("Error al cargar solicitudes:", error);
    }
}

// ======================
// Crear fila de solicitud
// ======================
function crearFila(solicitud) {
    const container = document.createElement("div");
    container.className = "row-item";

    const iconoUrgente = solicitud.es_urgente
        ? '<i class="bi bi-exclamation-circle-fill me-2 text-danger"></i>'
        : "";

    container.innerHTML = `
        <div class="left" style="width:75%;">
            <div style="min-width:110px;">
                ${iconoUrgente}<span class="folio">${solicitud.folio}</span>
            </div>
            <div style="flex:1">
                <div style="font-weight:600; color:#8a8a8a;">${solicitud.fecha}</div>
                <div style="font-size:13px; color:#8a8a8a;">Área: ${solicitud.area}</div>
            </div>
        </div>
        <div style="width:23%; text-align:right;">
            <div class="estatus ${solicitud.estado_clase}">${solicitud.estado_texto}</div>
            <div style="margin-top:8px;">
                <button class="btn btn-sm" style="background:transparent; color:#3871c1; border:none; font-weight:600; cursor:pointer;" onclick="verDetalle('${solicitud.folio}', ${solicitud.id})">Ver</button>
            </div>
        </div>
    `;
    return container;
}

// ======================
// Actualizar botón mostrar más
// ======================
function actualizarBotonMostrarMas() {
    const btn = document.getElementById("mostrarMasBtn");
    if (!btn) return;

    if (!hayMasSolicitudes) {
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
// Ordenar
// ======================
function ordenarPorReciente() {
    ordenActual = ordenActual === "reciente" ? "antiguo" : "reciente";
    const btn = document.getElementById("ordenarBtn");
    btn.textContent = ordenActual === "reciente" ? "Reciente" : "Antiguo";
    cargarSolicitudes(true);
}

// ======================
// Eventos
// ======================
document.addEventListener("DOMContentLoaded", () => {
    cargarEstadisticas();

    const mostrarMasBtn = document.getElementById("mostrarMasBtn");
    if (mostrarMasBtn) {
        mostrarMasBtn.addEventListener("click", function () {
            if (!hayMasSolicitudes) return;
            cargarSolicitudes(false);
            const listTable = document.querySelector(".list-table");
            if (listTable) {
                listTable.style.boxShadow = "0 10px 30px rgba(3,54,83,0.06)";
                setTimeout(() => (listTable.style.boxShadow = "none"), 900);
            }
        });
    }

    const ordenarBtn = document.getElementById("ordenarBtn");
    if (ordenarBtn) {
        ordenarBtn.style.cursor = "pointer";
        ordenarBtn.addEventListener("click", ordenarPorReciente);
    }

    const btnPrint = document.getElementById("btnPrint");
    if (btnPrint) {
        btnPrint.addEventListener("click", function () {
            window.print();
        });
    }

    const btnShare = document.getElementById("btnShare");
    if (btnShare) {
        btnShare.addEventListener("click", async function () {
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
                    Swal.fire({
                        icon: "success",
                        title: "Enlace copiado",
                        text: "El enlace ha sido copiado al portapapeles",
                        confirmButtonColor: "#82b48e",
                        timer: 2000,
                    });
                } catch (e) {
                    prompt("Copia este enlace:", window.location.href);
                }
            }
        });
    }

    const btnHamburger = document.getElementById("btn-hamburger");
    const sidebar = document.getElementById("sidebar");
    if (btnHamburger && sidebar) {
        btnHamburger.addEventListener("click", () =>
            sidebar.classList.toggle("show")
        );
    }
});
