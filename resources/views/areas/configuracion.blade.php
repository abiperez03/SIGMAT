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
    <link rel="stylesheet" href="{{ asset('css/areas/configuracion.css') }}">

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
                <div class="container py-4">
                    <div class="row g-4 align-items-start">
                        <!-- Panel principal -->
                        <div class="col-12">
                            <div class="card rounded-4 shadow-sm border-0 p-3">
                                <div class="row">
                                    <!-- Left column: Configuración de evidencias y notificaciones -->
                                    <div class="col-lg-8 col-md-7 col-12">
                                        <h4 class="fw-bold text-primary mb-3">CONFIGURACIÓN DE EVIDENCIAS</h4>

                                        <!-- Formatos -->
                                        <div class="mb-3">
                                            <label class="form-label text-muted small">Formatos requeridos para subir
                                                evidencias</label>
                                            <select id="selectFormato" class="form-select shadow-sm">
                                                <option value="png">Imagen PNG</option>
                                                <option value="jpg">Imagen JPG / JPEG</option>
                                                <option value="pdf">PDF</option>
                                                <option value="zip">ZIP</option>
                                            </select>
                                        </div>

                                        <!-- Número máximo -->
                                        <div class="mb-4">
                                            <label class="form-label text-muted small">Número máximo de archivos
                                                adjuntos</label>
                                            <input id="maxAdjuntos" type="number" min="1" max="20" step="1"
                                                class="form-control shadow-sm text-center" value="3" />
                                        </div>

                                        <!-- Tipos de notificaciones -->
                                        <h5 class="fw-bold text-primary mt-2">TIPOS DE NOTIFICACIONES</h5>
                                        <div class="mt-2">
                                            <div class="form-check custom-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="tipo1" checked>
                                                <label class="form-check-label" for="tipo1">Solicitudes
                                                    recibidas</label>
                                            </div>
                                            <div class="form-check custom-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="tipo2" checked>
                                                <label class="form-check-label" for="tipo2">Solicitudes urgentes</label>
                                            </div>
                                            <div class="form-check custom-check mb-2">
                                                <input class="form-check-input" type="checkbox" id="tipo3" checked>
                                                <label class="form-check-label" for="tipo3">Mensajes o
                                                    comentarios</label>
                                            </div>
                                        </div>

                                        <!-- Canal -->
                                        <h6 class="fw-bold text-primary mt-4">CANAL DE NOTIFICACIÓN</h6>
                                        <select id="canalArea" class="form-select shadow-sm mb-2">
                                            <option value="correo" selected>Correo electrónico</option>
                                            <option value="sms">SMS</option>
                                            <option value="app">Notificación en la aplicación</option>
                                        </select>
                                    </div>

                                    <!-- Right column: Preferencias y campana -->
                                    <div class="col-lg-4 col-md-5 col-12">
                                        <div class="d-flex flex-column h-100 justify-content-between">
                                            <div>
                                                <h5 class="fw-bold text-primary">Preferencias</h5>

                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <div>
                                                        <div class="small text-muted">Activar notificaciones por correo
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="activarCorreoArea" checked>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Sección de creación de categorías -->
                                                <div
                                                    class="config-categorias lign-items-center justify-content-between mb-3">
                                                    <h3>Crear categorías</h3>
                                                    <p class="texto-categorias">
                                                        Añade o gestiona categorías para clasificar las solicitudes de
                                                        mantenimiento.
                                                    </p>

                                                    <form id="formCategoria" class="form-categoria">
                                                        <div class="campo">
                                                            <label for="nombreCategoria">Nombre de la categoría:</label>
                                                            <input type="text" id="nombreCategoria"
                                                                placeholder="Ej. Electricidad, Plomería, etc." required>
                                                        </div>

                                                        <div class="campo">
                                                            <label for="descripcionCategoria">Descripción
                                                                (opcional):</label>
                                                            <textarea id="descripcionCategoria"
                                                                placeholder="Breve descripción de la categoría..."></textarea>
                                                        </div>

                                                        <button type="submit" class="btn-guardar-categoria">Añadir
                                                            categoría</button>
                                                    </form>

                                                    <div class="lista-categorias">
                                                        <h4>Categorías actuales</h4>
                                                        <ul id="listaCategorias"></ul>
                                                    </div>
                                                </div>

                                                <!-- 🔴 Modal de confirmación -->
                                                <div id="modalEliminar" class="modal-eliminar">
                                                    <div class="modal-contenido">
                                                        <h5>¿Deseas eliminar esta categoría?</h5>
                                                        <p>Esta acción no se puede deshacer.</p>
                                                        <div class="modal-botones">
                                                            <button id="cancelarEliminar"
                                                                class="btn-cancelar">Cancelar</button>
                                                            <button id="confirmarEliminar"
                                                                class="btn-confirmar">Eliminar</button>
                                                        </div>
                                                    </div>
                                                </div>



                                                <!-- Botón guardar -->
                                                <div class="d-grid">
                                                    <button id="guardarArea"
                                                        class="btn btn-primary btn-lg rounded-4 shadow-sm">Guardar</button>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div> <!-- row -->
                            </div> <!-- card -->
                        </div> <!-- col-12 -->
                    </div> <!-- row -->
                </div> <!-- container -->

                <!-- Modal recordatorio campana (igual diseño que usas globalmente) -->
                <div class="modal fade" id="modalRecordatorioArea" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg rounded-4">
                            <div class="modal-body text-center p-4"
                                style="background-color:#e5edf9; border-radius: 1rem;">
                                <div class="d-flex justify-content-center mb-3">
                                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center"
                                        style="width:60px; height:60px;">
                                        <i class="bi bi-bell" style="font-size:1.5rem;"></i>
                                    </div>
                                </div>

                                <p id="recordatorioTextoArea" class="mb-3 fs-5 fw-medium text-dark">
                                    Tienes 0 notificaciones sin leer.<br> ¿Marcar todas como leídas?
                                </p>

                                <hr>

                                <h6 class="fw-bold text-dark">RECORDATORIO</h6>

                                <div class="d-flex justify-content-center gap-3 mt-3">
                                    <button class="btn btn-success px-4" id="btnMarcarTodasArea">Sí, marcar</button>
                                    <button class="btn btn-outline-secondary px-4"
                                        data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- Modal confirmación guardar -->
                <div class="modal fade" id="confirmModalArea" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content rounded-4 shadow-lg">
                            <div class="modal-header border-0">
                                <h5 class="modal-title text-success fw-bold">✅ Configuración Guardada</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body" id="confirmBodyArea">
                                Tus preferencias se han actualizado correctamente.
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-success px-4"
                                    data-bs-dismiss="modal">Aceptar</button>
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
    <script src="{{ asset('js/areas/configuración.js') }}"></script>

</body>

</html>