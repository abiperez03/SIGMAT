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

// descargas_usuario.js
document.addEventListener("DOMContentLoaded", () => {
  const inputBuscar = document.getElementById("buscar");
  const ordenarLink = document.getElementById("ordenar");
  const tbody = document.getElementById("tabla-solicitudes");

  // BUSCAR: filtra por todo el texto de la fila
  inputBuscar.addEventListener("keyup", () => {
    const q = inputBuscar.value.trim().toLowerCase();
    Array.from(tbody.querySelectorAll("tr")).forEach((tr) => {
      tr.style.display = tr.textContent.toLowerCase().includes(q) ? "" : "none";
    });
  });

  // ORDENAR por fecha (columna 3 = índice 3)
  let orderDesc = true;
  ordenarLink.addEventListener("click", (e) => {
    e.preventDefault();
    orderDesc = !orderDesc;
    ordenarLink.textContent = orderDesc ? "Reciente ▼" : "Antiguo ▼";
    sortByDate(orderDesc);
  });

  // función de ordenación robusta para formatos en español
  function sortByDate(desc = true) {
    const rows = Array.from(tbody.querySelectorAll("tr"));
    rows.sort((a, b) => {
      const ta = a.cells[3].innerText.trim(); // columna Fecha (índice 3)
      const tb = b.cells[3].innerText.trim();
      const da = parseSpanishDate(ta);
      const db = parseSpanishDate(tb);
      const na = isNaN(+da) ? (desc ? -Infinity : Infinity) : +da;
      const nb = isNaN(+db) ? (desc ? -Infinity : Infinity) : +db;
      return desc ? nb - na : na - nb;
    });
    rows.forEach((r) => tbody.appendChild(r));
  }

  // Parser de fechas en español (dd/mm/yyyy, dd month yyyy, yyyy-mm-dd)
  function parseSpanishDate(text) {
    if (!text) return new Date(NaN);
    let t = text.toLowerCase().replace(/,/g, "").trim();
    t = t.replace(/\s+de\s+/g, " ");
    const months = {
      enero: 0,
      febrero: 1,
      marzo: 2,
      abril: 3,
      mayo: 4,
      junio: 5,
      julio: 6,
      agosto: 7,
      septiembre: 8,
      setiembre: 8,
      octubre: 9,
      noviembre: 10,
      diciembre: 11,
    };
    // yyyy-mm-dd
    if (/^\d{4}-\d{2}-\d{2}$/.test(t)) return new Date(t);
    // dd/mm/yyyy
    if (/^\d{1,2}\/\d{1,2}\/\d{4}$/.test(t)) {
      const [d, m, y] = t.split("/");
      return new Date(parseInt(y, 10), parseInt(m, 10) - 1, parseInt(d, 10));
    }
    const parts = t.split(/\s+/);
    for (let i = 0; i < parts.length; i++) {
      if (months.hasOwnProperty(parts[i])) {
        const m = months[parts[i]];
        let day = null,
          year = null;
        if (i > 0 && /^\d{1,2}$/.test(parts[i - 1]))
          day = parseInt(parts[i - 1], 10);
        if (i < parts.length - 1 && /^\d{4}$/.test(parts[i + 1]))
          year = parseInt(parts[i + 1], 10);
        if (day && year) return new Date(year, m, day);
      }
    }
    // fallback: números
    const nums = t.match(/\d{1,4}/g);
    if (nums && nums.length >= 3) {
      const n1 = parseInt(nums[0], 10),
        n2 = parseInt(nums[1], 10),
        n3 = parseInt(nums[2], 10);
      if (n1 <= 31 && n3 >= 1000) return new Date(n3, n2 - 1, n1);
      if (n1 >= 1000) return new Date(n1, n2 - 1, n3);
    }
    return new Date(NaN);
  }

  // Inicial ordenar por reciente
  sortByDate(orderDesc);

  // COMPORTAMIENTO de abrir PDF en nueva ventana:
  // Los enlaces ya tienen target="_blank". Si quieres hacer tracking o comprobación
  // puedes interceptar clicks aquí:
  document.querySelectorAll(".pdf-link").forEach((a) => {
    a.addEventListener("click", (e) => {
      // demo: dejamos que abra la pestaña normalmente
      // si quieres mostrar un spinner o registrar el click, hazlo aquí
      // ejemplo (no obligatorio):
      // window.open(a.href, '_blank', 'noopener');
    });
  });
});
