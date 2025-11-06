<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Configuración</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/supervisor/configuracion.css') }}">

     <!-- ICONO -->
    <link rel="icon" type="image/png" href="{{ asset('img/LETRA_LOGO.png') }}" />

    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
</head>

<body>

    <div class="d-flex min-vh-100" id="app-wrapper">

        <!-- SIDEBAR -->
        <aside id="sidebar" class="sidebar bg-azul-claro d-flex flex-column align-items-center">
            <div class="sidebar-top w-100 text-center py-3">
                <!-- Logo -->
                <div class="logo-area w-100 d-flex align-items-center justify-content-center">
                    <a href="{{ route('supervisor.inicio') }}">
                        <img src="{{ asset('img/LOGO_SIGMAT.png') }}" alt="Logo SIGMAT" class="img-fluid sidebar-logo">
                    </a>
                </div>
            </div>

            <nav class="nav flex-column w-100 px-1 mt-3" id="menu">
                <a href="{{ route('supervisor.inicio') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('supervisor.inicio') ? 'active' : '' }}"
                    data-name="inicio">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>

                <a href="{{ route('supervisor.solicitudes') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('supervisor.solicitudes') ? 'active' : '' }}"
                    data-name="mis">
                    <i class="bi bi-list-task menu-icon"></i>
                    <span class="menu-text">Solicitudes</span>
                </a>

                <a href="{{ route('supervisor.reportes') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('supervisor.reportes') ? 'active' : '' }}"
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
                    <a href="{{ route('supervisor.cuenta') }}" class="profile">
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
                <div class="container py-4">
                    <div class="card rounded-4 p-4 shadow-sm border-0">
                        <div class="row g-4">
                            <!-- IZQUIERDA: Roles + Parámetros + Plantillas -->
                            <div class="col-lg-8 col-12">
                                <!-- Título + Botón roles -->
                                <div
                                    class="card shadow-sm mb-4 d-flex align-items-center justify-content-between mb-3 flex-wrap">
                                    <h4 class="fw-bold mb-2">GESTIÓN DE ROLES Y PERMISOS</h4>
                                    <button id="btnOpenRole" class="btn rounded-pill px-4 py-2">
                                        <i class="bi bi-person-plus-fill me-2"></i>Crear o modificar roles
                                    </button>
                                </div>

                                <!-- GESTIÓN DE ÁREAS (NUEVO) -->
                                <div class="card shadow-sm mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <h5 class="fw-bold mb-1">
                                                    <i class="bi bi-building me-2"></i>GESTIÓN DE ÁREAS
                                                </h5>
                                                <p class="text-muted small mb-0">
                                                    Administra las áreas del instituto
                                                </p>
                                            </div>
                                            <button class="btn rounded-pill px-4 py-2" id="btnCrearArea"
                                                style="background-color: var(--verde); color: white;">
                                                <i class="bi bi-plus-lg me-2"></i>Nueva Área
                                            </button>
                                        </div>

                                        <!-- Lista de áreas -->
                                        <div class="row g-3" id="areasContainer">
                                            <!-- Se llenará dinámicamente con JavaScript -->
                                        </div>

                                        <!-- Estado vacío -->
                                        <div class="text-center py-4 d-none" id="emptyStateAreas">
                                            <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                                            <p class="text-muted mt-2">No hay áreas registradas</p>
                                        </div>
                                    </div>
                                </div>



                                <!-- Parámetros generales -->
                                <div class="card shadow-sm mb-4">
                                    <h5 class="fw-bold">PARÁMETROS GENERALES DEL SISTEMA</h5>
                                    <div class="row gy-3">
                                        <!-- Días laborales -->
                                        <div class="col-md-6 col-12">
                                            <label class="form-label small text-muted">Días laborales</label>
                                            <div class="d-flex flex-wrap gap-2" id="diasContainer">
                                                <!-- Checkboxes generados por JS -->
                                            </div>
                                        </div>

                                        <!-- Horario -->
                                        <div class="col-md-6 col-12">
                                            <label class="form-label small text-muted">Horario de atención</label>
                                            <div class="d-flex gap-2">
                                                <input type="time" id="horaInicio"
                                                    class="form-control form-control-sm" />
                                                <input type="time" id="horaFin"
                                                    class="form-control form-control-sm" />
                                            </div>
                                        </div>

                                        <!-- Límites tiempo respuesta -->
                                        <div class="col-12 mt-2">
                                            <label class="form-label small text-muted">Límites de tiempo de respuesta
                                                por solicitud (horas)</label>
                                            <div class="row gy-2">
                                                <div class="col-sm-6">
                                                    <input type="number" id="limiteNormal" min="1"
                                                        class="form-control form-control-sm" placeholder="Ej. 48" />
                                                    <small class="text-muted">Tiempo normal (horas)</small>
                                                </div>
                                                <div class="col-sm-6">
                                                    <input type="number" id="limiteUrgente" min="1"
                                                        class="form-control form-control-sm" placeholder="Ej. 4" />
                                                    <small class="text-muted">Tiempo urgente (horas)</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Plantillas del sistema -->
                                <div class="card shadow-sm mb-4">
                                    <h5 class="fw-bold">PLANTILLAS DEL SISTEMA</h5>
                                    <p class="small text-muted mb-2">Crear y modificar plantillas exportables en PDF
                                        (encabezado y pie de página por tipo)</p>

                                    <div class="d-flex justify-content-end mb-3">
                                        <button class="btn btn-sm " id="btnCrearPlantilla"
                                            style="background-color: var(--verde); color: white;">
                                            <i class="bi bi-plus-lg me-1"></i> Crear plantilla
                                        </button>
                                    </div>

                                    <div id="plantillasList" class="row gy-3">
                                        <!-- Aquí se mostrarán las plantillas creadas -->
                                    </div>
                                </div>
                            </div>

                            <!-- DERECHA: Preferencias y guardar -->
                            <div class="col-lg-4 col-12">
                                <!-- Preferencias -->
                                <div class="card shadow-sm mb-4 d-flex flex-column h-10 justify-content-between">
                                    <div>
                                        <h5 class="fw-bold">Preferencias</h5>
                                        <div class="d-flex align-items-center justify-content-between mb-4">
                                            <div>
                                                <div class="small text-muted">Activar notificaciones por correo</div>
                                            </div>
                                            <div>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="activarCorreoSupervisor">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Crear periodos -->
                                <div class="card shadow-sm mb-4 d-flex flex-column h-10 justify-content-between">
                                    <h5 class="fw-bold">Crear nuevo periodo</h5>
                                    <form id="createPeriodForm">
                                        <div class="form-group">
                                            <label for="periodName">Nombre del periodo</label>
                                            <input type="text" id="periodName"
                                                placeholder="Ej: Enero - Junio 2025" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="startDate">Fecha de inicio</label>
                                            <input type="date" id="startDate" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="endDate">Fecha de término</label>
                                            <input type="date" id="endDate" required>
                                        </div>

                                        <button type="submit" class="btn primary">Guardar periodo</button>
                                    </form>

                                    <h3>Periodos creados</h3>
                                    <ul id="periodList" class="period-list"></ul>
                                </div>
                            </div>
                        </div>

                        <!-- Botón Guardar centrado abajo -->
                        <div class="mt-4 text-center">
                            <button id="guardarSupervisor"
                                class="btn btn-primary btn-lg rounded-4 px-5">Guardar</button>
                        </div>
                    </div>
                </div>

                <!-- Modal Crear/Editar Plantilla -->
                <div class="modal fade" id="modalPlantilla" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content rounded-4 shadow">
                            <div class="modal-header border-0">
                                <h5 class="modal-title fw-bold" id="modalPlantillaTitle">Crear plantilla</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="formPlantilla">
                                    <div class="mb-3">
                                        <label class="form-label">Nombre de la plantilla</label>
                                        <input type="text" id="plantillaNombre" class="form-control" required />
                                    </div>

                                    <div class="row gy-3">
                                        <div class="col-md-6 col-12">
                                            <label class="form-label small">Encabezado (imagen)</label>
                                            <input type="file" accept="image/*" id="inputHeader"
                                                class="form-control form-control-sm" />
                                            <div id="previewHeader" class="mt-2 small text-muted">No hay encabezado
                                            </div>
                                        </div>

                                        <div class="col-md-6 col-12">
                                            <label class="form-label small">Pie de página (imagen)</label>
                                            <input type="file" accept="image/*" id="inputFooter"
                                                class="form-control form-control-sm" />
                                            <div id="previewFooter" class="mt-2 small text-muted">No hay pie</div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end gap-2 mt-3">
                                        <button type="button" class="btn btn-outline-secondary"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-success"
                                            style="background-color: var(--verde);">Guardar plantilla</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Confirmación Guardado -->
                <div class="modal fade" id="modalConfirm" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm modal-dialog-centered">
                        <div class="modal-content rounded-4">
                            <div class="modal-body text-center py-4">
                                <div class="mb-3"><i class="bi bi-check-circle-fill text-success"
                                        style="font-size:2.4rem;"></i></div>
                                <div id="confirmText">Configuración guardada correctamente.</div>
                                <div class="mt-3">
                                    <button class="btn btn-success px-4" data-bs-dismiss="modal">Aceptar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Crear/Editar Área -->
                <div class="modal fade" id="modalArea" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 shadow">
                            <div class="modal-header border-0">
                                <h5 class="modal-title fw-bold" id="modalAreaTitle">Nueva Área</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="formArea">
                                    <input type="hidden" id="areaId">

                                    <div class="mb-3">
                                        <label for="areaNombre" class="form-label">Nombre del área <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="areaNombre"
                                            placeholder="Ej: Mantenimiento" required>
                                        <div class="invalid-feedback" id="errorNombre"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="areaDescripcion" class="form-label">Descripción (opcional)</label>
                                        <textarea class="form-control" id="areaDescripcion" rows="3" placeholder="Describe las funciones del área..."></textarea>
                                        <div class="form-text">Máximo 500 caracteres</div>
                                    </div>

                                    <div class="d-flex justify-content-end gap-2 mt-4">
                                        <button type="button" class="btn btn-outline-secondary"
                                            data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-success"
                                            style="background-color: var(--verde);">
                                            <i class="bi bi-check-lg me-1"></i>Guardar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Confirmación Eliminar Área -->
                <div class="modal fade" id="modalConfirmDeleteArea" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm modal-dialog-centered">
                        <div class="modal-content rounded-4">
                            <div class="modal-body text-center py-4">
                                <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 3rem;"></i>
                                <h5 class="mt-3 fw-bold">¿Eliminar área?</h5>
                                <p class="text-muted mb-0" id="deleteAreaMessage">Esta acción no se puede deshacer</p>
                                <div class="d-flex gap-2 justify-content-center mt-4">
                                    <button class="btn btn-outline-secondary px-4"
                                        data-bs-dismiss="modal">Cancelar</button>
                                    <button class="btn btn-danger px-4" id="btnConfirmDeleteArea">Eliminar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Gestión de Roles y Permisos -->
                <div class="modal fade" id="modalRoles" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content rounded-4 shadow">
                            <div class="modal-header border-0"
                                style="background: linear-gradient(135deg, var(--azul-oscuro) 0%, var(--verde) 100%);">
                                <h5 class="modal-title fw-bold text-white">
                                    <i class="bi bi-shield-lock-fill me-2"></i>Gestión de Roles y Permisos
                                </h5>
                                <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">

                                <!-- Tabs de Roles -->
                                <ul class="nav nav-pills mb-4" id="rolesTab" role="tablist">
                                    <!-- Se llenarán dinámicamente con JavaScript -->
                                </ul>

                                <!-- Contenido de los Tabs -->
                                <div class="tab-content" id="rolesTabContent">
                                    <!-- Se llenará dinámicamente con JavaScript -->
                                </div>

                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-secondary rounded-pill px-4"
                                    data-bs-dismiss="modal">
                                    <i class="bi bi-x-lg me-2"></i>Cerrar
                                </button>
                                <button type="button" class="btn btn-success rounded-pill px-4"
                                    id="btnGuardarPermisos" style="background-color: var(--verde);">
                                    <i class="bi bi-check-lg me-2"></i>Guardar Cambios
                                </button>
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

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Tu JS -->
    <script src="{{ asset('js/supervisor/configuracion.js') }}"></script>

</body>

</html>
