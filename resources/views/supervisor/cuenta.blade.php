<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cuenta</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/supervisor/cuenta.css') }}">

     <!-- ICONO -->
    <link rel="icon" type="image/png" href="{{ asset('img/LETRA_LOGO.png') }}" />

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <div class="text-center mb-4">
                                        <div class="position-relative d-inline-block">
                                            @if ($cuenta && $cuenta->foto_perfil_url)
                                                <img src="{{ asset('storage/' . $cuenta->foto_perfil_url) }}"
                                                    class="rounded-circle profile-img" id="profileImg"
                                                    style="width: 150px; height: 150px; object-fit: cover;">
                                            @else
                                                <img src="{{ asset('img/icono-perfil.png') }}"
                                                    class="rounded-circle profile-img" id="profileImg"
                                                    style="width: 150px; height: 150px; object-fit: cover;">
                                            @endif
                                            <button type="button"
                                                class="btn btn-sm btn-dark position-absolute bottom-0 end-0 rounded-circle"
                                                id="uploadBtn">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <input type="file" id="fileInput" accept="image/*" class="d-none">
                                        </div>
                                        <p class="mt-2 fw-semibold">Foto de perfil</p>
                                    </div>

                                    <h5 class="text-primary fw-bold mb-3">DATOS PERSONALES</h5>

                                    <form id="perfilForm" class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Nombre:</label>
                                            <input type="text" class="form-control editable" id="nombre"
                                                value="{{ $usuario->nombre }}" disabled>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Apellido Paterno:</label>
                                            <input type="text" class="form-control editable" id="apellido_paterno"
                                                value="{{ $usuario->apellido_paterno }}" disabled>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Apellido Materno:</label>
                                            <input type="text" class="form-control editable" id="apellido_materno"
                                                value="{{ $usuario->apellido_materno }}" disabled>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Usuario:</label>
                                            <input type="text" class="form-control editable" id="usuario"
                                                value="{{ $usuario->usuario }}" disabled>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Correo:</label>
                                            <input type="email" class="form-control editable" id="correo"
                                                value="{{ $usuario->correo }}" disabled>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Rol:</label>
                                            <input type="text" class="form-control"
                                                value="{{ $usuario->rol->nombre ?? 'Supervisor General' }}" disabled>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Formato de fecha y hora:</label>
                                            <select class="form-select editable" id="formatoFecha" disabled>
                                                <option value="dd/mm/yyyy">dd/mm/yyyy</option>
                                                <option value="mm/dd/yyyy">mm/dd/yyyy</option>
                                                <option value="yyyy-mm-dd">yyyy-mm-dd</option>
                                            </select>
                                        </div>

                                        <!-- Botón Cambiar Contraseña -->
                                        <div class="col-12">
                                            <button type="button" class="btn btn-warning" id="btnCambiarPassword">
                                                <i class="bi bi-key-fill"></i> Cambiar Contraseña
                                            </button>
                                        </div>

                                        <!-- Firma digital -->
                                        <div class="col-12">
                                            <label class="form-label">Firma digital:</label>

                                            @if ($cuenta && $cuenta->firma_url)
                                                <div id="firmaExistente"
                                                    class="border rounded p-3 bg-light text-center mb-2">
                                                    <img src="{{ asset('storage/' . $cuenta->firma_url) }}"
                                                        alt="Firma" style="max-width: 100%; max-height: 150px;">
                                                    <div class="mt-2">
                                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                                            id="eliminarFirma">
                                                            <i class="bi bi-trash"></i> Eliminar firma
                                                        </button>
                                                    </div>
                                                </div>
                                            @else
                                                <div id="firmaExistente" class="d-none"></div>
                                            @endif

                                            <div id="canvasContainer"
                                                class="{{ $cuenta && $cuenta->firma_url ? 'd-none' : '' }}">
                                                <div class="border rounded p-2 bg-white">
                                                    <canvas id="signaturePad" class="w-100" height="200"></canvas>
                                                </div>
                                                <div class="mt-2">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                                        id="clearSignature">Limpiar</button>
                                                    <button type="button" class="btn btn-success btn-sm"
                                                        id="guardarFirma">Guardar firma</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 text-center">
                                            <button type="button" class="btn btn-primary px-5"
                                                id="actionBtn">Editar</button>
                                        </div>
                                    </form>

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
    <script src="{{ asset('js/supervisor/cuenta.js') }}"></script>

</body>

</html>
