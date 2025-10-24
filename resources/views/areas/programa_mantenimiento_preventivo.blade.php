<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Solicitudes</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/areas/programa_mantenimiento_preventivo.css') }}">

    <!--ICONO-->
    <link rel="icon" type="image/png" href="/public/img/LETRA_LOGO.png" />
</head>

<body>


    <div class="d-flex min-vh-100" id="app-wrapper">

        <!-- SIDEBAR -->
        <aside id="sidebar" class="sidebar bg-azul-claro d-flex flex-column align-items-center">
            <div class="sidebar-top w-100 text-center py-3">
                <!-- image/logo area: ocupa el ancho del menu -->
                <div class="logo-area w-100 d-flex align-items-center justify-content-center">
                    <a href="/public/html/areas/inicio.html">
                        <img src="/public/img/LOGO_SIGMAT.png" alt="Logo SIGMAT" class="img-fluid sidebar-logo">
                    </a>

                </div>
            </div>

            <nav class="nav flex-column w-100 px-1 mt-3" id="menu">
                <a href="/public/html/areas/inicio.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="inicio">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>

                <a href="/public/html/areas/solicitudes.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="solicitudes">
                    <i class="bi bi-list-task menu-icon"></i>
                    <span class="menu-text">Solicitudes</span>
                </a>
                
                 <a href="/public/html/areas/agenda_mantenimiento_preventivo.html" class="nav-link d-flex align-items-center gap-2 menu-item active" data-name="agenda">
                    <i class="bi bi-calendar-fill menu-icon"></i>
                    <span class="menu-text">Agenda <br>mantenimiento <br>preventivo</span>
                </a>

                <a href="/public/html/areas/reportes.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="reportes">
                    <i class="bi bi-file-earmark-pdf-fill menu-icon"></i>
                    <span class="menu-text">Reportes</span>
                </a>

                <a href="/public/html/notificaciones.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="notificaciones">
                    <i class="bi bi-bell-fill menu-icon"></i>
                    <span class="menu-text">Notificaciones</span>
                </a>

                <div class="sidebar-divider my-2 w-100"></div>

                <a href="/public/html/areas/cuenta.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="cuenta">
                    <i class="bi bi-person-fill menu-icon"></i>
                    <span class="menu-text">Cuenta</span>
                </a>

                <a href="/public/html/areas/configuracion.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="config">
                    <i class="bi bi-gear-fill menu-icon"></i>
                    <span class="menu-text">Configuración</span>
                </a>

                <a href="/public/html/areas/" class="d-flex align-items-center gap-2 nav-link menu-item" data-name="ayuda">
                    <i class="bi bi-question-circle-fill menu-icon"></i>
                    <span class="menu-text">Ayuda</span>
                </a>

                <a href="/public/index.html" class="d-flex align-items-center gap-2 nav-link menu-item" data-name="cerrar">
                    <i class="bi bi-box-arrow-right menu-icon"></i>
                    <span class="menu-text">Cerrar sesión</span>
                </a>
            </nav>

        </aside>

        <!-- MAIN CONTENT AREA -->
        <div class="flex-grow-1 d-flex flex-column">

            <!-- HEADER -->
            <header class="app-header d-flex align-items-center justify-content-between px-4">
                <div class="d-flex align-items-center gap-3 header-left">

                    <!-- mobile hamburger: visible en pantallas pequeñas -->
                    <button id="btn-hamburger" class="btn btn-ghost d-md-none p-2 me-1" aria-label="menu">
                        <i class="bi bi-list fs-3"></i>
                    </button>

                    <h1 class="welcome-title mb-0">Bienvenido</h1>
                </div>

                <!-- Perfil dentro de la navbar -->
                <div class="d-flex align-items-center ms-3">
                    <!-- Foto de perfil -->
                    <a href="/public/html/areas/cuenta.html">
                        <img src="/public/img/icono-perfil.png" alt="Perfil" class="rounded-circle me-2" width="40"
                            height="40">
                    </a>

                    <!-- Nombre y rol (solo visible en tablet y desktop) -->
                    <div class="d-none d-md-block">
                        <span class="fw-bold text-white">Sergio Caralampio</span><br>
                        <small class="text-white">Jefe del área de cómputo</small>
                    </div>
                </div>

            </header>
            <!--TERMINA CODIGO PARA MENU----------------------------------------------------------------------------->

            <!-- CONTENT -->
            <main class="app-content p-4">
                

                <main class="container my-4">
                    <!-- Title -->
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">PROGRAMA DE MANTENIMIENTO PREVENTIVO</h3>
                    </div>

                    <!-- Semestre / Año (no editables) -->
                    <div class="row g-3 align-items-center mb-4">
                        <div class="col-sm-6 col-md-3">
                            <label class="form-label small">Semestre</label>
                            <div class="non-editable p-2 rounded" id="semestreDisplay">9</div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <label class="form-label small">Año</label>
                            <div class="non-editable p-2 rounded" id="anioDisplay">2025</div>
                        </div>

                        <!-- Spacer -->
                        <div class="col-12 d-md-none"></div>

                        <div class="col-sm-6 col-md-3">
                            <label class="form-label small">Fecha de elaboración</label>
                            <div class="non-editable p-2 rounded" id="fechaElab">2025-01-10</div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <label class="form-label small">Fecha de aprobación</label>
                            <div class="non-editable p-2 rounded" id="fechaAprob">2025-02-05</div>
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <label class="form-label small">Elaboró</label>
                            <div class="non-editable p-2 rounded" id="elaboro">Ing. Ejemplo</div>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <label class="form-label small">Aprobó</label>
                            <div class="non-editable p-2 rounded" id="aprobo">Ing. Ejemplo 2</div>
                        </div>
                    </div>

                    <!-- Calendar control header -->
                    <div class="d-flex justify-content-between align-items-center mb-2 gap-2 flex-wrap">
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-outline-primary btn-sm" id="prevMonthBtn" title="Mes anterior"><i
                                    class="bi bi-chevron-left"></i></button>
                            <div class="fw-semibold" id="currentMonthLabel">Agosto 2025</div>
                            <button class="btn btn-outline-primary btn-sm" id="nextMonthBtn" title="Mes siguiente"><i
                                    class="bi bi-chevron-right"></i></button>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <select id="monthSelect" class="form-select form-select-sm"></select>
                            <!-- Year display (no editable) -->
                            <div class="non-editable p-2 rounded" style="min-width:90px" id="yearDisplay">2025</div>
                        </div>
                    </div>

                    <!-- Calendar container -->
                    <div id="calendarContainer" class="row gy-3">
                        <!-- JS will populate months here -->
                    </div>

                    <!-- Legend -->
                    <div class="mt-3">
                        <ul class="list-inline small">
                            <li class="list-inline-item"><span class="legend-dot available me-2"></span>Disponible</li>
                            <li class="list-inline-item"><span class="legend-dot not-available me-2"></span>No
                                disponible</li>
                            <li class="list-inline-item"><span class="legend-dot no-service me-2"></span>Día sin
                                servicio</li>
                        </ul>
                    </div>

                    <!-- Save button (visual) -->
                    <div class="text-center my-4">
                        <button id="guardarBtn" class="btn  btn-lg px-4 rounded-pill">
                            <i class="bi bi-save2 me-2"></i>Guardar
                        </button>
                    </div>
                </main>

                

                <!-- Modal: Day Requests (small bubble) -->
                <div class="modal fade" id="dayRequestsModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm modal-dialog-centered">
                        <div class="modal-content shadow-lg">
                            <div class="modal-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0" id="dayRequestsTitle">No. - 10</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Cerrar"></button>
                                </div>
                                <ul class="list-group list-group-flush" id="requestsList">
                                    <!-- JS inserts items like: li with number + buttons -->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal: View Request (detailed) -->
                <div class="modal fade" id="viewRequestModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content shadow-lg">
                            <div class="modal-header">
                                <h5 class="modal-title">Ver Solicitud</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <form id="viewRequestForm">
                                    <div class="mb-2">
                                        <label class="form-label small">Número de solicitud</label>
                                        <input type="text" class="form-control" id="reqNumber" readonly>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">Servicio</label>
                                        <input type="text" class="form-control" id="reqService" readonly>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small">Tipo</label>
                                        <input type="text" class="form-control" id="reqType" readonly>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" value="" id="reqPRO">
                                        <label class="form-check-label small" for="reqPRO">Es PRO</label>
                                    </div>

                                    <div class="text-end">
                                        <button type="button" class="btn btn-primary"
                                            id="saveRequestBtn">Guardar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </main>

            <!--EMPIEZA CODIGO PARA MENU----------------------------------------------------------------------------->
        </div>
    </div>

    <!-- Modal para mostrar búsqueda -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Búsqueda</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <!-- 🔎 Input dentro del modal -->
                    <input type="text" id="searchInputModal" class="form-control mb-2"
                        placeholder="Escribe aquí tu búsqueda...">

                    <!-- Botón para ejecutar la búsqueda -->
                    <button class="btn w-100 custom-btn-search" id="btnSearchModal">Buscar</button>

                    <!-- Resultado opcional -->
                    <p class="mt-3" id="searchResultText"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Tu JS -->
    <script src="{{ asset('js/areas/programa_mantenimiento_preventivo.js') }}"></script>

</body>

</html>