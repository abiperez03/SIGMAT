<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Solicitudes por Área</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/supervisor/solicitudes.css') }}">

    <!--ICONO-->
    <link rel="icon" type="image/png" href="{{ asset('img/LETRA_LOGO.png') }}" />
</head>

<body>
    <div class="d-flex min-vh-100" id="app-wrapper">

        <!-- SIDEBAR -->
        <aside id="sidebar" class="sidebar bg-azul-claro d-flex flex-column align-items-center">
            <div class="sidebar-top w-100 text-center py-3">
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
                    <button id="btn-hamburger" class="btn btn-ghost d-md-none p-2 me-1" aria-label="menu">
                        <i class="bi bi-list fs-3"></i>
                    </button>
                    <h1 class="welcome-title mb-0">Bienvenido</h1>
                </div>

                <div class="d-flex align-items-center ms-3">
                    <a href="{{ route('supervisor.cuenta') }}" class="profile">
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
                <div class="container my-5">
                    
                    <!-- Título principal -->
                    <div class="text-center mb-5">
                        <h2 class="titulo-principal">
                            <i class="bi "></i> Solicitudes por área
                        </h2>
                        <p class="subtitulo text-muted">
                            Selecciona un área y el tipo de solicitudes que deseas visualizar
                        </p>
                    </div>

                    <!-- Grid de áreas con dropdowns -->
                    <div class="row g-4 justify-content-center">
                        @forelse($areas as $area)
                            <div class="col-12 col-md-6 col-lg-4">
                                <div class="card-area">
                                    <!-- Header del área -->
                                    <div class="card-area-header">
                                        <div class="area-icon">
                                            @if($area->nombre == 'Mantenimiento')
                                                <img src="{{ asset('img/icono-am.png') }}" alt="Mantenimiento">
                                            @elseif($area->nombre == 'Cómputo')
                                                <img src="{{ asset('img/icono-am.png') }}" alt="Cómputo">
                                            @else
                                                <img src="{{ asset('img/icono-am.png') }}" alt="Área">
                                            @endif
                                        </div>
                                        <h4 class="area-nombre">{{ $area->nombre }}</h4>
                                        <div class="area-total">
                                            <span class="badge bg-light text-dark">
                                                <i class="bi bi-clipboard-check"></i> {{ $area->solicitudes_count }} total
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Estadísticas -->
                                    <div class="card-area-stats">
                                        <div class="stat-item stat-recibidas">
                                            <i class="bi bi-inbox-fill"></i>
                                            <span class="stat-number">{{ $area->solicitudes_recibidas }}</span>
                                            <span class="stat-label">Recibidas</span>
                                        </div>
                                        <div class="stat-item stat-prioritarias">
                                            <i class="bi bi-exclamation-triangle-fill"></i>
                                            <span class="stat-number">{{ $area->solicitudes_prioritarias }}</span>
                                            <span class="stat-label">Prioritarias</span>
                                        </div>
                                        <div class="stat-item stat-atendidas">
                                            <i class="bi bi-check-circle-fill"></i>
                                            <span class="stat-number">{{ $area->solicitudes_atendidas }}</span>
                                            <span class="stat-label">Atendidas</span>
                                        </div>
                                    </div>

                                    <!-- Dropdown de opciones -->
                                    <div class="card-area-actions">
                                        <div class="dropdown w-100">
                                            <button class="btn btn-dropdown dropdown-toggle w-100" 
                                                    type="button" 
                                                    id="dropdownArea{{ $area->id }}" 
                                                    data-bs-toggle="dropdown" 
                                                    aria-expanded="false">
                                                <i class="bi bi-list-ul"></i> Ver Solicitudes
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-custom w-100" 
                                                aria-labelledby="dropdownArea{{ $area->id }}">
                                                <li>
                                                    <a class="dropdown-item" 
                                                       href="{{ route('supervisor.solicitudes_area_recibidas', $area->id) }}">
                                                        <i class="bi bi-inbox-fill text-primary"></i>
                                                        <span>Solicitudes Recibidas</span>
                                                        <span class="badge bg-primary">{{ $area->solicitudes_recibidas }}</span>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" 
                                                       href="{{ route('supervisor.solicitudes_area_prioritarias', $area->id) }}">
                                                        <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                                                        <span>Solicitudes Prioritarias</span>
                                                        <span class="badge bg-danger">{{ $area->solicitudes_prioritarias }}</span>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item" 
                                                       href="{{ route('supervisor.solicitudes_area_atendidas', $area->id) }}">
                                                        <i class="bi bi-check-circle-fill text-success"></i>
                                                        <span>Solicitudes Atendidas</span>
                                                        <span class="badge bg-success">{{ $area->solicitudes_atendidas }}</span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    <i class="bi bi-info-circle fs-3"></i>
                                    <p class="mb-0 mt-2">No hay áreas registradas en el sistema</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                </div>
            </main>

        </div>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS -->
    <script src="{{ asset('js/supervisor/solicitudes.js') }}"></script>

</body>

</html>