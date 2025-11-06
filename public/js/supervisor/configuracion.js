console.log("✅ configuracion.js cargado correctamente");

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

//========== GESTIÓN DE CONFIGURACIÓN ==========
document.addEventListener("DOMContentLoaded", () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    /* ---------- Elementos DOM ---------- */
    const diasContainer = document.getElementById("diasContainer");
    const horaInicio = document.getElementById("horaInicio");
    const horaFin = document.getElementById("horaFin");
    const limiteNormal = document.getElementById("limiteNormal");
    const limiteUrgente = document.getElementById("limiteUrgente");
    const activarCorreoSupervisor = document.getElementById(
        "activarCorreoSupervisor"
    );
    const plantillasList = document.getElementById("plantillasList");
    const guardarBtn = document.getElementById("guardarSupervisor");

    // Modal Plantilla
    const modalPlantillaEl = document.getElementById("modalPlantilla");
    const modalPlantilla = new bootstrap.Modal(modalPlantillaEl);
    const formPlantilla = document.getElementById("formPlantilla");
    const plantillaNombre = document.getElementById("plantillaNombre");
    const inputHeader = document.getElementById("inputHeader");
    const inputFooter = document.getElementById("inputFooter");
    const previewHeader = document.getElementById("previewHeader");
    const previewFooter = document.getElementById("previewFooter");

    let configuracionActual = null;
    let plantillas = [];
    let periodos = [];
    let editingPlantillaId = null;

    /* ---------- CARGAR CONFIGURACIÓN DESDE BD ---------- */
    async function cargarConfiguracion() {
        try {
            const response = await fetch("/supervisor/configuracion/obtener", {
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                },
            });

            const data = await response.json();

            if (data.success) {
                configuracionActual = data.configuracion;
                poblarUI();
            }
        } catch (error) {
            console.error("Error al cargar configuración:", error);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudo cargar la configuración",
                confirmButtonColor: "#82b48e",
            });
        }
    }

    /* ---------- Poblar UI con datos de BD ---------- */
    function poblarUI() {
        if (!configuracionActual) return;

        horaInicio.value = configuracionActual.hora_inicio;
        horaFin.value = configuracionActual.hora_fin;
        limiteNormal.value = configuracionActual.tiempo_normal_horas;
        limiteUrgente.value = configuracionActual.tiempo_urgente_horas;
        activarCorreoSupervisor.checked =
            configuracionActual.activar_notificaciones;

        renderDias();
    }

    /* ---------- Render Días Laborales ---------- */
    const ALL_DAYS = [
        "Lunes",
        "Martes",
        "Miércoles",
        "Jueves",
        "Viernes",
        "Sábado",
        "Domingo",
    ];

    function renderDias() {
        diasContainer.innerHTML = "";
        const diasSeleccionados = configuracionActual?.dias_laborales || [];

        ALL_DAYS.forEach((d) => {
            const id = `dia-${d}`;
            const checked = diasSeleccionados.includes(d);
            const wrapper = document.createElement("div");
            wrapper.className = "form-check me-2";
            wrapper.innerHTML = `
        <input class="form-check-input" type="checkbox" value="${d}" id="${id}" ${
                checked ? "checked" : ""
            }>
        <label class="form-check-label small" for="${id}">${d}</label>
      `;
            diasContainer.appendChild(wrapper);
        });
    }

    /* ---------- GUARDAR CONFIGURACIÓN EN BD ---------- */
    guardarBtn.addEventListener("click", async () => {
        const diasSeleccionados = Array.from(
            document.querySelectorAll("#diasContainer input:checked")
        ).map((checkbox) => checkbox.value);

        const datos = {
            dias_laborales: diasSeleccionados,
            hora_inicio: horaInicio.value,
            hora_fin: horaFin.value,
            tiempo_normal_horas: parseInt(limiteNormal.value),
            tiempo_urgente_horas: parseInt(limiteUrgente.value),
            activar_notificaciones: activarCorreoSupervisor.checked,
        };

        try {
            const response = await fetch("/supervisor/configuracion/guardar", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                },
                body: JSON.stringify(datos),
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "¡Guardado!",
                    text: data.message,
                    confirmButtonColor: "#82b48e",
                    timer: 2000,
                    showConfirmButton: false,
                });
                configuracionActual = data.configuracion;
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Error al guardar la configuración",
                    confirmButtonColor: "#82b48e",
                });
            }
        } catch (error) {
            console.error("Error:", error);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Error de conexión al guardar",
                confirmButtonColor: "#82b48e",
            });
        }
    });

    /* ---------- PLANTILLAS ---------- */
    async function cargarPlantillas() {
        try {
            const response = await fetch("/supervisor/plantillas/listar", {
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                },
            });

            const data = await response.json();

            if (data.success) {
                plantillas = data.plantillas;
                renderPlantillas();
            }
        } catch (error) {
            console.error("Error al cargar plantillas:", error);
        }
    }

    function renderPlantillas() {
        plantillasList.innerHTML = "";

        if (plantillas.length === 0) {
            plantillasList.innerHTML = `<div class="col-12"><small class="text-muted">No hay plantillas creadas.</small></div>`;
            return;
        }

        plantillas.forEach((plantilla) => {
            const col = document.createElement("div");
            col.className = "col-12";
            col.innerHTML = `
        <div class="template-card d-flex justify-content-between align-items-center p-2 border rounded-2">
          <div><div class="fw-semibold">${plantilla.nombre}</div></div>
          <div>
            <button class="btn btn-outline-secondary btn-sm me-2 btnEditPlantilla" data-id="${plantilla.id}">
              <i class="bi bi-pencil-square me-1"></i>Editar
            </button>
            <button class="btn btn-link btn-sm text-danger btnDeletePlantilla" data-id="${plantilla.id}">Eliminar</button>
          </div>
        </div>
      `;
            plantillasList.appendChild(col);
        });

        document.querySelectorAll(".btnEditPlantilla").forEach((btn) => {
            btn.addEventListener("click", (e) =>
                abrirEditorPlantilla(parseInt(e.currentTarget.dataset.id))
            );
        });

        document.querySelectorAll(".btnDeletePlantilla").forEach((btn) => {
            btn.addEventListener("click", (e) =>
                eliminarPlantilla(parseInt(e.currentTarget.dataset.id))
            );
        });
    }

    function abrirEditorPlantilla(id = null) {
        editingPlantillaId = id;

        if (id) {
            const plantilla = plantillas.find((p) => p.id === id);
            if (plantilla) {
                document.getElementById("modalPlantillaTitle").textContent =
                    "Editar Plantilla";
                plantillaNombre.value = plantilla.nombre;
                previewHeader.innerHTML = plantilla.encabezado_url
                    ? `<img src="/storage/${plantilla.encabezado_url}" class="img-fluid" style="max-height:100px;">`
                    : "No hay encabezado";
                previewFooter.innerHTML = plantilla.pie_url
                    ? `<img src="/storage/${plantilla.pie_url}" class="img-fluid" style="max-height:100px;">`
                    : "No hay pie";
            }
        } else {
            document.getElementById("modalPlantillaTitle").textContent =
                "Crear Plantilla";
            plantillaNombre.value = "";
            previewHeader.innerHTML = "No hay encabezado";
            previewFooter.innerHTML = "No hay pie";
        }

        inputHeader.value = "";
        inputFooter.value = "";
        modalPlantilla.show();
    }

    function previewImage(inputEl, previewEl) {
        const file = inputEl.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () =>
            (previewEl.innerHTML = `<img src="${reader.result}" class="img-fluid" style="max-height:100px;">`);
        reader.readAsDataURL(file);
    }

    inputHeader.addEventListener("change", () =>
        previewImage(inputHeader, previewHeader)
    );
    inputFooter.addEventListener("change", () =>
        previewImage(inputFooter, previewFooter)
    );

    formPlantilla.addEventListener("submit", async (e) => {
        e.preventDefault();

        const nombre = plantillaNombre.value.trim();
        if (!nombre) {
            Swal.fire({
                icon: "warning",
                title: "Atención",
                text: "Escribe un nombre para la plantilla",
                confirmButtonColor: "#82b48e",
            });
            return;
        }

        const formData = new FormData();
        formData.append("nombre", nombre);

        if (inputHeader.files[0]) {
            formData.append("header", inputHeader.files[0]);
        }

        if (inputFooter.files[0]) {
            formData.append("footer", inputFooter.files[0]);
        }

        const url = editingPlantillaId
            ? `/supervisor/plantillas/${editingPlantillaId}`
            : "/supervisor/plantillas";

        if (editingPlantillaId) {
            formData.append("_method", "PUT");
        }

        try {
            const response = await fetch(url, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                },
                body: formData,
            });

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "¡Éxito!",
                    text: data.message,
                    confirmButtonColor: "#82b48e",
                    timer: 2000,
                    showConfirmButton: false,
                });
                modalPlantilla.hide();
                cargarPlantillas();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message || "Error al guardar plantilla",
                    confirmButtonColor: "#82b48e",
                });
            }
        } catch (error) {
            console.error("Error:", error);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Error de conexión",
                confirmButtonColor: "#82b48e",
            });
        }
    });

    async function eliminarPlantilla(id) {
        const result = await Swal.fire({
            title: "¿Eliminar plantilla?",
            text: "Esta acción no se puede deshacer",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#de3b38",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
        });

        if (!result.isConfirmed) return;

        try {
            const response = await fetch(`/supervisor/plantillas/${id}`, {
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
                    title: "¡Eliminada!",
                    text: data.message,
                    confirmButtonColor: "#82b48e",
                    timer: 2000,
                    showConfirmButton: false,
                });
                cargarPlantillas();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message,
                    confirmButtonColor: "#82b48e",
                });
            }
        } catch (error) {
            console.error("Error:", error);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Error al eliminar plantilla",
                confirmButtonColor: "#82b48e",
            });
        }
    }

    document
        .getElementById("btnCrearPlantilla")
        .addEventListener("click", () => abrirEditorPlantilla());

    /* ---------- PERIODOS ---------- */
    async function cargarPeriodos() {
        try {
            const response = await fetch("/supervisor/periodos/listar", {
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                },
            });

            const data = await response.json();

            if (data.success) {
                periodos = data.periodos;
                renderPeriodos();
            }
        } catch (error) {
            console.error("Error al cargar periodos:", error);
        }
    }

    function renderPeriodos() {
        const periodList = document.getElementById("periodList");
        periodList.innerHTML = "";

        if (periodos.length === 0) {
            periodList.innerHTML =
                '<li style="list-style:none; color:#999;">No hay periodos creados</li>';
            return;
        }

        periodos.forEach((periodo) => {
            const li = document.createElement("li");
            li.innerHTML = `
        <div>
          <strong>${periodo.nombre}</strong>
          <small>${periodo.fecha_inicio} - ${periodo.fecha_fin}</small>
        </div>
        <button class="btn delete" data-id="${periodo.id}">Eliminar</button>
      `;
            periodList.appendChild(li);
        });

        document.querySelectorAll(".btn.delete").forEach((btn) => {
            btn.addEventListener("click", (e) =>
                eliminarPeriodo(parseInt(e.currentTarget.dataset.id))
            );
        });
    }

    document
        .getElementById("createPeriodForm")
        .addEventListener("submit", async (e) => {
            e.preventDefault();

            const datos = {
                nombre: document.getElementById("periodName").value.trim(),
                fecha_inicio: document.getElementById("startDate").value,
                fecha_fin: document.getElementById("endDate").value,
            };

            if (!datos.nombre || !datos.fecha_inicio || !datos.fecha_fin) {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "Completa todos los campos",
                    confirmButtonColor: "#82b48e",
                });
                return;
            }

            try {
                const response = await fetch("/supervisor/periodos", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken,
                        Accept: "application/json",
                    },
                    body: JSON.stringify(datos),
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        icon: "success",
                        title: "¡Creado!",
                        text: data.message,
                        confirmButtonColor: "#82b48e",
                        timer: 2000,
                        showConfirmButton: false,
                    });
                    e.target.reset();
                    cargarPeriodos();
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: data.message,
                        confirmButtonColor: "#82b48e",
                    });
                }
            } catch (error) {
                console.error("Error:", error);
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Error al crear periodo",
                    confirmButtonColor: "#82b48e",
                });
            }
        });

    async function eliminarPeriodo(id) {
        const result = await Swal.fire({
            title: "¿Eliminar periodo?",
            text: "Esta acción no se puede deshacer",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#de3b38",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar",
        });

        if (!result.isConfirmed) return;

        try {
            const response = await fetch(`/supervisor/periodos/${id}`, {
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
                    title: "¡Eliminado!",
                    text: data.message,
                    confirmButtonColor: "#82b48e",
                    timer: 2000,
                    showConfirmButton: false,
                });
                cargarPeriodos();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message,
                    confirmButtonColor: "#82b48e",
                });
            }
        } catch (error) {
            console.error("Error:", error);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Error al eliminar periodo",
                confirmButtonColor: "#82b48e",
            });
        }
    }

    /* ---------- INICIALIZAR ---------- */
    cargarConfiguracion();
    cargarPlantillas();
    cargarPeriodos();
});

// ==================== GESTIÓN DE ÁREAS ====================
const modalArea = new bootstrap.Modal(document.getElementById("modalArea"));
const modalConfirmDeleteArea = new bootstrap.Modal(
    document.getElementById("modalConfirmDeleteArea")
);
const formArea = document.getElementById("formArea");
const areasContainer = document.getElementById("areasContainer");
const emptyStateAreas = document.getElementById("emptyStateAreas");

let areas = [];
let areaEditando = null;
let areaEliminando = null;

async function cargarAreas() {
    try {
        const response = await fetch("/supervisor/areas/listar", {
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                Accept: "application/json",
            },
        });

        const data = await response.json();

        if (data.success) {
            areas = data.areas;
            renderizarAreas();
        }
    } catch (error) {
        console.error("Error al cargar áreas:", error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se pudieron cargar las áreas",
            confirmButtonColor: "#82b48e",
        });
    }
}

function renderizarAreas() {
    areasContainer.innerHTML = "";

    if (areas.length === 0) {
        emptyStateAreas.classList.remove("d-none");
        return;
    }

    emptyStateAreas.classList.add("d-none");

    areas.forEach((area) => {
        const col = document.createElement("div");
        col.className = "col-md-6 col-lg-4";

        const solicitudesCount = area.solicitudes_count || 0;

        col.innerHTML = `
            <div class="card h-100 border">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-1">${area.nombre}</h6>
                        <span class="badge bg-success">${solicitudesCount}</span>
                    </div>
                    ${
                        area.descripcion
                            ? `<p class="small text-muted mb-3">${area.descripcion}</p>`
                            : ""
                    }
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-secondary flex-fill" onclick="editarArea(${
                            area.id
                        })">
                            <i class="bi bi-pencil-fill"></i> Editar
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="eliminarArea(${
                            area.id
                        })">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;

        areasContainer.appendChild(col);
    });
}

document.getElementById("btnCrearArea").addEventListener("click", () => {
    areaEditando = null;
    document.getElementById("modalAreaTitle").textContent = "Nueva Área";
    document.getElementById("areaId").value = "";
    document.getElementById("areaNombre").value = "";
    document.getElementById("areaDescripcion").value = "";
    document.getElementById("areaNombre").classList.remove("is-invalid");
    modalArea.show();
});

window.editarArea = async function (id) {
    try {
        const response = await fetch(`/supervisor/areas/${id}`, {
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                Accept: "application/json",
            },
        });

        const data = await response.json();

        if (data.success) {
            areaEditando = data.area;
            document.getElementById("modalAreaTitle").textContent =
                "Editar Área";
            document.getElementById("areaId").value = data.area.id;
            document.getElementById("areaNombre").value = data.area.nombre;
            document.getElementById("areaDescripcion").value =
                data.area.descripcion || "";
            document
                .getElementById("areaNombre")
                .classList.remove("is-invalid");
            modalArea.show();
        }
    } catch (error) {
        console.error("Error:", error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "Error al cargar el área",
            confirmButtonColor: "#82b48e",
        });
    }
};

formArea.addEventListener("submit", async function (e) {
    e.preventDefault();

    const id = document.getElementById("areaId").value;
    const nombre = document.getElementById("areaNombre").value.trim();
    const descripcion = document.getElementById("areaDescripcion").value.trim();

    const url = id ? `/supervisor/areas/${id}` : "/supervisor/areas";
    const method = id ? "PUT" : "POST";

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                Accept: "application/json",
            },
            body: JSON.stringify({ nombre, descripcion }),
        });

        const data = await response.json();

        if (data.success) {
            modalArea.hide();
            Swal.fire({
                icon: "success",
                title: "¡Éxito!",
                text: data.message,
                confirmButtonColor: "#82b48e",
                timer: 2000,
                showConfirmButton: false,
            });
            cargarAreas();
        } else {
            if (data.errors && data.errors.nombre) {
                document
                    .getElementById("areaNombre")
                    .classList.add("is-invalid");
                document.getElementById("errorNombre").textContent =
                    data.errors.nombre[0];
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message || "Error al guardar el área",
                    confirmButtonColor: "#82b48e",
                });
            }
        }
    } catch (error) {
        console.error("Error:", error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "Error de conexión",
            confirmButtonColor: "#82b48e",
        });
    }
});

window.eliminarArea = async function (id) {
    const area = areas.find((a) => a.id === id);
    if (!area) return;

    const result = await Swal.fire({
        title: "¿Eliminar área?",
        text: `¿Estás seguro de eliminar "${area.nombre}"?`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#de3b38",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
    });

    if (!result.isConfirmed) return;

    try {
        const response = await fetch(`/supervisor/areas/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                Accept: "application/json",
            },
        });

        const data = await response.json();

        if (data.success) {
            Swal.fire({
                icon: "success",
                title: "¡Eliminada!",
                text: data.message,
                confirmButtonColor: "#82b48e",
                timer: 2000,
                showConfirmButton: false,
            });
            cargarAreas();
        } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: data.message,
                confirmButtonColor: "#82b48e",
            });
        }
    } catch (error) {
        console.error("Error:", error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "Error al eliminar el área",
            confirmButtonColor: "#82b48e",
        });
    }
};

cargarAreas();

// ==================== GESTIÓN DE ROLES Y PERMISOS ====================
const modalRoles = new bootstrap.Modal(document.getElementById("modalRoles"));
let rolesData = [];
let permisosData = {};
let rolActualId = null;

// Abrir modal de roles
document.getElementById("btnOpenRole").addEventListener("click", () => {
    cargarRolesYPermisos();
    modalRoles.show();
});

// Cargar roles y permisos
async function cargarRolesYPermisos() {
    try {
        // Cargar roles
        const rolesResponse = await fetch("/supervisor/roles/listar", {
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                Accept: "application/json",
            },
        });
        const rolesJson = await rolesResponse.json();

        // Cargar permisos
        const permisosResponse = await fetch("/supervisor/permisos/listar", {
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                Accept: "application/json",
            },
        });
        const permisosJson = await permisosResponse.json();

        if (rolesJson.success && permisosJson.success) {
            rolesData = rolesJson.roles;
            permisosData = permisosJson.permisos;
            renderizarRolesTabs();
        }
    } catch (error) {
        console.error("Error al cargar roles y permisos:", error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se pudieron cargar los roles y permisos",
            confirmButtonColor: "#82b48e",
        });
    }
}

// Renderizar tabs de roles
function renderizarRolesTabs() {
    const rolesTab = document.getElementById("rolesTab");
    const rolesTabContent = document.getElementById("rolesTabContent");

    rolesTab.innerHTML = "";
    rolesTabContent.innerHTML = "";

    rolesData.forEach((rol, index) => {
        const isActive = index === 0;

        // Crear tab
        const tab = document.createElement("li");
        tab.className = "nav-item";
        tab.innerHTML = `
            <button class="nav-link ${isActive ? "active" : ""}" 
                    id="rol-${rol.id}-tab" 
                    data-bs-toggle="pill" 
                    data-bs-target="#rol-${rol.id}" 
                    type="button" 
                    role="tab">
                <i class="bi bi-person-badge me-2"></i>${rol.nombre}
                <span class="badge bg-success ms-2">${
                    rol.permisos.length
                }</span>
            </button>
        `;
        rolesTab.appendChild(tab);

        // Crear contenido del tab
        const tabPane = document.createElement("div");
        tabPane.className = `tab-pane fade ${isActive ? "show active" : ""}`;
        tabPane.id = `rol-${rol.id}`;
        tabPane.setAttribute("role", "tabpanel");

        let permisosHTML = '<div class="row g-3">';

        // Iterar por cada módulo de permisos
        Object.keys(permisosData).forEach((modulo) => {
            const permisosDelModulo = permisosData[modulo];
            const permisosActivosIds = rol.permisos.map((p) => p.id);

            permisosHTML += `
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header" style="background: linear-gradient(135deg, var(--celeste) 0%, #fff 100%); border: none;">
                            <h6 class="fw-bold mb-0" style="color: var(--azul-oscuro);">
                                <i class="bi bi-folder-fill me-2"></i>${modulo}
                            </h6>
                        </div>
                        <div class="card-body">
            `;

            permisosDelModulo.forEach((permiso) => {
                const isChecked = permisosActivosIds.includes(permiso.id);
                permisosHTML += `
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input permiso-checkbox" 
                               type="checkbox" 
                               id="permiso-${rol.id}-${permiso.id}"
                               data-rol-id="${rol.id}"
                               data-permiso-id="${permiso.id}"
                               ${isChecked ? "checked" : ""}>
                        <label class="form-check-label" for="permiso-${
                            rol.id
                        }-${permiso.id}">
                            <strong>${permiso.nombre}</strong>
                            <br>
                            <small class="text-muted">${
                                permiso.descripcion
                            }</small>
                        </label>
                    </div>
                `;
            });

            permisosHTML += `
                        </div>
                    </div>
                </div>
            `;
        });

        permisosHTML += "</div>";

        // Agregar descripción del rol
        tabPane.innerHTML = `
            <div class="alert alert-info border-0 mb-4" style="background-color: var(--celeste);">
                <div class="d-flex align-items-start">
                    <i class="bi bi-info-circle-fill me-3 fs-4" style="color: var(--azul-oscuro);"></i>
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-2" style="color: var(--azul-oscuro);">Rol: ${
                            rol.nombre
                        }</h6>
                        <p class="mb-2 small">${
                            rol.descripcion || "Sin descripción"
                        }</p>
                        <div class="d-flex gap-3 small">
                            <span><i class="bi bi-people-fill me-1"></i> ${
                                rol.usuarios ? rol.usuarios.length : 0
                            } usuarios</span>
                            <span><i class="bi bi-shield-check me-1"></i> ${
                                rol.permisos.length
                            } permisos activos</span>
                        </div>
                    </div>
                </div>
            </div>
            ${permisosHTML}
        `;

        rolesTabContent.appendChild(tabPane);
    });
}

// Guardar cambios de permisos
document
    .getElementById("btnGuardarPermisos")
    .addEventListener("click", async () => {
        try {
            // Obtener el rol activo actual
            const activeTab = document.querySelector(
                "#rolesTab .nav-link.active"
            );
            const rolId = activeTab.id.split("-")[1];

            // Obtener todos los checkboxes marcados para este rol
            const checkboxes = document.querySelectorAll(
                `.permiso-checkbox[data-rol-id="${rolId}"]:checked`
            );
            const permisosIds = Array.from(checkboxes).map((cb) =>
                parseInt(cb.dataset.permisoId)
            );

            const response = await fetch(
                `/supervisor/roles/${rolId}/permisos`,
                {
                    method: "PUT",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,
                        Accept: "application/json",
                    },
                    body: JSON.stringify({ permisos: permisosIds }),
                }
            );

            const data = await response.json();

            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "¡Guardado!",
                    text: data.message,
                    confirmButtonColor: "#82b48e",
                    timer: 2000,
                    showConfirmButton: false,
                });

                // Recargar datos
                await cargarRolesYPermisos();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message || "Error al guardar permisos",
                    confirmButtonColor: "#82b48e",
                });
            }
        } catch (error) {
            console.error("Error:", error);
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Error al guardar los cambios",
                confirmButtonColor: "#82b48e",
            });
        }
    });

// Añadir efecto visual al cambiar checkboxes
document.addEventListener("change", (e) => {
    if (e.target.classList.contains("permiso-checkbox")) {
        const label = e.target.nextElementSibling;
        if (e.target.checked) {
            label.style.color = "var(--verde)";
            label.style.fontWeight = "600";
        } else {
            label.style.color = "";
            label.style.fontWeight = "";
        }
    }
});
