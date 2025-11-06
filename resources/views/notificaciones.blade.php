<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Notificaciones</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/notificaciones.css') }}">

      <!-- ICONO -->
    <link rel="icon" type="image/png" href="{{ asset('img/LETRA_LOGO.png') }}" />
</head>

<body>

    <div class="d-flex min-vh-100" id="app-wrapper">

        <!-- SIDEBAR -->
        <aside id="sidebar" class="sidebar bg-azul-claro d-flex flex-column align-items-center">
            <div class="sidebar-top w-100 text-center py-3">
                <!-- image/logo area: ocupa el ancho del menu -->
                <div class="logo-area w-100 d-flex align-items-center justify-content-center">
                    <a href="/public/html/usuario/inicio.html">
                        <img src="/public/img/LOGO_SIGMAT.png" alt="Logo SIGMAT" class="img-fluid sidebar-logo">
                    </a>

                </div>
            </div>

            <nav class="nav flex-column w-100 px-1 mt-3" id="menu">
                <a href="/public/html/usuario/inicio.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="inicio">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>

                <a href="/public/html/usuario/generar_solicitudes.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="nueva">
                    <i class="bi bi-plus-square menu-icon"></i>
                    <span class="menu-text">Nueva solicitud</span>
                </a>

                <a href="/public/html/usuario/historial_solicitudes.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="mis">
                    <i class="bi bi-list-task menu-icon"></i>
                    <span class="menu-text">Mis solicitudes</span>
                </a>

                <a href="/public/html/usuario/descargar_comprobantes.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="pdf">
                    <i class="bi bi-file-earmark-pdf-fill menu-icon"></i>
                    <span class="menu-text">Descargar <br>comprobantes</span>
                </a>

                <a href="/public/html/notificaciones.html" class="nav-link d-flex align-items-center gap-2 menu-item active"
                    data-name="noti">
                    <i class="bi bi-bell-fill menu-icon"></i>
                    <span class="menu-text">Notificaciones</span>
                </a>

                <div class="sidebar-divider my-2 w-100"></div>

                <a href="/public/html/usuario/cuenta.html" class="nav-link d-flex align-items-center gap-2 menu-item"
                    data-name="cuenta">
                    <i class="bi bi-person-fill menu-icon"></i>
                    <span class="menu-text">Cuenta</span>
                </a>

                <a href="/public/html/usuario/configuracion.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="config">
                    <i class="bi bi-gear-fill menu-icon"></i>
                    <span class="menu-text">Configuración</span>
                </a>

                <a href="#" class="d-flex align-items-center gap-2 nav-link menu-item" data-name="ayuda">
                    <i class="bi bi-question-circle-fill menu-icon"></i>
                    <span class="menu-text">Ayuda</span>
                </a>

                <a href="/public/index.html" class="d-flex align-items-center gap-2 nav-link menu-item"
                    data-name="cerrar">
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
                    <a href="/public/html/usuario/cuenta.html">
                        <img src="/public/img/icono-perfil.png" alt="Perfil" class="rounded-circle me-2" width="40"
                            height="40">
                    </a>


                    <!-- Nombre y rol (solo visible en tablet y desktop) -->
                    <div class="d-none d-md-block">
                        <span class="fw-bold text-white">Yire Díaz</span><br>
                        <small class="text-white">Solicitante</small>
                    </div>
                </div>


            </header>
            <!--TERMINA CODIGO PARA MENU----------------------------------------------------------------------------->

            <!-- CONTENT -->
            <main class="app-content p-4">
                <!-- Aquí dejas el espacio para el contenido de cada interfaz -->
                <div class="container py-4">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 col-md-10 col-12">

                            <!-- Header -->
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h2 class="mb-0" id="tituloPanel">NOTIFICACIONES</h2>

                                <div class="d-flex align-items-center gap-3">
                                    <!-- Selector area (puede venir del servidor) -->
                                    <select id="areaSelect" class="form-select form-select-sm"
                                        style="min-width: 160px;">
                                        <option value="Todas">Todas las áreas</option>
                                        <option value="Cómputo">Cómputo</option>
                                        <option value="Mantenimiento">Mantenimiento</option>
                                        <option value="Recursos">Recursos Materiales</option>
                                        <option value="Supervision">Supervisión</option>
                                    </select>

                                    <!-- Campana -->
                                    <div class="position-relative">
                                        <button id="btnBell" class="btn btn-outline-secondary shadow-sm"
                                            title="Notificaciones">
                                            <i class="bi bi-bell-fill"></i>
                                        </button>
                                        <span id="badgeCount"
                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
                                            0
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Navegación de filtros -->
                            <ul id="filtroTabs" class="nav nav-tabs mb-3">
                                <li class="nav-item">
                                    <a class="nav-link active" data-filter="all" href="#">Todas</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-filter="urgent" href="#">Urgentes</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-filter="pending" href="#">Pendientes</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-filter="attended" href="#">Atendidas</a>
                                </li>
                            </ul>

                            <!-- Contenedor de notificaciones -->
                            <div id="notiContainer" class="list-group">
                                <!-- Render JS -->
                            </div>

                            <!-- Estado vacío -->
                            <div id="emptyState" class="text-center text-muted py-5 d-none">
                                <i class="bi bi-inbox" style="font-size: 48px;"></i>
                                <p class="mt-3 mb-0">No hay notificaciones para los filtros seleccionados.</p>
                            </div>

                        </div>
                    </div>
                </div>

            </main>

            <!-- Modal Recordatorio -->
            <div class="modal fade" id="modalRecordatorio" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-4">
                        <div class="modal-body text-center p-4" style="background-color:#e5edf9; border-radius: 1rem;">

                            <div class="d-flex justify-content-center mb-3">
                                <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:60px; height:60px;">
                                    <i class="bi bi-bell" style="font-size:1.5rem;"></i>
                                </div>
                            </div>

                            <p id="recordatorioTexto" class="mb-3 fs-5 fw-medium text-dark">
                                Tienes 3 notificaciones sin leer. <br> ¿Marcar todas como leídas?
                            </p>

                            <hr>

                            <h6 class="fw-bold text-dark">RECORDATORIO</h6>

                            <div class="d-flex justify-content-center gap-3 mt-3">
                                <button class="btn btn-success px-4" id="btnMarcarTodas">Sí, marcar</button>
                                <button class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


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
    <script src="{{ asset('js/notificacioes.js') }}"></script>

</body>

</html>