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

// ==============================================
// SOLICITUD DE MANTENIMIENTO CORRECTIVO
// ==============================================

const tipoSelect = document.getElementById("selectTipo");
const folioBadge = document.getElementById("folioBadge");
const inputImagen = document.getElementById("inputImagen");
const firmaPreview = document.getElementById("firmaPreview");
const formSolicitud = document.getElementById("formSolicitud");
const tipoSolicitudHidden = document.getElementById("tipoSolicitudHidden");
const btnVerFirma = document.getElementById("btn-ver-firma");

// Configuración global de SweetAlert2
const swalWithCustomStyle = Swal.mixin({
    customClass: {
        confirmButton: 'swal-btn-confirm',
        cancelButton: 'swal-btn-cancel'
    },
    buttonsStyling: false
});

// ==============================================
// ACTUALIZAR FOLIO SEGÚN ÁREA SELECCIONADA
// ==============================================
if (tipoSelect) {
    tipoSelect.addEventListener("change", function () {
        const selectedOption = this.options[this.selectedIndex];
        const areaNombre = selectedOption.getAttribute("data-nombre");

        if (!areaNombre) {
            folioBadge.innerHTML = '<i class="bi bi-hourglass-split"></i> Pendiente de asignación';
            folioBadge.className = "badge bg-secondary";
            tipoSolicitudHidden.value = "";
            return;
        }

        let prefijo = "S";
        let colorBadge = "primary";

        if (areaNombre.toLowerCase().includes("mantenimiento")) {
            prefijo = "F";
            colorBadge = "primary";
        } else if (areaNombre.toLowerCase().includes("cómputo") || areaNombre.toLowerCase().includes("computo")) {
            prefijo = "C";
            colorBadge = "info";
        } else if (areaNombre.toLowerCase().includes("recursos")) {
            prefijo = "R";
            colorBadge = "success";
        }

        folioBadge.innerHTML = `<i class="bi bi-file-earmark-text"></i> ${prefijo}##M (se generará al enviar)`;
        folioBadge.className = `badge bg-${colorBadge}`;
        tipoSolicitudHidden.value = areaNombre;
    });
}

// ==============================================
// PREVIEW DE IMAGEN
// ==============================================
if (inputImagen) {
    inputImagen.addEventListener("change", function (e) {
        const file = e.target.files[0];
        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: "error",
                title: "Archivo muy grande",
                text: "La imagen no debe superar los 2MB",
                confirmButtonColor: "#82b48e"
            });
            this.value = "";
            return;
        }

        if (!file.type.startsWith("image/")) {
            Swal.fire({
                icon: "error",
                title: "Tipo de archivo no válido",
                text: "Solo se permiten imágenes (JPG, PNG)",
                confirmButtonColor: "#82b48e"
            });
            this.value = "";
            return;
        }

        const url = URL.createObjectURL(file);
        const prevPreview = this.parentNode.querySelector(".img-preview");
        if (prevPreview) prevPreview.remove();

        const preview = document.createElement("img");
        preview.src = url;
        preview.className = "mt-2 border rounded img-preview";
        preview.style.maxHeight = "150px";
        preview.style.display = "block";
        this.parentNode.appendChild(preview);
    });
}

// ==============================================
// VER FIRMA
// ==============================================
if (btnVerFirma && tieneFirma) {
    btnVerFirma.addEventListener("click", () => {
        Swal.fire({
            title: "Tu firma registrada",
            imageUrl: firmaPreview.src,
            imageAlt: "Firma del usuario",
            html: '<p class="mt-2">Esta es tu firma oficial registrada en el sistema.</p>',
            confirmButtonText: "Cerrar",
            confirmButtonColor: "#82b48e",
            width: 600
        });
    });
}

// ==============================================
// ENVIAR FORMULARIO
// ==============================================
if (formSolicitud) {
    formSolicitud.addEventListener("submit", async function (e) {
        e.preventDefault();

        if (!tipoSelect.value) {
            Swal.fire({
                icon: "warning",
                title: "Campo requerido",
                text: "Selecciona un área destino para tu solicitud",
                confirmButtonColor: "#82b48e"
            });
            tipoSelect.focus();
            return;
        }

        const descripcion = document.getElementById("descSolicitud").value.trim();
        if (!descripcion || descripcion.length < 10) {
            Swal.fire({
                icon: "warning",
                title: "Descripción incompleta",
                text: "La descripción debe tener al menos 10 caracteres",
                confirmButtonColor: "#82b48e"
            });
            return;
        }

        const result = await Swal.fire({
            title: "¿Enviar solicitud?",
            html: '<p>Se creará una nueva solicitud de mantenimiento correctivo.</p>',
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#82b48e",
            cancelButtonColor: "#8a8a8a",
            confirmButtonText: "Sí, enviar",
            cancelButtonText: "Revisar"
        });

        if (!result.isConfirmed) return;

        Swal.fire({
            title: "Enviando solicitud...",
            html: "Por favor espera",
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        const formData = new FormData(this);

        try {
            const response = await fetch("/usuario/solicitudes", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "¡Solicitud enviada exitosamente!",
                    html: `
                        <p>${data.message}</p>
                        <div class="mt-3 p-3 bg-light rounded">
                            <strong>Folio asignado:</strong><br>
                            <span class="badge bg-primary fs-5 mt-2">${data.folio}</span>
                        </div>
                    `,
                    confirmButtonText: "Ver mis solicitudes",
                    confirmButtonColor: "#3871c1",
                    showCancelButton: true,
                    cancelButtonText: "Crear otra solicitud",
                    cancelButtonColor: "#8a8a8a"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "/usuario/historial-solicitudes";
                    } else {
                        formSolicitud.reset();
                        tipoSelect.value = "";
                        folioBadge.innerHTML = '<i class="bi bi-hourglass-split"></i> Pendiente de asignación';
                        folioBadge.className = "badge bg-secondary";
                        const imgPreview = document.querySelector(".img-preview");
                        if (imgPreview) imgPreview.remove();
                    }
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error al enviar",
                    text: data.message || "No se pudo crear la solicitud",
                    confirmButtonColor: "#82b48e"
                });
            }
        } catch (error) {
            Swal.fire({
                icon: "error",
                title: "Error de conexión",
                text: "No se pudo conectar con el servidor.",
                confirmButtonColor: "#82b48e"
            });
            console.error("Error:", error);
        }
    });
}