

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

//TERMINA CODIGO PARA MENU----------------------------------------------------------------------------------------------

// Aquí puedes añadir funciones futuras para guardar en BD.
// De momento solo efectos básicos.

document.addEventListener("DOMContentLoaded", () => {
  // Simulación de guardado
  const btnGuardar = document.querySelector(".btn-guardar");
  btnGuardar.addEventListener("click", () => {
    alert("El formulario se guardaría en la base de datos (demo).");
  });
});
