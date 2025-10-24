<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Verificación de infraestructura y equipo</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
   <link rel="stylesheet" href="{{ asset('css/areas/verificacion_infraestructura_equipo.css') }}">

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
                <!-- Aquí dejas el espacio para el contenido de cada interfaz -->
                <div class="container my-5">
                    <h3 class="text-center fw-bold  mb-4">VERIFICACIÓN DE INFRAESTRUCTURA Y EQUIPO</h3>

                    <!-- Barra de acciones -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
                        <!-- Botón agregar -->
                        <a href="/public/html/areas/generar_lista_verificacion.html" class="btn btn d-flex align-items-center shadow-sm px-4" id="btn-agregar">
                            <i class="bi bi-plus-circle me-2"></i> Agregar
                        </a>

                        <!-- Buscador estilo personalizado -->
                        <div class="search-container shadow-sm">
                            <i class="bi bi-search"></i>
                            <input type="text" id="buscar" placeholder="Buscar">
                        </div>

                        <!-- Ordenar -->
                        <div>
                            <span class="me-2">Ordenar por</span>
                            <a href="#" id="ordenar" class="text-decoration-none  fw-semibold">Reciente
                                ▼</a>
                        </div>
                    </div>

                    <!-- Tabla -->
                    <div class="table-responsive">
                        <table class="table align-middle tabla-solicitudes">
                            <thead>
                                <tr>
                                    <th>Espacio revisado</th>
                                    <th>Hallazgo</th>
                                    <th>¿Atendido?</th>
                                    <th>Fecha</th>
                                    <th>Ver PDF</th>
                                </tr>
                            </thead>
                            <tbody id="tabla-solicitudes">
                                <tr>
                                    <td data-label="Espacio revisado"><strong>Laboratorio de programación</strong></td>
                                    <td data-label="Hallazgo">
                                        <ul class="mb-0">
                                            <li>Se repararon de las computadoras</li>
                                            <li>Se reparó el proyector</li>
                                        </ul>
                                    </td>
                                    <td data-label="¿Atendido?"><span class="text-primary fw-semibold">Sí</span></td>
                                    <td data-label="Fecha">27/05/2025</td>
                                    <td data-label="Ver PDF">
                                        <a href="pdfs/reporte1.pdf" target="_blank" class="btn btn-danger shadow-sm">
                                            <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                                        </a>
                                    </td>
                                </tr>

                                 <tr>
                                    <td data-label="Espacio revisado"><strong>Laboratorio de programación</strong></td>
                                    <td data-label="Hallazgo">
                                        <ul class="mb-0">
                                            <li>Se repararon de las computadoras</li>
                                            <li>Se reparó el proyector</li>
                                        </ul>
                                    </td>
                                    <td data-label="¿Atendido?"><span class="text-primary fw-semibold">Sí</span></td>
                                    <td data-label="Fecha">27/05/2025</td>
                                    <td data-label="Ver PDF">
                                        <a href="pdfs/reporte1.pdf" target="_blank" class="btn btn-danger shadow-sm">
                                            <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                                        </a>
                                    </td>
                                </tr>

                                 <tr>
                                    <td data-label="Espacio revisado"><strong>Laboratorio de programación</strong></td>
                                    <td data-label="Hallazgo">
                                        <ul class="mb-0">
                                            <li>Se repararon de las computadoras</li>
                                            <li>Se reparó el proyector</li>
                                        </ul>
                                    </td>
                                    <td data-label="¿Atendido?"><span class="text-primary fw-semibold">Sí</span></td>
                                    <td data-label="Fecha">27/05/2025</td>
                                    <td data-label="Ver PDF">
                                        <a href="pdfs/reporte1.pdf" target="_blank" class="btn btn-danger shadow-sm">
                                            <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td data-label="Espacio revisado"><strong>Laboratorio de programación</strong></td>
                                    <td data-label="Hallazgo">
                                        <ul class="mb-0">
                                            <li>Se repararon de las computadoras</li>
                                            <li>Se reparó el proyector</li>
                                        </ul>
                                    </td>
                                    <td data-label="¿Atendido?"><span class="text-primary fw-semibold">Sí</span></td>
                                    <td data-label="Fecha">27/05/2025</td>
                                    <td data-label="Ver PDF">
                                        <a href="pdfs/reporte1.pdf" target="_blank" class="btn btn-danger shadow-sm">
                                            <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                                        </a>
                                    </td>
                                </tr>

                                 <tr>
                                    <td data-label="Espacio revisado"><strong>Laboratorio de programación</strong></td>
                                    <td data-label="Hallazgo">
                                        <ul class="mb-0">
                                            <li>Se repararon de las computadoras</li>
                                            <li>Se reparó el proyector</li>
                                        </ul>
                                    </td>
                                    <td data-label="¿Atendido?"><span class="text-primary fw-semibold">Sí</span></td>
                                    <td data-label="Fecha">27/05/2025</td>
                                    <td data-label="Ver PDF">
                                        <a href="pdfs/reporte1.pdf" target="_blank" class="btn btn-danger shadow-sm">
                                            <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                                        </a>
                                    </td>
                                </tr>
                                
                            </tbody>
                        </table>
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
    <script src="{{ asset('js/areas/verificacion_infraestructura_equipo.js') }}"></script>

</body>

</html>