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

//TERMINA CODIGO PARA MENU----------------------------------------------------------------------------------------------

document.addEventListener("DOMContentLoaded", function () {
    const inputBuscar = document.getElementById("buscar");
    const selectOrdenar = document.getElementById("ordenar");
    const tbody = document.getElementById("tabla-body");

    function normalizar(texto) {
        return texto.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
    }

    if (inputBuscar) {
        inputBuscar.addEventListener("keyup", function () {
            const busqueda = normalizar(this.value.toLowerCase());
            const filas = tbody.querySelectorAll("tr");
            filas.forEach((fila) => {
                const texto = normalizar(fila.textContent.toLowerCase());
                fila.style.display = texto.includes(busqueda) ? "" : "none";
            });
        });
    }

    if (selectOrdenar) {
        selectOrdenar.addEventListener("change", function () {
            const filas = Array.from(tbody.querySelectorAll("tr"));
            const orden = this.value;

            filas.sort((a, b) => {
                const fechaA = parseFecha(a.cells[4].textContent);
                const fechaB = parseFecha(b.cells[4].textContent);

                if (orden === "reciente") {
                    return fechaB - fechaA;
                } else {
                    return fechaA - fechaB;
                }
            });

            filas.forEach((fila) => tbody.appendChild(fila));
        });
    }

    function parseFecha(texto) {
        const partes = texto.trim().split("/");
        if (partes.length === 3) {
            const dia = parseInt(partes[0], 10);
            const mes = parseInt(partes[1], 10) - 1;
            const año = parseInt(partes[2], 10);
            return new Date(año, mes, dia);
        }
        return new Date(0);
    }

    const btnHamburger = document.getElementById("btn-hamburger");
    const sidebar = document.getElementById("sidebar");
    if (btnHamburger && sidebar) {
        btnHamburger.addEventListener("click", () =>
            sidebar.classList.toggle("show")
        );
    }
});

function verDetalle(id) {
    fetch("/usuario/solicitudes/" + id + "/detalle", {
        headers: {
            "X-CSRF-TOKEN": CSRF_TOKEN,
            Accept: "application/json",
        },
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                mostrarModalDetalle(data.data);
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "No se pudo cargar el detalle de la solicitud",
                    confirmButtonColor: "#033653",
                });
            }
        })
        .catch((error) => {
            console.error("Error:", error);
            Swal.fire({
                icon: "error",
                title: "Error de conexión",
                text: "No se pudo establecer conexión con el servidor",
                confirmButtonColor: "#033653",
            });
        });
}

function mostrarModalDetalle(solicitud) {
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

    const contenido = `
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
            <strong>Descripción:</strong>
            <p>${solicitud.descripcion || "Sin descripción"}</p>
        </div>
        ${imagenHTML}
    `;

    document.getElementById("detalleContent").innerHTML = contenido;
    new bootstrap.Modal(document.getElementById("modalVer")).show();
}

function firmarSolicitud(id) {
    if (!TIENE_FIRMA) {
        Swal.fire({
            icon: "warning",
            title: "No tienes firma registrada",
            html: `
                <p class="mb-3">Para firmar solicitudes necesitas registrar tu firma digital.</p>
                <p class="text-muted">Serás redirigido a tu cuenta para crear una.</p>
            `,
            showCancelButton: true,
            confirmButtonText: '<i class="bi bi-person-circle"></i> Ir a mi cuenta',
            cancelButtonText: "Cancelar",
            confirmButtonColor: "#6fc5b3",
            cancelButtonColor: "#6c757d",
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = CUENTA_URL;
            }
        });
        return;
    }

    Swal.fire({
        title: "Confirmar firma de solicitud",
        html: `
            <div class="text-center">
                <p class="mb-3">Estás a punto de firmar la solicitud <strong>#${id}</strong></p>
                <div class="firma-preview mb-3">
                    <img src="${FIRMA_URL}" alt="Tu firma" class="img-fluid" style="max-height: 150px; border: 2px solid #033653; border-radius: 8px; padding: 10px; background: white;">
                </div>
                <p class="text-muted small">Esta acción confirmará que has recibido y estás conforme con el servicio.</p>
            </div>
        `,
        icon: "question",
        showCancelButton: true,
        confirmButtonText: '<i class="bi bi-pen"></i> Confirmar firma',
        cancelButtonText: "Cancelar",
        confirmButtonColor: "#033653",
        cancelButtonColor: "#6c757d",
        reverseButtons: true,
        customClass: {
            popup: 'swal-firma-popup'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            confirmarFirma(id);
        }
    });
}

function confirmarFirma(id) {
    Swal.fire({
        title: "Procesando firma...",
        html: "Por favor espera un momento",
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        },
    });

    fetch(`/usuario/solicitudes/${id}/firmar`, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": CSRF_TOKEN,
            "Content-Type": "application/json",
            Accept: "application/json",
        },
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "Solicitud firmada",
                    text: "Tu firma ha sido registrada correctamente",
                    confirmButtonColor: "#6fc5b3",
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error al firmar",
                    text: data.message || "No se pudo procesar tu firma",
                    confirmButtonColor: "#033653",
                });
            }
        })
        .catch((error) => {
            console.error("Error:", error);
            Swal.fire({
                icon: "error",
                title: "Error de conexión",
                text: "No se pudo completar la firma. Intenta nuevamente.",
                confirmButtonColor: "#033653",
            });
        });
}

function getEstadoClase(estado) {
    if (estado === "pendiente") return "pendiente";
    if (estado === "en_proceso") return "en-proceso";
    if (estado === "atendida") return "completado";
    return "pendiente";
}