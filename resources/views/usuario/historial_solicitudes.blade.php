<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Historial solicitudes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/usuario/historial_solicitudes.css?v=2') }}">
    
    <link rel="icon" type="image/png" href="{{ asset('img/LETRA_LOGO.png') }}" />
</head>

<body>
    <div class="d-flex min-vh-100" id="app-wrapper">
        <!-- SIDEBAR -->
        <aside id="sidebar" class="sidebar bg-azul-claro d-flex flex-column align-items-center">
            <div class="sidebar-top w-100 text-center py-3">
                <div class="logo-area w-100 d-flex align-items-center justify-content-center">
                    <a href="{{ route('usuario.inicio') }}">
                        <img src="{{ asset('img/LOGO_SIGMAT.png') }}" alt="Logo SIGMAT" class="img-fluid sidebar-logo">
                    </a>
                </div>
            </div>
            <nav class="nav flex-column w-100 px-1 mt-3" id="menu">
                <a href="{{ route('usuario.inicio') }}" class="nav-link d-flex align-items-center gap-2 menu-item">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>
                <a href="{{ route('usuario.generar_solicitudes') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item">
                    <i class="bi bi-plus-square menu-icon"></i>
                    <span class="menu-text">Nueva solicitud</span>
                </a>
                <a href="{{ route('usuario.historial_solicitudes') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item active">
                    <i class="bi bi-list-task menu-icon"></i>
                    <span class="menu-text">Mis solicitudes</span>
                </a>
                <a href="{{ route('usuario.descargar_comprobantes') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item">
                    <i class="bi bi-file-earmark-pdf-fill menu-icon"></i>
                    <span class="menu-text">Descargar comprobantes</span>
                </a>
                <a href="{{ route('notificaciones') }}" class="nav-link d-flex align-items-center gap-2 menu-item">
                    <i class="bi bi-bell-fill menu-icon"></i>
                    <span class="menu-text">Notificaciones</span>
                </a>
                <div class="sidebar-divider my-2 w-100"></div>
                <a href="{{ route('usuario.cuenta') }}" class="nav-link d-flex align-items-center gap-2 menu-item">
                    <i class="bi bi-person-fill menu-icon"></i>
                    <span class="menu-text">Cuenta</span>
                </a>
                <a href="{{ route('usuario.configuracion') }}"
                    class="nav-link d-flex align-items-center gap-2 menu-item">
                    <i class="bi bi-gear-fill menu-icon"></i>
                    <span class="menu-text">Configuración</span>
                </a>
                <a href="#" class="d-flex align-items-center gap-2 nav-link menu-item">
                    <i class="bi bi-question-circle-fill menu-icon"></i>
                    <span class="menu-text">Ayuda</span>
                </a>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="d-flex align-items-center gap-2 nav-link menu-item">
                    <i class="bi bi-box-arrow-right menu-icon"></i>
                    <span class="menu-text">Cerrar sesión</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf
                </form>
            </nav>
        </aside>

        <div class="flex-grow-1 d-flex flex-column">
            <header class="app-header d-flex align-items-center justify-content-between px-4">
                <div class="d-flex align-items-center gap-3 header-left">
                    <button id="btn-hamburger" class="btn btn-ghost d-md-none p-2 me-1">
                        <i class="bi bi-list fs-3"></i>
                    </button>
                    <h1 class="welcome-title mb-0">Bienvenido</h1>
                </div>
                <div class="d-flex align-items-center ms-3">
                    <a href="{{ route('usuario.cuenta') }}" class="profile">
                        @if (Auth::user()->cuenta && Auth::user()->cuenta->foto_perfil_url)
                            <img src="{{ asset('storage/' . Auth::user()->cuenta->foto_perfil_url) }}" alt="Perfil">
                        @else
                            <img src="{{ asset('img/icono-perfil.png') }}" alt="Perfil">
                        @endif
                    </a>
                    <div class="d-none d-md-block ms-2">
                        <span class="fw-bold text-white d-block">{{ Auth::user()->nombre }}
                            {{ Auth::user()->apellido_paterno }}</span>
                        <small class="text-white d-block">{{ Auth::user()->rol->nombre }}</small>
                    </div>
                </div>
            </header>

            <main class="app-content p-4">
                <div class="container-fluid">
                    <h3 class="text-center fw-bold titulo-principal mb-4">HISTORIAL DE SOLICITUDES</h3>

                    <div class="row mb-3 align-items-center">
                        <div class="col-md-6">
                            <div class="input-group buscador">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" id="buscar" class="form-control" placeholder="Buscar">
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="me-2">Ordenar por</span>
                            <select id="ordenar" class="form-select d-inline-block" style="width:auto;">
                                <option value="reciente">Reciente</option>
                                <option value="antiguo">Antiguo</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p class="text-muted">Total de solicitudes: <strong>{{ $solicitudes->count() }}</strong></p>
                    </div>

                    <div class="table-responsive">
                        @if ($solicitudes->count() > 0)
                            <table class="tabla-solicitudes">
                                <thead>
                                    <tr>
                                        <th>Folio</th>
                                        <th>Área</th>
                                        <th>Tipo</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                        <th>¿Urgente?</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-body">
                                    @foreach ($solicitudes as $solicitud)
                                        <tr data-id="{{ $solicitud->id }}" data-estado="{{ $solicitud->estado }}">
                                            <td>{{ $solicitud->folio }}</td>
                                            <td>{{ $solicitud->areaDestino->nombre }}</td>
                                            <td>{{ $solicitud->tipo_solicitud }}</td>
                                            <td><span
                                                    class="badge-estado {{ $solicitud->getEstadoClase() }}">{{ $solicitud->getEstadoTexto() }}</span>
                                            </td>
                                            <td>{{ $solicitud->fecha_elaboracion ? $solicitud->fecha_elaboracion->format('d/m/Y') : 'N/A' }}
                                            </td>
                                            <td>{{ $solicitud->es_urgente ? 'Sí' : 'No' }}</td>
                                            <td class="acciones">
                                                <button class="btn-ver"
                                                    onclick="verDetalle({{ $solicitud->id }})">Ver</button>
                                                @if ($solicitud->estado === 'atendida')
                                                    <button class="btn-firmar"
                                                        onclick="firmarSolicitud({{ $solicitud->id }})">Firmar</button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="alert alert-info text-center">
                                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                <h5>No tienes solicitudes registradas</h5>
                                <a href="{{ route('usuario.generar_solicitudes') }}"
                                    class="btn btn-primary mt-2">Nueva Solicitud</a>
                            </div>
                        @endif
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Ver Detalle -->
    <div class="modal fade" id="modalVer" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detalle de Solicitud</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detalleContent"></div>
            </div>
        </div>
    </div>

    <!-- Variables globales -->
    <script>
        const CSRF_TOKEN = "{{ csrf_token() }}";
        const FIRMA_URL = "{{ Auth::user()->cuenta && Auth::user()->cuenta->firma_url ? asset('storage/' . Auth::user()->cuenta->firma_url) : '' }}";
        const TIENE_FIRMA = {{ Auth::user()->cuenta && Auth::user()->cuenta->firma_url ? 'true' : 'false' }};
        const CUENTA_URL = "{{ route('usuario.cuenta') }}";
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/usuario/historial_solicitudes.js') }}"></script>
</body>

</html>