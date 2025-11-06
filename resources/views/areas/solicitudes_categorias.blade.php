<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Solicitudes atendidas</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="/public/css/areas/solicitudes_categorias.css">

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
                <div class="container my-4">
                    <h3 class="text-center fw-bold text-azul mb-4">SOLICITUDES POR CATEGORÍAS</h3>

                    <!--GRAFICA-->
                    <div class="donut-wrap">
                        <div class="donut" aria-hidden="true"></div>
                        <div>
                            <div style="font-size:18px; color:var(--gris-letras); margin-top:6px;">
                                <div><span
                                        style="display:inline-block;width:10px;height:10px;background:var(--verde);border-radius:50%;margin-right:6px;"></span>25%
                                    Electricidad</div>
                                <div><span
                                        style="display:inline-block;width:10px;height:10px;background:var(--btn-celeste-claro);border-radius:50%;margin-right:6px;"></span>75%
                                    Mantenimiento</div>
                            </div>
                        </div>
                    </div>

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
                                    <th>Fecha de solicitud</th>
                                    <th>Fecha de atención</th>
                                    <th>Categorías</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody id="tablaSolicitudes">
                                <!-- Ejemplo fila -->
                                <tr>
                                    <td data-label="Folio"><strong>F03M</strong></td>
                                    <td data-label="Solicitante">Ramiro Vásquez</td>
                                    <td data-label="Fecha de solicitud">2 junio 2024</td>
                                    <td data-label="Fecha de atención">10 junio 2024</td>
                                    <td data-label="Área">Mantenimiento</td>
                                    <td>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalVer">Ver</button>
                                        <a href="https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf"
                                            class="btn btn-accion">Descargar</a>

                                    </td>
                                </tr>

                                <tr>
                                    <td data-label="Folio"><strong>F03M</strong></td>
                                    <td data-label="Solicitante">Ramiro Vásquez</td>
                                    <td data-label="Fecha de solicitud">2 julio 2025</td>
                                    <td data-label="Fecha de atención">22 julio 2025</td>
                                    <td data-label="Área">Mantenimiento</td>
                                    <td>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalVer">Ver</button>
                                        <a href="https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf"
                                            class="btn btn-accion">Descargar</a>

                                    </td>
                                </tr>

                                <tr>
                                    <td data-label="Folio"><strong>F010M</strong></td>
                                    <td data-label="Solicitante">Ramiro Vásquez</td>
                                    <td data-label="Fecha de solicitud">9 mayo 2024</td>
                                    <td data-label="Fecha de atención">28 mayo 2024</td>
                                    <td data-label="Área">Electricidad</td>
                                    <td>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalVer">Ver</button>
                                        <a href="https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf"
                                            class="btn btn-accion">Descargar</a>

                                    </td>
                                </tr>

                                <tr>
                                    <td data-label="Folio"><strong>F013M</strong></td>
                                    <td data-label="Solicitante">Ramiro Vásquez</td>
                                    <td data-label="Fecha de solicitud">2 junio 2024</td>
                                    <td data-label="Fecha de atención">2 junio 2024</td>
                                    <td data-label="Área">Mantenimiento</td>
                                    <td>
                                        <button class="btn btn-accion" data-bs-toggle="modal"
                                            data-bs-target="#modalVer">Ver</button>
                                        <a href="https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf"
                                            class="btn btn-accion">Descargar</a>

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
    <script src="/public/js/areas/solicitudes_categorias.js"></script>
</body>

</html>