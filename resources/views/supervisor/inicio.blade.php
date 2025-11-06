<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inicio</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/supervisor/inicio.css') }}">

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
                <div class="dashboard-wrap">
                    <div class="panel-card position-relative">
                        <div class="row g-3">
                            <!-- IZQUIERDA: resumen -->
                            <div class="col-lg-4">
                                <div class="left-card h-100">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="panel-title">SOLICITUDES REALIZADAS</div>
                                        <div
                                            style="width:44px; height:44px; border-radius:10px; background:var(--celeste); display:flex; align-items:center; justify-content:center; border:1px solid var(--linea-claro);">
                                            <i class="bi bi-clipboard-check" style="color:var(--azul-oscuro);"></i>
                                        </div>
                                    </div>

                                    <div style="height:14px;"></div>

                                    <!-- tarjeta total -->
                                    <div class="total-box">
                                        <div>
                                            <div style="font-size:12px; opacity:.9;">TOTAL DE SOLICITUDES</div>
                                            <div class="numero">{{ $totalSolicitudes }}</div>
                                        </div>
                                        <div
                                            style="width:84px; height:56px; border-radius:8px; background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(0,0,0,0.03)); display:flex; align-items:center; justify-content:center;">
                                            <i class="bi bi-bar-chart-line-fill"
                                                style="font-size:28px; color:#dceff6;"></i>
                                        </div>
                                    </div>

                                    <!-- pequeñas estadísticas por área -->
                                    <div class="stats-grid">
                                        @foreach ($areas as $area)
                                            <div class="small-stat">
                                                <i class="bi {{ $area->nombre == 'Mantenimiento' ? 'bi-gear-fill' : ($area->nombre == 'Cómputo' ? 'bi-laptop-fill' : 'bi-journal-text') }}"
                                                    style="font-size:20px; color:var(--azul-oscuro);"></i>
                                                <div class="num mt-2">{{ $area->solicitudes_count }}</div>
                                                <div class="lbl">{{ $area->nombre }}</div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- actividad reciente -->
                                    <div class="donut-wrap">
                                        <div class="donut" aria-hidden="true"></div>
                                        <div>
                                            <div style="font-weight:700; font-size:25px;color:var(--azul-oscuro);">
                                                Actividad reciente
                                            </div>
                                            <div style="font-size:18px; color:var(--gris-letras); margin-top:6px;">
                                                @php
                                                    $colors = [
                                                        'var(--verde)',
                                                        '#bfe0d1',
                                                        '#b0ddea',
                                                        '#f4a261',
                                                        '#e76f51',
                                                    ];
                                                    $total = $totalSolicitudes > 0 ? $totalSolicitudes : 1;
                                                @endphp
                                                @foreach ($areas as $index => $area)
                                                    @php
                                                        $porcentaje = round(
                                                            ($area->solicitudes_count / $total) * 100,
                                                            1,
                                                        );
                                                    @endphp
                                                    <div>
                                                        <span
                                                            style="display:inline-block;width:10px;height:10px;background:{{ $colors[$index % count($colors)] }};border-radius:50%;margin-right:6px;"></span>
                                                        {{ $porcentaje }}% {{ $area->nombre }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- DERECHA: lista de solicitudes -->
                            <div class="col-lg-8">
                                <div class="right-card h-100">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="panel-title">LISTA DE SOLICITUDES</div>
                                            <div style="font-size:12px; color:var(--gris-letras); margin-top:4px;">
                                                Ordenar por <strong id="ordenarBtn"
                                                    style="cursor:pointer;">Reciente</strong>
                                            </div>
                                        </div>

                                        <div class="actions-top">
                                            <button class="btn-custom btn-imprimir" id="btnPrint" title="Imprimir">
                                                <i class="bi bi-printer-fill"></i> Imprimir
                                            </button>
                                            <button class="btn-custom btn-compartir" id="btnShare"
                                                title="Compartir">
                                                <i class="bi bi-share-fill"></i> Compartir
                                            </button>
                                        </div>
                                    </div>

                                    <!-- header "pastilla" -->
                                    <div class="list-header mt-3">
                                        <div style="width:35%; font-weight:700;">Folio</div>
                                        <div style="width:40%; font-weight:700;">Fecha</div>
                                        <div style="width:25%; font-weight:700;">Estatus</div>
                                    </div>

                                    <!-- tabla con datos reales -->
                                    <div class="list-table mt-2">
                                        <div class="list-body" id="listBody">
                                            @foreach ($solicitudesRecientes->take(6) as $solicitud)
                                                <div class="row-item">
                                                    <div class="left" style="width:75%;">

                                                        <div style="min-width:110px;">
                                                            <div class="folio">{{ $solicitud->folio }}</div>
                                                        </div>

                                                        <div style="flex:1">
                                                            <div style="font-weight:600; color:var(--gris-letras);">
                                                                {{ $solicitud->created_at->format('d/m/Y') }}
                                                            </div>
                                                            <div style="font-size:13px; color:var(--gris-letras);">
                                                                Área: {{ $solicitud->areaDestino->nombre ?? 'N/A' }}
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div style="width:23%; text-align:right;">
                                                        <div class="estatus {{ $solicitud->getEstadoClase() }}">
                                                            {{ $solicitud->getEstadoTexto() }}
                                                        </div>
                                                        <div style="margin-top:8px;">
                                                            <button class="btn btn-sm"
                                                                style="background:transparent; color:var(--letras-azul); border:none;"
                                                                onclick="verDetalle('{{ $solicitud->folio }}', {{ $solicitud->id }})">
                                                                Ver
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- mostrar mas -->
                                        @if ($solicitudesRecientes->count() > 6)
                                            <div class="mostrar-mas" id="mostrarMasBtn">
                                                Mostrar más solicitudes <i class="bi bi-chevron-down"></i>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal detalle -->
                <div class="modal fade" id="detalleModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detalle de solicitud</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body" id="detalleContent">
                                <div class="text-center py-4">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Cargando...</span>
                                    </div>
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

                    <!-- Resultado -->
                    <p class="mt-3" id="searchResultText"></p>
                </div>
            </div>
        </div>

    </div>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS -->
    <script src="{{ asset('js/supervisor/inicio.js') }}"></script>
</body>

</html>
