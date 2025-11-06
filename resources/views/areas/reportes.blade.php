<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Reportes</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/areas/reportes.css') }}">

    <!-- ICONO -->
    <link rel="icon" type="image/png" href="{{ asset('img/LETRA_LOGO.png') }}" />
</head>

<body>


        <div class="d-flex min-vh-100" id="app-wrapper">

        <!-- SIDEBAR -->
        <aside id="sidebar" class="sidebar bg-azul-claro d-flex flex-column align-items-center">
            <div class="sidebar-top w-100 text-center py-3">
                <!-- Logo -->
                <div class="logo-area w-100 d-flex align-items-center justify-content-center">
                    <a href="{{ route('areas.inicio') }}">
                        <img src="{{ asset('img/LOGO_SIGMAT.png') }}" alt="Logo SIGMAT" class="img-fluid sidebar-logo">
                    </a>
                </div>
            </div>

            <nav class="nav flex-column w-100 px-1 mt-3" id="menu">
                <a href="{{ route('areas.inicio') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('areas.inicio') ? 'active' : '' }}"
                    data-name="inicio">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>

                <a href="{{ route('areas.solicitudes') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('areas.solicitudes') ? 'active' : '' }}"
                    data-name="mis">
                    <i class="bi bi-list-task menu-icon"></i>
                    <span class="menu-text">Solicitudes</span>
                </a>

                <a href="{{ route('areas.agenda_mantenimiento_preventivo') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('areas.agenda_mantenimiento_preventivo') ? 'active' : '' }}"
                    data-name="mis">
                    <i class="bi bi-calendar-fill menu-icon"></i>
                    <span class="menu-text">Agenda <br>mantenimiento <br>preventivo</span>
                </a>

                <a href="{{ route('areas.reportes') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('areas.reportes') ? 'active' : '' }}"
                    data-name="pdf">
                    <i class="bi bi-file-earmark-pdf-fill menu-icon"></i>
                    <span class="menu-text">Reportes</span>
                </a>

                <a href="{{ route('notificaciones') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('notificaciones') ? 'active' : '' }}"
                    data-name="noti">
                    <i class="bi bi-bell-fill menu-icon"></i>
                    <span class="menu-text">Notificaciones</span>
                </a>

                <div class="sidebar-divider my-2 w-100"></div>

                <a href="{{ route('supervisor.cuenta') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('supervisor.cuenta') ? 'active' : '' }}"
                    data-name="cuenta">
                    <i class="bi bi-person-fill menu-icon"></i>
                    <span class="menu-text">Cuenta</span>
                </a>

                <a href="{{ route('supervisor.configuracion') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('supervisor.configuracion') ? 'active' : '' }}"
                    data-name="config">
                    <i class="bi bi-gear-fill menu-icon"></i>
                    <span class="menu-text">Configuración</span>
                </a>

                <a href="#" class="d-flex align-items-center gap-2 nav-link menu-item" data-name="ayuda">
                    <i class="bi bi-question-circle-fill menu-icon"></i>
                    <span class="menu-text">Ayuda</span>
                </a>

                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="d-flex align-items-center gap-2 nav-link menu-item" data-name="cerrar">
                    <i class="bi bi-box-arrow-right menu-icon"></i>
                    <span class="menu-text">Cerrar sesión</span>
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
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
                    <a href="{{ route('areas.cuenta') }}" class="profile">
                        @if (Auth::user()->cuenta && Auth::user()->cuenta->foto_perfil_url)
                            <img src="{{ asset('storage/' . Auth::user()->cuenta->foto_perfil_url) }}" alt="Perfil">
                        @else
                            <img src="{{ asset('img/icono-perfil.png') }}" alt="Perfil">
                        @endif
                    </a>

                    <!-- Nombre y rol (solo visible en tablet y desktop) -->
                    <div class="d-none d-md-block ms-2">
                        <span class="fw-bold text-white d-block">
                            {{ Auth::user()->nombre }} {{ Auth::user()->apellido_paterno }}
                        </span>
                        <small class="text-white d-block">{{ Auth::user()->rol->nombre }}</small>
                    </div>
                </div>

            </header>
            
            <!--TERMINA CODIGO PARA MENU----------------------------------------------------------------------------->

            <!-- CONTENT -->
            <main class="app-content p-4">
                <!-- Aquí dejas el espacio para el contenido de cada interfaz -->
                <main class="container">
                    <h1 class="title">REPORTES DE SOLICITUDES</h1>

                    <!-- Filtros -->
                    <section class="filters postdraft" aria-label="Filtros de búsqueda">
                        <h2 class="sr-only">Buscar por</h2>
                        <div class="filters-row">
                            <div class="filter-item">
                                <label for="yearSelect">Año</label>
                                <select id="yearSelect" class="select"></select>
                            </div>

                            <div class="filter-item">
                                <label for="monthSelect">Mes</label>
                                <select id="monthSelect" class="select"></select>
                            </div>

                            <div class="filter-item">
                                <label for="typeSelect">Tipo de mantenimiento</label>
                                <select id="typeSelect" class="select">
                                    <option value="Todos">Todos</option>
                                    <option value="Correctivo">Correctivo</option>
                                    <option value="Preventivo">Preventivo</option>
                                </select>
                            </div>
                        </div>

                        <div class="filters-actions">
                            <button id="btnSearch" class="btn primary">Buscar</button>
                            <button id="btnReset" class="btn ghost">Limpiar</button>
                        </div>
                    </section>

                    <!-- Resultados -->
                    <section class="results" aria-label="Resultados obtenidos">
                        <h2 class="subtitle">RESULTADOS OBTENIDOS</h2>
                        <ul id="resultsList" class="results-list">
                            <!-- Aquí se insertan dinámicamente los reportes -->
                        </ul>
                    </section>
                </main>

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
    <script src="{{ asset('js/areas/reportes.js') }}"></script>

</body>

</html>