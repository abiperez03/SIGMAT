<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Solicitud mantenimieno correctivo</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/usuario/solicitud_mc.css') }}">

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

            <!--TERMINA CODIGO PARA MENU----------------------------------------------------------------------------->

            <!-- CONTENT -->
            <main class="app-content p-4 overflow-auto" style="background-color: #f8f9fa;">

                <!-- ENCABEZADO DE PLANTILLA (FUERA DEL FORMULARIO) -->
                @if ($encabezado)
                    <div class="mb-3">
                        {!! $encabezado !!}
                    </div>
                @endif

                <!-- FORMULARIO CON TÍTULO DENTRO -->
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <!-- TÍTULO DENTRO DEL FORMULARIO -->
                        <h3 class="text-center fw-bold mb-4" style="color: #3871c1;">
                            SOLICITUD DE MANTENIMIENTO CORRECTIVO
                        </h3>

                        <form id="formSolicitud" enctype="multipart/form-data">
                            @csrf

                            <!-- Tipo de solicitud / Área destino -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tipo de solicitud / Área destino</label>
                                <select class="form-select" id="selectTipo" name="area_destino_id" required>
                                    <option value="">Selecciona un área</option>
                                    @foreach ($areas as $area)
                                        <option value="{{ $area->id }}" data-nombre="{{ $area->nombre }}">
                                            {{ $area->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Folio -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Folio</label><br />
                                <span class="badge bg-secondary" id="folioBadge"
                                    style="font-size: 1rem; padding: 8px 12px;">
                                    <i class="bi bi-hourglass-split"></i> Pendiente de asignación
                                </span>
                            </div>

                            <!-- Área Solicitante -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Área/Departamento Solicitante</label>
                                <input type="text" class="form-control" id="areaSolicitante"
                                    name="area_solicitante" placeholder="Ej: Coordinación de Sistemas" required />
                            </div>

                            <!-- Nombre del Solicitante -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nombre del Solicitante</label>
                                <input type="text" class="form-control" id="nombreSolicitante"
                                    value="{{ $usuario->nombre }} {{ $usuario->apellido_paterno }} {{ $usuario->apellido_materno }}"
                                    readonly />
                            </div>


                            <!-- Firma -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Firma del Solicitante (Opcional)</label>

                                <div class="alert alert-info d-flex align-items-start" role="alert">
                                    <i class="bi bi-info-circle-fill me-2 mt-1"></i>
                                    <div>
                                        <strong>Tipos de firma aceptados:</strong>
                                        <ul class="mb-0 mt-2">
                                            <li><strong>Firma Digital:</strong> Sube tu firma escaneada en tu perfil
                                            </li>
                                            <li><strong>Firma Autógrafa:</strong> Firma física en el documento impreso
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                @if ($usuario->cuenta && $usuario->cuenta->firma_url)
                                    <!-- SI TIENE FIRMA DIGITAL GUARDADA -->
                                    <div class="d-flex gap-2 align-items-center mb-2">
                                        <button type="button" class="btn btn-outline-primary" id="btn-ver-firma">
                                            <i class="bi bi-eye"></i> Ver mi firma digital
                                        </button>
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Firma digital registrada
                                        </span>
                                    </div>
                                    <img id="firmaPreview"
                                        src="{{ asset('storage/' . $usuario->cuenta->firma_url) }}"
                                        class="mt-2 border rounded" style="max-height: 120px; display: block;"
                                        alt="Firma" />
                                    <input type="hidden" name="firma" id="firmaInput"
                                        value="{{ $usuario->cuenta->firma_url }}" />
                                    <small class="text-muted d-block mt-2">
                                        <i class="bi bi-lightbulb"></i> Tu firma digital se incluirá automáticamente en
                                        la solicitud
                                    </small>
                                @else
                                    <!-- NO TIENE FIRMA DIGITAL -->
                                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                        <div>
                                            No tienes firma digital registrada. Puedes:
                                            <ul class="mb-0 mt-2">
                                                <li><a href="{{ route('usuario.cuenta') }}"
                                                        class="alert-link">Registrar tu firma digital en tu perfil</a>
                                                </li>
                                                <li>O firmar de forma autógrafa cuando imprimas el documento</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <input type="hidden" name="firma" id="firmaInput" value="" />
                                @endif
                            </div>

                            <!-- Fecha -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Fecha de Elaboración</label>
                                <input type="date" class="form-control" id="fechaElab" name="fecha_elaboracion"
                                    value="{{ date('Y-m-d') }}" required />
                            </div>

                            <!-- Descripción -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Descripción del servicio solicitado o falla a
                                    reparar</label>
                                <textarea class="form-control" rows="3" id="descSolicitud" name="descripcion"
                                    placeholder="Describe detalladamente el problema o servicio que necesitas" required></textarea>
                            </div>

                            <input type="hidden" name="tipo_solicitud" id="tipoSolicitudHidden" />

                            <!-- Imagen -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Añadir imagen (opcional)</label>
                                <input type="file" class="form-control" id="inputImagen" name="imagen"
                                    accept="image/*" />
                                <small class="text-muted">Formatos permitidos: JPG, PNG. Máximo 2MB.</small>
                            </div>

                            <!-- Urgente -->
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="urgente" name="es_urgente"
                                    value="1" />
                                <label class="form-check-label text-danger" for="urgente">
                                    <strong>URGENTE:</strong> Seleccione esta opción si
                                    necesitas que tu solicitud se atienda con prioridad por motivo de un evento escolar
                                    o institucional importante.
                                </label>
                            </div>

                            <!-- Botón Enviar -->
                            <div class="d-flex justify-content-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg" id="btn-enviar">
                                    <i class="bi bi-send"></i> Enviar solicitud
                                </button>
                            </div>
                            <div class="text-center mt-2">
                                <small class="text-muted">
                                    @if ($usuario->cuenta && $usuario->cuenta->firma_url)
                                        <i class="bi bi-check-circle text-success"></i> Se incluirá tu firma digital
                                    @else
                                        <i class="bi bi-info-circle"></i> Recuerda firmar de forma autógrafa al
                                        imprimir
                                    @endif
                                </small>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- PIE DE PÁGINA (FUERA DEL FORMULARIO) -->
                @if ($pieDepagina)
                    <div class="mt-3">
                        {!! $pieDepagina !!}
                    </div>
                @endif
            </main>
        </div>
    </div>






    <!--EMPIEZA CODIGO PARA MENU----------------------------------------------------------------------------->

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

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const tieneFirma = {{ $usuario->cuenta && $usuario->cuenta->firma_url ? 'true' : 'false' }};
        const csrfToken = '{{ csrf_token() }}';
    </script>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Tu JS -->
    <script src="{{ asset('js/usuario/solicitud_mc.js') }}"></script>

</body>

</html>
