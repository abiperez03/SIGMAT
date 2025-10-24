<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Configuración</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/supervisor/configuracion.css') }}">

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
                    <a href="/public/html/supervisor/inicio.html">
                        <img src="/public/img/LOGO_SIGMAT.png" alt="Logo SIGMAT" class="img-fluid sidebar-logo">
                    </a>

                </div>
            </div>

            <nav class="nav flex-column w-100 px-1 mt-3" id="menu">
                <a href="/public/html/supervisor/inicio.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="inicio">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>

                <a href="/public/html/supervisor/solicitudes.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="solicitudes">
                    <i class="bi bi-list-task menu-icon"></i>
                    <span class="menu-text">Solicitudes</span>
                </a>

                <a href="/public/html/supervisor/reportes.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="reportes">
                    <i class="bi bi-file-earmark-pdf-fill menu-icon"></i>
                    <span class="menu-text">Reportes</span>
                </a>

                <a href="/public/html/notificaciones.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="notificaciones">
                    <i class="bi bi-bell-fill menu-icon"></i>
                    <span class="menu-text">Notificaciones</span>
                </a>

                <div class="sidebar-divider my-2 w-100"></div>

                <a href="/public/html/supervisor/cuenta.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="cuenta">
                    <i class="bi bi-person-fill menu-icon"></i>
                    <span class="menu-text">Cuenta</span>
                </a>

                <a href="/public/html/supervisor/configuracion.html" class="nav-link d-flex align-items-center gap-2 menu-item active" data-name="config">
                    <i class="bi bi-gear-fill menu-icon"></i>
                    <span class="menu-text">Configuración</span>
                </a>

                <a href="#" class="d-flex align-items-center gap-2 nav-link menu-item" data-name="ayuda">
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
                    <a href="/public/html/supervisor/cuenta.html">
                        <img src="/public/img/icono-perfil.png" alt="Perfil" class="rounded-circle me-2" width="40"
                            height="40">
                    </a>


                    <!-- Nombre y rol (solo visible en tablet y desktop) -->
                    <div class="d-none d-md-block">
                        <span class="fw-bold text-white">César Flores</span><br>
                        <small class="text-white">Supervisor general</small>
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
                                                <input type="time" id="horaFin" class="form-control form-control-sm" />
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
                                        <button class="btn btn-sm " id="btnCrearPlantilla" style="background-color: var(--verde); color: white;">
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
                                            <input type="text" id="periodName" placeholder="Ej: Enero - Junio 2025"
                                                required>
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
                                        <button type="submit" class="btn btn-success" style="background-color: var(--verde);">Guardar plantilla</button>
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
    <script src="{{ asset('js/supervisor/configuración.js') }}"></script>

</body>

</html>