<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Solicitudes recibidas</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/areas/solicitudes_recibidas.css') }}">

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
                <!-- Aquí dejas el espacio para el contenido de cada interfaz -->
                <div class="container my-4">
                     <h3 class="text-center fw-bold text-azul mb-4">SOLICITUDES RECIBIDAS</h3>

                     <!-- Barra de búsqueda y orden -->
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                        <div class="input-group buscador">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" id="buscar" class="form-control" placeholder="Buscar">
                        </div>

                        <div class="d-flex justify-content-end align-items-center mb-3">
                            <span class="me-2">Ordenar por</span>
                            <a href="#" id="ordenar" class="text-azul text-decoration-none">Reciente ▼</a>
                        </div>
                    </div>

                    <!-- Tabla de solicitudes -->
                    <div class="table-responsive">
                        <table class="table align-middle tabla-solicitudes">
                            <thead>
                                <tr>
                                    <th>Folio</th>
                                    <th>Solicitante</th>
                                    <th>Fecha</th>
                                    <th>Área</th>
                                    <th>Descripción</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tablaSolicitudes">
                                <!-- Ejemplo fila -->
                                <tr>
                                    <td data-label="Folio"><strong>F03M</strong></td>
                                    <td data-label="Solicitante">Ramiro Vásquez</td>
                                    <td data-label="Fecha">2 junio 2024</td>
                                    <td data-label="Área">Mantenimiento</td>
                                    <td data-label="Descripción">Se solicita…</td>
                                    <td>
                                        <select class="form-select form-select-sm estado-select">
                                            <option>Pendiente</option>
                                            <option>En proceso</option>
                                            <option>Finalizado</option>
                                        </select>
                                        <button class="btn btn-guardar btn-sm mt-2">Guardar</button>
                                    </td>
                                    <td>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalVer">Ver</button>
                                        <a href="/public/html/areas/atender.html" class="btn btn-accion">Atender</a>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalFirmar">Firmar</button>
                                    </td>
                                </tr>
                                <tr>
                                  <td data-label="Folio"><strong>F03M</strong></td>
                                    <td data-label="Solicitante">Ramiro Vásquez</td>
                                    <td data-label="Fecha">21 julio 2025</td>
                                    <td data-label="Área">Cómputo</td>
                                    <td data-label="Descripción">Se solicita…</td>
                                    <td>
                                        <select class="form-select form-select-sm estado-select">
                                            <option>Pendiente</option>
                                            <option selected>En proceso</option>
                                            <option>Finalizado</option>
                                        </select>
                                        <button class="btn btn-guardar btn-sm mt-2">Guardar</button>
                                    </td>
                                    <td>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalVer">Ver</button>
                                        <a href="/public/html/areas/atender.html" class="btn btn-accion">Atender</a>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalFirmar">Firmar</button>
                                    </td>
                                </tr>
                                <tr>
                                   <td data-label="Folio"><strong>F03M</strong></td>
                                    <td data-label="Solicitante">Ramiro Vásquez</td>
                                    <td data-label="Fecha">1 julio 2025</td>
                                    <td data-label="Área">Mantenimiento</td>
                                    <td data-label="Descripción">Se solicita…</td>
                                    <td>
                                        <select class="form-select form-select-sm estado-select">
                                            <option>Pendiente</option>
                                            <option selected>En proceso</option>
                                            <option>Finalizado</option>
                                        </select>
                                        <button class="btn btn-guardar btn-sm mt-2">Guardar</button>
                                    </td>
                                    <td>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalVer">Ver</button>
                                        <a href="/public/html/areas/atender.html" class="btn btn-accion">Atender</a>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalFirmar">Firmar</button>
                                    </td>
                                </tr>
                                <tr>
                                  <td data-label="Folio"><strong>F03M</strong></td>
                                    <td data-label="Solicitante">Ramiro Vásquez</td>
                                    <td data-label="Fecha">21 julio 2025</td>
                                    <td data-label="Área">Mantenimiento</td>
                                    <td data-label="Descripción">Se solicita…</td>
                                    <td>
                                        <select class="form-select form-select-sm estado-select">
                                            <option>Pendiente</option>
                                            <option selected>En proceso</option>
                                            <option>Finalizado</option>
                                        </select>
                                        <button class="btn btn-guardar btn-sm mt-2">Guardar</button>
                                    </td>
                                    <td>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalVer">Ver</button>
                                        <a href="/public/html/areas/atender.html" class="btn btn-accion">Atender</a>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalFirmar">Firmar</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal Ver -->
                <div class="modal fade" id="modalVer" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content p-3">
                            <h5 class="modal-title mb-3">Detalles de la Solicitud</h5>
                            <form>
                                <div class="row mb-2">
                                    <div class="col-md-6">
                                        <label class="form-label">Área</label>
                                        <input type="text" class="form-control" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Folio</label>
                                        <input type="text" class="form-control" disabled>
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Área solicitante</label>
                                    <input type="text" class="form-control" disabled>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Nombre y firma del solicitante</label>
                                    <input type="text" class="form-control" disabled>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Fecha de elaboración</label>
                                    <input type="date" class="form-control" disabled>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Descripción del servicio solicitado o falla</label>
                                    <textarea class="form-control" rows="3" disabled></textarea>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label">Imagen adjunta</label>
                                    <div class="border p-3 text-center">[Espacio para imagen]</div>
                                </div>
                                <div class="text-end">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cerrar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal Rechazar -->
                <div class="modal fade" id="modalRechazar" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content p-3">
                            <h5 class="modal-title">Confirmación</h5>
                            <p>¿Desea rechazar esta solicitud?</p>
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-danger me-2">Sí</button>
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Firmar -->
                <div class="modal fade" id="modalFirmar" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content p-3">
                            <h5 class="modal-title mb-3">Seleccionar Firma</h5>
                            <div class="border p-4 text-center">[Espacio para firma guardada]</div>
                            <div class="text-end mt-3">
                                <button class="btn btn-primary">Guardar Firma</button>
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
    <script src="{{ asset('js/areas/solicitudes_recibidas.js') }}"></script>

</body>

</html>