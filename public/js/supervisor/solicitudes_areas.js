console.log("✅ solicitudes_areas.js cargado correctamente");

// Manejo del menú
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const hamburger = document.getElementById("btn-hamburger");
    const menuItems = document.querySelectorAll("#menu .menu-item");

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

    // 4) Soporte touch
    let touchStartX = 0;
    sidebar.addEventListener("touchstart", (e) => {
        touchStartX = e.touches[0].clientX;
    });

    // 5) Expandir/cerrar sidebar hover
    sidebar.addEventListener("mouseenter", () => {
        if (window.innerWidth > 767) sidebar.classList.add("expanded");
    });
    sidebar.addEventListener("mouseleave", () => {
        if (window.innerWidth > 767) sidebar.classList.remove("expanded");
    });

    // 6) Ajustes al redimensionar
    window.addEventListener("resize", () => {
        if (window.innerWidth > 767) {
            sidebar.classList.remove("mobile-open");
        }
    });

    // Inicializar eventos de los botones
    inicializarBotones();
});

//TERMINA CODIGO PARA MENU----------------------------------------------------------------------------------------------

// SIGMAT - Solicitudes Areas JavaScript (SUPERVISOR)

document.addEventListener('DOMContentLoaded', function() {
    console.log('Sistema de Solicitudes por Area cargado');
    console.log('Area ID:', AREA_ID);
    console.log('Area Nombre:', AREA_NOMBRE);
    
    inicializarTarjetas();
});

// Inicializar efectos de las tarjetas
function inicializarTarjetas() {
    const tarjetas = document.querySelectorAll('.card-solicitud');
    
    tarjetas.forEach(tarjeta => {
        // Efecto de entrada con animación
        tarjeta.style.opacity = '0';
        tarjeta.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            tarjeta.style.transition = 'all 0.5s ease';
            tarjeta.style.opacity = '1';
            tarjeta.style.transform = 'translateY(0)';
        }, 100);
        
        // Efecto de clic
        tarjeta.addEventListener('click', function(e) {
            // Efecto de pulsación
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
    
    console.log('Tarjetas inicializadas correctamente');
}

console.log('Script de Solicitudes Areas cargado completamente');