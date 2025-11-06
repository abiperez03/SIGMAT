console.log("✅ Script inicio.js cargado correctamente");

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

//TERMINA CODIGO PARA MENU----------------------------------------------------------------------------------------------

// SIGMAT - Solicitudes JavaScript (SUPERVISOR)

document.addEventListener('DOMContentLoaded', function() {
    console.log('Sistema de Solicitudes por Area iniciado');
    
    inicializarAnimaciones();
    inicializarDropdowns();
});

// Animaciones de entrada para las tarjetas
function inicializarAnimaciones() {
    const cards = document.querySelectorAll('.card-area');
    
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 * index);
    });
    
    console.log('Animaciones inicializadas');
}

// Inicializar comportamiento de dropdowns
function inicializarDropdowns() {
    const dropdownButtons = document.querySelectorAll('.btn-dropdown');
    
    dropdownButtons.forEach(button => {
        button.addEventListener('show.bs.dropdown', function() {
            this.style.transform = 'scale(1.02)';
        });
        
        button.addEventListener('hide.bs.dropdown', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Efecto hover en items del dropdown
    const dropdownItems = document.querySelectorAll('.dropdown-item');
    
    dropdownItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.paddingLeft = '1.5rem';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.paddingLeft = '1rem';
        });
    });
    
    console.log('Dropdowns inicializados');
}

console.log('Script de Solicitudes por Area cargado completamente');