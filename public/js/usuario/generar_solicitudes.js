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
            sidebar.contains(target) || (hamburger && hamburger.contains(target));
        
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
    linksWithHash.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
        });
    });
});


//TERMINA CODIGO PARA MENU----------------------------------------------------------------------------------------------

