// Manejo del menú, activación y búsqueda
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("btn-hamburger");
    const menuItems = document.querySelectorAll("#menu .menu-item");

    // 1) Menu active state: ya se maneja con Laravel en el blade
    // Pero si quieres agregar efectos adicionales:
    menuItems.forEach((item) => {
        item.addEventListener("click", function () {
            // Si quieres animaciones adicionales al hacer click
            // puedes agregarlas aquí
        });
    });

    // 2) Botón hamburger (móvil): abrir/cerrar sidebar
    if (hamburger) {
        hamburger.addEventListener("click", function () {
            sidebar.classList.toggle("mobile-open");
        });
    }

    // 3) Si el usuario hace click fuera del sidebar en móvil, cerrarlo
    document.addEventListener("click", function (e) {
        const target = e.target;
        const isClickInsideSidebar =
            sidebar.contains(target) ||
            (hamburger && hamburger.contains(target));

        if (window.innerWidth <= 767 && !isClickInsideSidebar) {
            sidebar.classList.remove("mobile-open");
        }
    });

    // 4) Expandir/cerrar sidebar con hover en escritorio
    sidebar.addEventListener("mouseenter", () => {
        if (window.innerWidth > 767) {
            sidebar.classList.add("expanded");
        }
    });

    sidebar.addEventListener("mouseleave", () => {
        if (window.innerWidth > 767) {
            sidebar.classList.remove("expanded");
        }
    });

    // 5) Ajustes al redimensionar
    window.addEventListener("resize", () => {
        if (window.innerWidth > 767) {
            sidebar.classList.remove("mobile-open");
        }
    });

    // 6) Prevenir comportamiento por defecto en enlaces con #
    const linksWithHash = document.querySelectorAll('a[href="#"]');
    linksWithHash.forEach((link) => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
        });
    });
});

//----------------------------------------------------------------------------------

let mostrarCantidad = 6;
let offset = 0;
let ordenActual = "reciente";
let hayMasSolicitudes = true;
let solicitudesData = [];

// ======================
// Crear gráfica de dona
// ======================
function crearGraficaDona(mantenimiento, computo, recursos) {
    const donutElement = document.querySelector(".donut");
    if (!donutElement) return;

    const total = mantenimiento + computo + recursos;
    if (total === 0) {
        donutElement.style.background = "#e0e0e0";
        return;
    }

    const mantenimientoDeg = (mantenimiento / total) * 360;
    const computoDeg = (computo / total) * 360;

    const colorMantenimiento = "#6fa578";
    const colorComputo = "#bfe0d1";
    const colorRecursos = "#b0ddea";

    let gradiente = `conic-gradient(
        ${colorMantenimiento} 0deg ${mantenimientoDeg}deg,
        ${colorComputo} ${mantenimientoDeg}deg ${
        mantenimientoDeg + computoDeg
    }deg,
        ${colorRecursos} ${mantenimientoDeg + computoDeg}deg 360deg
    )`;

    donutElement.style.background = gradiente;
}

// ======================
// Cargar estadísticas
// ======================
function cargarEstadisticas() {
    try {
        const smallStats = document.querySelectorAll(".small-stat .num");
        let mantenimiento = 0,
            computo = 0,
            recursos = 0;

        if (smallStats.length >= 3) {
            mantenimiento = parseInt(smallStats[0].textContent) || 0;
            computo = parseInt(smallStats[1].textContent) || 0;
            recursos = parseInt(smallStats[2].textContent) || 0;
        }

        crearGraficaDona(mantenimiento, computo, recursos);
    } catch (error) {
        console.error("Error al cargar estadísticas:", error);
    }
}

// ======================
// Cargar solicitudes desde API
// ======================
function cargarSolicitudesDesdeAPI() {
    const orden = ordenActual === "reciente" ? "desc" : "asc";

    fetch("/usuario/solicitudes/listar?orden=" + orden, {
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                .content,
        },
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                solicitudesData = data.data;
                cargarSolicitudes(true);
            }
        })
        .catch((error) => {
            console.error("Error:", error);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudieron cargar las solicitudes",
                confirmButtonColor: "#82b48e",
            });
        });
}

// ======================
// Cargar solicitudes en la tabla
// ======================
function cargarSolicitudes(reset = false) {
    if (reset) {
        offset = 0;
        hayMasSolicitudes = true;
    }

    const body = document.getElementById("listBody");
    if (!body) return;

    if (reset) {
        body.innerHTML = "";
    }

    if (solicitudesData.length === 0 && reset) {
        body.innerHTML =
            '<div class="text-center py-5"><i class="bi bi-inbox" style="font-size:48px;color:#999;"></i><p class="mt-3">No hay solicitudes</p></div>';
        return;
    }

    const solicitudesAMostrar = solicitudesData.slice(
        offset,
        offset + mostrarCantidad
    );

    solicitudesAMostrar.forEach((solicitud) => {
        body.appendChild(crearFila(solicitud));
    });

    hayMasSolicitudes = offset + mostrarCantidad < solicitudesData.length;
    offset += solicitudesAMostrar.length;

    actualizarBotonMostrarMas();
}

// ======================
// Crear fila de solicitud
// ======================
function crearFila(solicitud) {
    const container = document.createElement("div");
    container.className = "row-item";

    const iconoUrgente = solicitud.es_urgente
        ? '<i class="bi bi-exclamation-circle-fill me-2"></i>'
        : "";

    container.innerHTML = `
        <div>
            ${iconoUrgente}<span class="folio">${solicitud.folio}</span>
        </div>
        <div>
            <div style="font-weight:600; color:#033653; font-size:15px;">${solicitud.fecha_elaboracion}</div>
            <div style="font-size:13px; color:#8a8a8a; margin-top:2px;">Área: ${solicitud.area}</div>
        </div>
        <div>
            <div class="estatus ${solicitud.estado_clase}">${solicitud.estado_texto}</div>
            <button class="btn btn-sm mt-2" style="background:transparent; color:#3871c1; border:none; font-weight:600; cursor:pointer;" onclick="verDetalle(${solicitud.id})">Ver</button>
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
// Ver detalle con modal mejorado
// ======================
function verDetalle(id) {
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

    fetch("/usuario/solicitudes/" + id + "/detalle", {
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                .content,
        },
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                mostrarModalDetalle(data.data);
            } else {
                detalleContent.innerHTML =
                    '<div class="alert alert-danger">Error al cargar el detalle</div>';
            }
        })
        .catch((error) => {
            console.error("Error:", error);
            detalleContent.innerHTML =
                '<div class="alert alert-danger">Error de conexión</div>';
        });
}

// ======================
// Mostrar modal con diseño mejorado
// ======================
function mostrarModalDetalle(solicitud) {
    const contenido = document.getElementById("detalleContent");
    if (!contenido) return;

    const urgente = solicitud.es_urgente
        ? '<span class="badge bg-danger ms-2">URGENTE</span>'
        : "";

    let imagenHTML = "";
    if (solicitud.imagen) {
        imagenHTML = `
            <div class="detalle-item">
                <strong>Imagen:</strong><br>
                <img src="${solicitud.imagen}" class="img-fluid" alt="Evidencia">
            </div>
        `;
    }

    contenido.innerHTML = `
        <div class="detalle-item">
            <strong>Folio:</strong>
            <p>${solicitud.folio} ${urgente}</p>
        </div>
        <div class="detalle-item">
            <strong>Tipo:</strong>
            <p>${solicitud.tipo_solicitud}</p>
        </div>
        <div class="detalle-item">
            <strong>Área:</strong>
            <p>${solicitud.area}</p>
        </div>
        <div class="detalle-item">
            <strong>Estado:</strong>
            <p><span class="badge-estado ${getEstadoClase(solicitud.estado)}">${
        solicitud.estado_texto
    }</span></p>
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
            <strong>Última actualización:</strong>
            <p>${solicitud.fecha_actualizacion}</p>
        </div>
        <div class="detalle-item">
            <strong>Descripción:</strong>
            <p>${solicitud.descripcion || "Sin descripción"}</p>
        </div>
        ${imagenHTML}
    `;
}

function getEstadoClase(estado) {
    if (estado === "pendiente") return "pendiente";
    if (estado === "en_proceso") return "en-proceso";
    if (estado === "atendida") return "completado";
    return "pendiente";
}

// ======================
// Ordenar solicitudes
// ======================
function ordenarPorReciente() {
    ordenActual = ordenActual === "reciente" ? "antiguo" : "reciente";
    const btn = document.getElementById("ordenarBtn");
    btn.textContent = ordenActual === "reciente" ? "Reciente" : "Antiguo";
    cargarSolicitudesDesdeAPI();
}

// ======================
// Eventos al cargar
// ======================
document.addEventListener("DOMContentLoaded", () => {
    cargarEstadisticas();
    cargarSolicitudesDesdeAPI();

    const mostrarMasBtn = document.getElementById("mostrarMasBtn");
    if (mostrarMasBtn) {
        mostrarMasBtn.addEventListener("click", function () {
            if (!hayMasSolicitudes) return;
            cargarSolicitudes(false);
        });
    }

    const ordenarBtn = document.getElementById("ordenarBtn");
    if (ordenarBtn) {
        ordenarBtn.style.cursor = "pointer";
        ordenarBtn.addEventListener("click", ordenarPorReciente);
    }

    const btnPrint = document.getElementById("btnPrint");
    if (btnPrint) {
        btnPrint.addEventListener("click", () => window.print());
    }

    const btnShare = document.getElementById("btnShare");
    if (btnShare) {
        btnShare.addEventListener("click", async function () {
            const shareData = {
                title: "Mis solicitudes - SIGMAT",
                text: "Revisa mis solicitudes.",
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
