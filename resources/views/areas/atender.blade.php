<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Atender</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/areas/atender.css') }}">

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

                <a href="/public/html/areas/solicitudes.html" class="nav-link d-flex align-items-center gap-2 menu-item active" data-name="solicitudes">
                    <i class="bi bi-list-task menu-icon"></i>
                    <span class="menu-text">Solicitudes</span>
                </a>
                
                 <a href="/public/html/areas/agenda_mantenimiento_preventivo.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="agenda">
                    <i class="bi bi-calendar-fill menu-icon"></i>
                    <span class="menu-text">Agenda <br>mantenimiento <br>preventivo</span>
                </a>

                <a href="/public/html/areas/reportes.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="reportes">
                    <i class="bi bi-file-earmark-pdf-fill menu-icon"></i>
                    <span class="menu-text">Reportes</span>
                </a>

                <a href="/public/html/notificaciones.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="noti">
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
                <!-- Aquí dejas el espacio para el contenido de cada interfaz -->

                <div class="container my-4 formulario-container">

                    <!-- Encabezado -->
                    <div class="encabezado text-center p-4 mb-3 border rounded">
                        [Espacio para plantilla de encabezado]
                    </div>

                    <h4 class="text-center mb-4 titulo-principal">ORDEN DE TRABAJO DE MANTENIMIENTO</h4>

                    <form>
                        <!-- Número de control -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Número de control (1)</label>
                            <input type="text" class="form-control">
                        </div>

                        <!-- Mantenimiento -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mantenimiento (2)</label>
                            <br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="mantenimiento" id="interno">
                                <label class="form-check-label" for="interno">Interno</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="mantenimiento" id="externo">
                                <label class="form-check-label" for="externo">Externo</label>
                            </div>
                        </div>

                        <!-- Tipo de servicio -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tipo de servicio (3)</label>
                            <input type="text" class="form-control">
                        </div>

                        <!-- Asignado a -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Asignado a (4)</label>
                            <input type="text" class="form-control">
                        </div>

                        <!-- Fecha de realización -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de realización (5)</label>
                            <div class="d-flex gap-2">
                                <input type="date" class="form-control">
                            </div>
                        </div>

                        <!-- Trabajo Realizado -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Trabajo Realizado (6)</label>
                            <textarea class="form-control" rows="4"></textarea>
                        </div>

                        <!-- Verificado y liberado -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Verificado y Liberado por (7)</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <input type="date" class="form-control w-auto">
                                <button type="button" class="btn btn-accion" data-bs-toggle="modal"
                                    data-bs-target="#modalFirmar">
                                    Firmar
                                </button>
                            </div>
                        </div>

                        <!-- Aprobado por -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Aprobado por (9)</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <input type="date" class="form-control w-auto">
                                <button type="button" class="btn btn-accion" data-bs-toggle="modal"
                                    data-bs-target="#modalFirmar">
                                    Firmar
                                </button>
                            </div>
                        </div>

                        <!-- Botón Guardar -->
                        <div class="text-center mt-4">
                            <button type="button" class="btn btn-guardar px-4 py-2">
                                Guardar
                            </button>
                        </div>
                    </form>

                    <!-- Pie de página -->
                    <div class="pie text-center p-4 mt-4 border rounded">
                        [Espacio para plantilla de pie de página]
                    </div>
                </div>

                <!-- Modal Firmar -->
                <div class="modal fade" id="modalFirmar" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content p-3">
                            <h5 class="modal-title mb-3">Seleccionar Firma</h5>
                            <div class="border p-4 text-center">[Espacio para firma guardada]</div>
                            <div class="text-end mt-3">
                                <a href="/public/html/areas/solicitudes_recibidas.html">
                                    <button class="btn btn-primary" >Guardar Firma</button>
                                </a>
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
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
    <script src="{{ asset('js/areas/atender.js') }}"></script>

</body>

</html>