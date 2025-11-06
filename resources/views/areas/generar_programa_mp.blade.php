<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Generar programa de mantenimiento preventivo</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/areas/generar_programa_mp.css') }}">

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
                <!-- ENCABEZADO (espacio reservado para imagen) -->
                <header class="bg-white border-bottom py-3">
                    <div class="container">
                        <div class="placeholder-header d-flex align-items-center justify-content-center">
                            <span class="text-muted">Encabezado (espacio reservado)</span>
                        </div>
                    </div>
                </header>


                <!-- Título central -->
                <div class="text-center mb-3">
                    <h3 class="fw-bold">PROGRAMA DE MANTENIMIENTO PREVENTIVO</h3>
                </div>

                <!-- Semestre / Año -->
                <div class="row gx-2 gy-2 align-items-center mb-3">
                    <div class="col-12 col-sm-6">
                        <label class="form-label mb-1">Semestre</label>
                        <input type="text" id="semestre" class="form-control" placeholder="Ej. 1 (I) ó 2 (II)">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label mb-1">Año</label>
                        <input type="number" id="anio" class="form-control" placeholder="Ej. 2025" min="1900"
                            max="2100">
                    </div>
                </div>

                <!-- Tabla contenedora con scroll -->
                <div class="table-holder card shadow-sm mb-3">
                    <div class="table-responsive table-responsive-custom">
                        <table class="table table-bordered mb-0 align-middle text-center" id="progTable">
                            <thead class="table-secondary">
                                <tr>
                                    <th style="width:4%">No.</th>
                                    <th style="width:40%">Servicio</th>
                                    <th style="width:10%">Tipo</th>
                                    <th style="width:8%">E</th>
                                    <th style="width:15%">Fecha</th>
                                    <th style="width:10%">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Fila inicial de ejemplo -->
                                <tr>
                                    <td data-label="No.">1</td>

                                    <td data-label="Servicio" class="text-start">
                                        <input type="text" class="form-control form-control-sm"
                                            placeholder="Describir servicio">
                                    </td>

                                    <td data-label="Tipo">
                                        <select class="form-select form-select-sm">
                                            <option value="">--</option>
                                            <option value="preventivo">Preventivo</option>
                                            <option value="correctivo">Correctivo</option>
                                            <option value="otro">Externo</option>
                                        </select>
                                    </td>

                                    <td data-label="E">
                                        <select class="form-select form-select-sm">
                                            <option value="P">P</option>
                                            <option value="R">R</option>
                                            <option value="O">O</option>
                                        </select>
                                    </td>

                                    <td data-label="Fecha">
                                        <input type="date" class="form-control form-control-sm">
                                    </td>

                                    <td data-label="Acciones">
                                        <div class="d-flex gap-1 justify-content-center">
                                            <button class="btn btn-sm btn-danger removeRow" title="Eliminar fila">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-between align-items-center">
                    <div>
                        <button id="addRowBtn" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> Añadir
                            fila</button>
                        <button id="resetBtn" class="btn btn-outline-secondary btn-sm"><i
                                class="bi bi-arrow-counterclockwise"></i> Reset</button>
                    </div>

                </div>


                <!-- Controles inferiores: Fecha elaboración/aprobación y nombres -->
                <div class="row gy-3 align-items-center mb-4">
                    <div class="col-12 col-md-6">
                        <label class="form-label">Fecha de elaboración</label>
                        <div class="input-group">
                            <input type="date" id="fechaElab" class="form-control">
                            <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label">Elaboró</label>
                        <input type="text" id="elaboro" class="form-control" placeholder="Nombre quien elaboró">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label">Fecha de aprobación</label>
                        <div class="input-group">
                            <input type="date" id="fechaAprob" class="form-control">
                            <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label">Aprobó</label>
                        <input type="text" id="aprobo" class="form-control" placeholder="Nombre quien aprobó">
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center align-items-center">
                    <div>
                        <button id="guardarBtn" class="btn btn-lg rounded-pill shadow">
                            <i class="bi bi-save me-2"></i> Guardar
                        </button>
                    </div>
                </div>


                <!-- PIE DE PÁGINA (espacio reservado) -->
                <footer class="bg-white border-top py-3 mt-4">
                    <div class="container text-center">
                        <div class="placeholder-footer d-flex align-items-center justify-content-center mb-2">
                            <small class="text-muted">Pie de página (espacio reservado)</small>
                        </div>
                       
                    </div>
                </footer>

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
    <script src="{{ asset('js/areas/generar_programa_mp.js') }}"></script>

</body>

</html>