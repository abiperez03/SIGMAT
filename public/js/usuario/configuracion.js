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

document.addEventListener("DOMContentLoaded", () => {
    const guardarBtn = document.getElementById("guardarConfig");

    // Cargar configuración actual
    cargarConfiguracion();

    // Guardar configuración
    if (guardarBtn) {
        guardarBtn.addEventListener("click", guardarConfiguracion);
    }
});

function cargarConfiguracion() {
    fetch("/usuario/configuracion/obtener", {
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
    })
    .then((response) => response.json())
    .then((data) => {
        if (data.success) {
            const config = data.configuracion;
            document.getElementById("noti1").checked = config.notificar_solicitudes;
            document.getElementById("noti2").checked = config.notificar_cambios_estado;
            document.getElementById("noti3").checked = config.notificar_mensajes_area;
            document.getElementById("canalNotificacion").value = config.canal_notificacion;
            document.getElementById("activarCorreo").checked = config.activar_notificaciones;
        }
    })
    .catch((error) => console.error("Error:", error));
}

function guardarConfiguracion() {
    const guardarBtn = document.getElementById("guardarConfig"); // Definir aquí también
    
    const configuracion = {
        notificar_solicitudes: document.getElementById("noti1").checked,
        notificar_cambios_estado: document.getElementById("noti2").checked,
        notificar_mensajes_area: document.getElementById("noti3").checked,
        canal_notificacion: document.getElementById("canalNotificacion").value,
        activar_notificaciones: document.getElementById("activarCorreo").checked,
    };

    guardarBtn.disabled = true;
    guardarBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Guardando...';

    fetch("/usuario/configuracion/guardar", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify(configuracion),
    })
    .then((response) => response.json())
    .then((data) => {
        if (data.success) {
            Swal.fire({
                icon: "success",
                title: "¡Configuración guardada!",
                text: data.message,
                confirmButtonColor: "#82b48e",
            });
        } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: data.message,
                confirmButtonColor: "#82b48e",
            });
        }
    })
    .catch((error) => {
        console.error("Error:", error);
        Swal.fire({
            icon: "error",
            title: "Error de conexión",
            text: "No se pudo guardar la configuración",
            confirmButtonColor: "#82b48e",
        });
    })
    .finally(() => {
        guardarBtn.disabled = false;
        guardarBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Guardar Configuración';
    });
}