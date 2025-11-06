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

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/areas/cuenta.css') }}">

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

                <a href="{{ route('areas.cuenta') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('areas.cuenta') ? 'active' : '' }}"
                    data-name="cuenta">
                    <i class="bi bi-person-fill menu-icon"></i>
                    <span class="menu-text">Cuenta</span>
                </a>

                <a href="{{ route('areas.configuracion') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item {{ request()->routeIs('areas.configuracion') ? 'active' : '' }}"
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
                    <button id="btn-hamburger" class="btn btn-ghost d-md-none p-2 me-1" aria-label="menu">
                        <i class="bi bi-list fs-3"></i>
                    </button>
                    <h1 class="welcome-title mb-0">Bienvenido</h1>
                </div>

                <div class="d-flex align-items-center ms-3">
                    <a href="{{ route('areas.cuenta') }}" class="profile">
                        @if (Auth::user()->cuenta && Auth::user()->cuenta->foto_perfil_url)
                            <img src="{{ asset('storage/' . Auth::user()->cuenta->foto_perfil_url) }}" alt="Perfil">
                        @else
                            <img src="{{ asset('img/icono-perfil.png') }}" alt="Perfil">
                        @endif
                    </a>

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
                                            @if (Auth::user()->cuenta && Auth::user()->cuenta->foto_perfil_url)
                                                <img src="{{ asset('storage/' . Auth::user()->cuenta->foto_perfil_url) }}"
                                                    class="rounded-circle profile-img" id="profileImg"
                                                    alt="Perfil">
                                            @else
                                                <img src="{{ asset('img/icono-perfil.png') }}"
                                                    class="rounded-circle profile-img" id="profileImg"
                                                    alt="Perfil">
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
                                        <!-- Nombre -->
                                        <div class="col-md-6">
                                            <label class="form-label">Nombre:</label>
                                            <input type="text" class="form-control editable" id="nombre"
                                                value="{{ Auth::user()->nombre }}" disabled>
                                        </div>

                                        <!-- Apellido Paterno -->
                                        <div class="col-md-6">
                                            <label class="form-label">Apellido Paterno:</label>
                                            <input type="text" class="form-control editable" id="apellido_paterno"
                                                value="{{ Auth::user()->apellido_paterno }}" disabled>
                                        </div>

                                        <!-- Apellido Materno -->
                                        <div class="col-md-6">
                                            <label class="form-label">Apellido Materno:</label>
                                            <input type="text" class="form-control editable" id="apellido_materno"
                                                value="{{ Auth::user()->apellido_materno }}" disabled>
                                        </div>

                                        <!-- Usuario -->
                                        <div class="col-md-6">
                                            <label class="form-label">Usuario:</label>
                                            <input type="text" class="form-control editable" id="usuario"
                                                value="{{ Auth::user()->usuario }}" disabled>
                                        </div>

                                        <!-- Botón Cambiar Contraseña -->
                                        <div class="col-12">
                                            <button type="button" class="btn btn-warning" id="btnCambiarPassword">
                                                <i class="bi bi-key-fill"></i> Cambiar Contraseña
                                            </button>
                                        </div>

                                        <!-- Correo -->
                                        <div class="col-md-6">
                                            <label class="form-label">Correo:</label>
                                            <input type="email" class="form-control editable" id="correo"
                                                value="{{ Auth::user()->correo }}" disabled>
                                        </div>

                                        <!-- Área -->
                                        <div class="col-md-6">
                                            <label for="area" class="form-label">Área:</label>
                                            <select class="form-select editable" id="area" name="area_id"
                                                disabled>
                                                <option value="">Selecciona tu área</option>
                                                @foreach ($areas as $area)
                                                    <option value="{{ $area->id }}"
                                                        {{ Auth::user()->cuenta && Auth::user()->cuenta->area_id == $area->id ? 'selected' : '' }}>
                                                        {{ $area->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Formato de fecha -->
                                        <div class="col-md-6">
                                            <label class="form-label">Formato de fecha y hora:</label>
                                            <select class="form-select editable" id="formatoFecha" disabled>
                                                <option value="dd/mm/yyyy">dd/mm/yyyy</option>
                                                <option value="mm/dd/yyyy">mm/dd/yyyy</option>
                                                <option value="yyyy-mm-dd">yyyy-mm-dd</option>
                                            </select>
                                        </div>

                                        <!-- Firma digital -->
                                        <div class="col-12">
                                            <label class="form-label">Firma digital:</label>

                                            @if (Auth::user()->cuenta && Auth::user()->cuenta->firma_url)
                                                <!-- Mostrar firma existente -->
                                                <div class="border rounded p-3 bg-light text-center">
                                                    <img src="{{ asset('storage/' . Auth::user()->cuenta->firma_url) }}"
                                                        alt="Firma" class="img-fluid" style="max-height: 200px;">
                                                    <p class="text-muted mt-2 mb-0">
                                                        <i class="bi bi-lock-fill"></i> Firma guardada permanentemente
                                                    </p>
                                                </div>
                                                <div class="mt-2">
                                                    <button type="button" class="btn btn-danger btn-sm"
                                                        id="eliminarFirma">
                                                        <i class="bi bi-trash"></i> Eliminar Firma
                                                    </button>
                                                </div>
                                            @else
                                                <!-- Canvas para dibujar firma -->
                                                <div class="border rounded p-2 bg-white">
                                                    <canvas id="signaturePad" class="w-100" height="200"></canvas>
                                                </div>
                                                <div class="mt-2 d-flex gap-2">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                                        id="clearSignature">
                                                        <i class="bi bi-eraser"></i> Limpiar
                                                    </button>
                                                    <button type="button" class="btn btn-success btn-sm"
                                                        id="guardarFirma">
                                                        <i class="bi bi-save"></i> Guardar Firma
                                                    </button>
                                                </div>
                                                <small class="text-muted d-block mt-2">
                                                    <i class="bi bi-info-circle"></i> Una vez guardada, la firma no
                                                    podrá ser modificada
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

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tu JS -->
    <script src="{{ asset('js/areas/cuenta.js') }}"></script>

</body>

</html>
