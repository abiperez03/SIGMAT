<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cuenta - SIGMAT</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/usuario/cuenta.css') }}">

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
                    <a href="{{ route('usuario.inicio') }}">
                        <img src="{{ asset('img/LOGO_SIGMAT.png') }}" alt="Logo SIGMAT" class="img-fluid sidebar-logo">
                    </a>
                </div>
            </div>

            <nav class="nav flex-column w-100 px-1 mt-3" id="menu">
                <a href="{{ route('usuario.inicio') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('usuario.inicio') ? 'active' : '' }}"
                    data-name="inicio">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>

                <a href="{{ route('usuario.generar_solicitudes') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('usuario.generar_solicitudes') ? 'active' : '' }}"
                    data-name="nueva">
                    <i class="bi bi-plus-square menu-icon"></i>
                    <span class="menu-text">Nueva solicitud</span>
                </a>

                <a href="{{ route('usuario.historial_solicitudes') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('usuario.historial_solicitudes') ? 'active' : '' }}"
                    data-name="mis">
                    <i class="bi bi-list-task menu-icon"></i>
                    <span class="menu-text">Mis solicitudes</span>
                </a>

                <a href="{{ route('usuario.descargar_comprobantes') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('usuario.descargar_comprobantes') ? 'active' : '' }}"
                    data-name="pdf">
                    <i class="bi bi-file-earmark-pdf-fill menu-icon"></i>
                    <span class="menu-text">Descargar comprobantes</span>
                </a>

                <a href="{{ route('notificaciones') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('notificaciones') ? 'active' : '' }}"
                    data-name="noti">
                    <i class="bi bi-bell-fill menu-icon"></i>
                    <span class="menu-text">Notificaciones</span>
                </a>

                <div class="sidebar-divider my-2 w-100"></div>

                <a href="{{ route('usuario.cuenta') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('usuario.cuenta') ? 'active' : '' }}"
                    data-name="cuenta">
                    <i class="bi bi-person-fill menu-icon"></i>
                    <span class="menu-text">Cuenta</span>
                </a>

                <a href="{{ route('usuario.configuracion') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('usuario.configuracion') ? 'active' : '' }}"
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
                    <a href="{{ route('usuario.cuenta') }}" class="profile">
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

                                    <!-- Formulario -->
                                    <!-- Formulario -->
                                    <form id="perfilForm" class="row g-3">

                                        <!-- Nombre -->
                                        <div class="col-md-6">
                                            <label class="form-label">Nombre:</label>
                                            <input type="text" class="form-control editable" id="nombre"
                                                value="{{ $usuario->nombre }}" disabled>
                                        </div>

                                        <!-- Apellido Paterno -->
                                        <div class="col-md-6">
                                            <label class="form-label">Apellido Paterno:</label>
                                            <input type="text" class="form-control editable" id="apellido_paterno"
                                                value="{{ $usuario->apellido_paterno }}" disabled>
                                        </div>

                                        <!-- Apellido Materno -->
                                        <div class="col-md-6">
                                            <label class="form-label">Apellido Materno:</label>
                                            <input type="text" class="form-control editable" id="apellido_materno"
                                                value="{{ $usuario->apellido_materno }}" disabled>
                                        </div>

                                        <!-- Usuario (ahora editable) -->
                                        <div class="col-md-6">
                                            <label class="form-label">Usuario:</label>
                                            <input type="text" class="form-control editable" id="usuario"
                                                value="{{ $usuario->usuario }}" disabled>
                                        </div>

                                        <!-- Correo -->
                                        <div class="col-md-6">
                                            <label class="form-label">Correo:</label>
                                            <input type="email" class="form-control editable" id="correo"
                                                value="{{ $usuario->correo }}" disabled>
                                        </div>

                                        <!-- Rol (NO editable) -->
                                        <div class="col-md-6">
                                            <label class="form-label">Rol:</label>
                                            <input type="text" class="form-control"
                                                value="{{ $usuario->rol->nombre }}" disabled>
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
                                                <!-- Firma ya guardada (no se puede editar) -->
                                                <div class="alert alert-info">
                                                    <i class="bi bi-info-circle"></i> Tu firma ha sido guardada y no
                                                    puede ser modificada. Esta firma aparecerá en todos tus documentos.
                                                </div>
                                                <div class="mb-2">
                                                    <img src="{{ asset('storage/' . $cuenta->firma_url) }}"
                                                        alt="Firma actual" class="img-thumbnail"
                                                        style="max-height: 200px; background-color: #f0f0f0; padding: 10px;"
                                                        id="firmaActual">
                                                </div>
                                            @else
                                                <!-- Canvas para dibujar firma (solo si no tiene firma) -->
                                                <div class="border rounded p-2 bg-white">
                                                    <canvas id="signaturePad" class="w-100" height="200"></canvas>
                                                </div>
                                                <div class="mt-2">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                                        id="clearSignature">Limpiar</button>
                                                    <button type="button" class="btn btn-success btn-sm"
                                                        id="guardarFirma">
                                                        <i class="bi bi-check-circle"></i> Guardar Firma
                                                    </button>
                                                </div>
                                                <small class="text-muted d-block mt-2">
                                                    <i class="bi bi-exclamation-triangle"></i> Una vez guardada, la
                                                    firma no podrá ser modificada.
                                                </small>
                                            @endif
                                        </div>

                                        <!-- Botón -->
                                        <div class="col-12 text-center mt-4">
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

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS -->
    <script src="{{ asset('js/usuario/cuenta.js') }}"></script>

</body>

</html>
