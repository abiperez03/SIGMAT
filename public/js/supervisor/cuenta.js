console.log("✅ cuenta.js del supervisor cargado correctamente");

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

//========== GESTIÓN DE CUENTA ==========
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("perfilForm");
    const actionBtn = document.getElementById("actionBtn");
    const inputs = form ? form.querySelectorAll(".editable") : [];

    let editMode = false; // Empieza en modo vista (disabled)

    // Inicializar modo
    toggleMode(editMode);

    // Acción principal: Editar / Guardar
    actionBtn.addEventListener("click", () => {
        if (editMode) {
            // Guardar cambios
            guardarCambios();
        } else {
            // Activar modo edición
            editMode = true;
            toggleMode(editMode);
            actionBtn.textContent = "Guardar";
            actionBtn.classList.remove("btn-primary");
            actionBtn.classList.add("btn-success");
        }
    });

    function toggleMode(editable) {
        inputs.forEach((input) => {
            input.disabled = !editable;
        });
    }

    async function guardarCambios() {
        const datos = {
            nombre: document.getElementById("nombre").value.trim(),
            apellido_paterno: document
                .getElementById("apellido_paterno")
                .value.trim(),
            apellido_materno: document
                .getElementById("apellido_materno")
                .value.trim(),
            usuario: document.getElementById("usuario").value.trim(), // ← AGREGAR ESTA LÍNEA
            correo: document.getElementById("correo").value.trim(),
            formato_fecha: document.getElementById("formatoFecha")?.value,
        };

        // Validaciones básicas
        if (
            !datos.nombre ||
            !datos.apellido_paterno ||
            !datos.apellido_materno ||
            !datos.usuario ||
            !datos.correo
        ) {
            // ← AGREGAR !datos.usuario
            Swal.fire({
                icon: "warning",
                title: "Campos vacíos",
                text: "Por favor completa todos los campos",
            });
            return;
        }

        // Validar formato de correo
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(datos.correo)) {
            Swal.fire({
                icon: "error",
                title: "Correo inválido",
                text: "Por favor ingresa un correo válido",
            });
            return;
        }

        // Obtener CSRF token fresco
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");

        if (!csrfToken) {
            Swal.fire({
                icon: "error",
                title: "Error de seguridad",
                text: "No se pudo obtener el token de seguridad. Recarga la página.",
            });
            return;
        }

        console.log("CSRF Token:", csrfToken); // Para debug

        // Mostrar loading
        Swal.fire({
            title: "Guardando cambios...",
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => {
                Swal.showLoading();
            },
        });

        try {
            const response = await fetch("/cuenta/actualizar-datos", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                    "X-Requested-With": "XMLHttpRequest",
                },
                body: JSON.stringify(datos),
                credentials: "same-origin",
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "¡Guardado!",
                    text: "Tus datos han sido actualizados correctamente",
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    editMode = false;
                    toggleMode(editMode);
                    actionBtn.textContent = "Editar";
                    actionBtn.classList.remove("btn-success");
                    actionBtn.classList.add("btn-primary");
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message || "No se pudieron actualizar los datos",
                });
            }
        } catch (error) {
            console.error("Error completo:", error);
            Swal.fire({
                icon: "error",
                title: "Error de conexión",
                text: "No se pudo guardar los cambios. Por favor intenta nuevamente.",
            });
        }
    }
});

// ============================
// FIRMA DIGITAL
// ============================
const canvas = document.getElementById("signaturePad");
if (canvas) {
    const ctx = canvas.getContext("2d");
    let drawing = false;

    // Ajustar tamaño dinámico al contenedor
    function resizeCanvas() {
        const data = canvas.toDataURL();
        canvas.width = canvas.offsetWidth;
        canvas.height = 200;
        const img = new Image();
        img.src = data;
        img.onload = () => ctx.drawImage(img, 0, 0);
    }
    window.addEventListener("resize", resizeCanvas);
    resizeCanvas();

    function startDraw(e) {
        e.preventDefault();
        drawing = true;
        ctx.beginPath();
        ctx.moveTo(getX(e), getY(e));
    }

    function draw(e) {
        e.preventDefault();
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
    const clearBtn = document.getElementById("clearSignature");
    if (clearBtn) {
        clearBtn.addEventListener("click", () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        });
    }

    // Guardar firma con confirmación
    const guardarFirmaBtn = document.getElementById("guardarFirma");
    if (guardarFirmaBtn) {
        guardarFirmaBtn.addEventListener("click", async () => {
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content");

            // Verificar si el canvas está vacío
            const canvasVacio = !ctx
                .getImageData(0, 0, canvas.width, canvas.height)
                .data.some((channel) => channel !== 0);

            if (canvasVacio) {
                Swal.fire({
                    icon: "warning",
                    title: "Canvas vacío",
                    text: "Por favor, dibuja tu firma primero",
                });
                return;
            }

            // Mensaje de confirmación
            const result = await Swal.fire({
                title: "¿Estás seguro?",
                html: `
          <p><strong>¡IMPORTANTE!</strong></p>
          <p>Una vez guardada, tu firma <strong>NO podrá ser modificada</strong>.</p>
          <p>Esta firma aparecerá en <strong>TODOS los documentos</strong> que firmes en el sistema.</p>
          <p>¿Deseas continuar?</p>
        `,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#198754",
                cancelButtonColor: "#dc3545",
                confirmButtonText:
                    '<i class="bi bi-check-circle"></i> Sí, guardar firma',
                cancelButtonText: '<i class="bi bi-x-circle"></i> Cancelar',
                customClass: {
                    confirmButton: "btn btn-success px-4",
                    cancelButton: "btn btn-danger px-4",
                },
                buttonsStyling: false,
                allowOutsideClick: false,
            });

            if (!result.isConfirmed) {
                return;
            }

            // Mostrar loading
            Swal.fire({
                title: "Guardando firma...",
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });

            // Convertir canvas a blob
            canvas.toBlob(async (blob) => {
                const formData = new FormData();
                formData.append("firma", blob, "firma.png");

                try {
                    const response = await fetch("/cuenta/subir-firma", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: formData,
                    });

                    const data = await response.json();

                    if (data.success) {
                        Swal.fire({
                            icon: "success",
                            title: "¡Firma guardada exitosamente!",
                            html: `
                <p>${data.message}</p>
                <p class="text-muted mt-2">Tu firma ahora aparecerá en todos tus documentos.</p>
              `,
                            confirmButtonText: "Entendido",
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error al guardar",
                            text: data.message,
                        });
                    }
                } catch (error) {
                    Swal.fire({
                        icon: "error",
                        title: "Error de conexión",
                        text: "No se pudo guardar la firma. Por favor intenta nuevamente.",
                    });
                }
            }, "image/png");
        });
    }
}

// Eliminar firma
const eliminarFirmaBtn = document.getElementById("eliminarFirma");
if (eliminarFirmaBtn) {
    eliminarFirmaBtn.addEventListener("click", async () => {
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");

        const result = await Swal.fire({
            title: "¿Eliminar firma?",
            text: "Esta acción no se puede deshacer",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#dc3545",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
        });

        if (!result.isConfirmed) return;

        Swal.fire({
            title: "Eliminando firma...",
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            },
        });

        try {
            const response = await fetch("/cuenta/eliminar-firma", {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                },
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "Firma eliminada",
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false,
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message,
                });
            }
        } catch (error) {
            Swal.fire({
                icon: "error",
                title: "Error de conexión",
                text: "No se pudo eliminar la firma.",
            });
        }
    });
}

// ============================
// FOTO DE PERFIL
// ============================
const uploadBtn = document.getElementById("uploadBtn");
const fileInput = document.getElementById("fileInput");
const profileImg = document.getElementById("profileImg");

if (uploadBtn && fileInput && profileImg) {
    uploadBtn.addEventListener("click", () => fileInput.click());

    fileInput.addEventListener("change", async () => {
        const file = fileInput.files[0];
        if (!file) return;

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content");

        // Validar tipo de archivo
        if (!file.type.startsWith("image/")) {
            Swal.fire({
                icon: "error",
                title: "Archivo inválido",
                text: "Por favor selecciona una imagen válida (JPG, PNG)",
            });
            return;
        }

        // Validar tamaño (máximo 2MB)
        if (file.size > 2 * 1024 * 1024) {
            Swal.fire({
                icon: "error",
                title: "Archivo muy grande",
                text: "La imagen no debe superar los 2MB",
            });
            return;
        }

        // Mostrar preview
        const reader = new FileReader();
        reader.onload = (e) => {
            profileImg.src = e.target.result;
        };
        reader.readAsDataURL(file);

        // Subir a servidor
        const formData = new FormData();
        formData.append("foto", file);

        // Mostrar loading
        Swal.fire({
            title: "Subiendo foto...",
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            },
        });

        try {
            const response = await fetch("/cuenta/subir-foto", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: formData,
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "¡Foto actualizada!",
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false,
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message,
                });
            }
        } catch (error) {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudo subir la foto. Intenta nuevamente.",
            });
        }
    });

    // ============================
    // CAMBIAR CONTRASEÑA
    // ============================
    const btnCambiarPassword = document.getElementById("btnCambiarPassword");
    if (btnCambiarPassword) {
        btnCambiarPassword.addEventListener("click", async () => {
            const { value: formValues } = await Swal.fire({
                title: "Cambiar Contraseña",
                html: `
        <div style="position: relative; margin-bottom: 10px;">
          <input type="password" id="password_actual" class="swal2-input" placeholder="Contraseña Actual" style="padding-right: 40px;">
          <i class="bi bi-eye" id="toggle_actual" style="position: absolute; right: 30px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 18px;"></i>
        </div>
        <div style="position: relative; margin-bottom: 10px;">
          <input type="password" id="password_nueva" class="swal2-input" placeholder="Nueva Contraseña" style="padding-right: 40px;">
          <i class="bi bi-eye" id="toggle_nueva" style="position: absolute; right: 30px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 18px;"></i>
        </div>
        <div style="position: relative;">
          <input type="password" id="password_confirmar" class="swal2-input" placeholder="Confirmar Nueva Contraseña" style="padding-right: 40px;">
          <i class="bi bi-eye" id="toggle_confirmar" style="position: absolute; right: 30px; top: 50%; transform: translateY(-50%); cursor: pointer; font-size: 18px;"></i>
        </div>
      `,
                didOpen: () => {
                    document
                        .getElementById("toggle_actual")
                        .addEventListener("click", function () {
                            const input =
                                document.getElementById("password_actual");
                            if (input.type === "password") {
                                input.type = "text";
                                this.classList.remove("bi-eye");
                                this.classList.add("bi-eye-slash");
                            } else {
                                input.type = "password";
                                this.classList.remove("bi-eye-slash");
                                this.classList.add("bi-eye");
                            }
                        });

                    document
                        .getElementById("toggle_nueva")
                        .addEventListener("click", function () {
                            const input =
                                document.getElementById("password_nueva");
                            if (input.type === "password") {
                                input.type = "text";
                                this.classList.remove("bi-eye");
                                this.classList.add("bi-eye-slash");
                            } else {
                                input.type = "password";
                                this.classList.remove("bi-eye-slash");
                                this.classList.add("bi-eye");
                            }
                        });

                    document
                        .getElementById("toggle_confirmar")
                        .addEventListener("click", function () {
                            const input =
                                document.getElementById("password_confirmar");
                            if (input.type === "password") {
                                input.type = "text";
                                this.classList.remove("bi-eye");
                                this.classList.add("bi-eye-slash");
                            } else {
                                input.type = "password";
                                this.classList.remove("bi-eye-slash");
                                this.classList.add("bi-eye");
                            }
                        });
                },
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: "Cambiar",
                cancelButtonText: "Cancelar",
                confirmButtonColor: "#198754",
                cancelButtonColor: "#6c757d",
                preConfirm: () => {
                    const actual =
                        document.getElementById("password_actual").value;
                    const nueva =
                        document.getElementById("password_nueva").value;
                    const confirmar =
                        document.getElementById("password_confirmar").value;

                    if (!actual || !nueva || !confirmar) {
                        Swal.showValidationMessage(
                            "Por favor completa todos los campos"
                        );
                        return false;
                    }

                    if (nueva.length < 8) {
                        Swal.showValidationMessage(
                            "La nueva contraseña debe tener al menos 8 caracteres"
                        );
                        return false;
                    }

                    if (nueva !== confirmar) {
                        Swal.showValidationMessage(
                            "Las contraseñas nuevas no coinciden"
                        );
                        return false;
                    }

                    return { actual, nueva, confirmar };
                },
            });

            if (!formValues) return;

            const confirmResult = await Swal.fire({
                title: "¿Estás seguro?",
                text: "Se cambiará tu contraseña",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#198754",
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Sí, cambiar",
                cancelButtonText: "Cancelar",
            });

            if (!confirmResult.isConfirmed) return;

            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                ?.getAttribute("content");

            Swal.fire({
                title: "Cambiando contraseña...",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });

            try {
                const response = await fetch("/cuenta/cambiar-password", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                        Accept: "application/json",
                    },
                    body: JSON.stringify({
                        password_actual: formValues.actual,
                        password_nueva: formValues.nueva,
                    }),
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        icon: "success",
                        title: "¡Contraseña cambiada!",
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false,
                    });
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: data.message,
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "No se pudo cambiar la contraseña. Intenta nuevamente.",
                });
            }
        });
    }
}
