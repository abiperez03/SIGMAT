<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Solicitudes atendidas</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/areas/solicitudes_atendidas.css') }}">

    <!-- ICONO -->
    <link rel="icon" type="image/png" href="{{ asset('img/LETRA_LOGO.png') }}" />
</head>

<body>

    <div class="d-flex min-vh-100" id="app-wrapper">

        <!-- SIDEBAR -->
        <aside id="sidebar" class="sidebar bg-azul-claro d-flex flex-column align-items-center">
            <div class="sidebar-top w-100 text-center py-3">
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
                <div class="container my-4">
                    <h3 class="text-center fw-bold text-azul mb-4">
                        <i class="bi me-2"></i>SOLICITUDES ATENDIDAS
                    </h3>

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
                                    <th>Área</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody id="tablaSolicitudes">
                                @forelse($solicitudesAtendidas as $solicitud)
                                <tr>
                                    <td data-label="Folio"><strong>{{ $solicitud->folio }}</strong></td>
                                    <td data-label="Solicitante">
                                        {{ $solicitud->usuario->nombre }} {{ $solicitud->usuario->apellido_paterno }}
                                    </td>
                                    <td data-label="Fecha de solicitud">
                                        {{ $solicitud->created_at->format('d/m/Y') }}
                                    </td>
                                    <td data-label="Fecha de atención">
                                        {{ $solicitud->updated_at->format('d/m/Y') }}
                                    </td>
                                    <td data-label="Área">{{ $solicitud->areaDestino->nombre }}</td>
                                    <td data-label="Acciones" class="acciones">
                                        <button class="btn btn-accion btn-ver" 
                                                data-id="{{ $solicitud->id }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalVer">
                                            <i class="bi bi-eye"></i> Ver
                                        </button>
                                        <a href="{{ route('areas.solicitudes.descargar', $solicitud->id) }}" 
                                           class="btn btn-accion btn-descargar"
                                           target="_blank">
                                            <i class="bi bi-download"></i> Descargar
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="bi bi-inbox fs-1 text-muted"></i>
                                        <p class="text-muted">No hay solicitudes atendidas</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal Ver -->
                <div class="modal fade" id="modalVer" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content p-3">
                            <div class="modal-header bg-azul text-white">
                                <h5 class="modal-title">
                                    <i class="bi bi-file-text me-2"></i>Detalles de la Solicitud
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Área</label>
                                            <input type="text" name="area" class="form-control" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Folio</label>
                                            <input type="text" name="folio" class="form-control" disabled>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Solicitante</label>
                                        <input type="text" name="solicitante" class="form-control" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tipo de solicitud</label>
                                        <input type="text" name="tipo_solicitud" class="form-control" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Fecha de elaboración</label>
                                        <input type="text" name="fecha" class="form-control" disabled>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Descripción del servicio solicitado</label>
                                        <textarea name="descripcion" class="form-control" rows="4" disabled></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Imagen adjunta</label>
                                        <div class="border p-3 text-center imagen-container">
                                            Sin imagen
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Variables globales -->
    <script>
        const CSRF_TOKEN = "{{ csrf_token() }}";
    </script>

    <!-- Tu JS -->
    <script src="{{ asset('js/areas/solicitudes_atendidas.js') }}"></script>

</body>

</html>