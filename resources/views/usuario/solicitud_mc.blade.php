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

    <!--ICONO-->
    <link rel="icon" type="image/png" href="/public/img/LETRA_LOGO.png" />
</head>

<body>


    <div class="d-flex min-vh-100" id="app-wrapper">

        <!-- SIDEBAR -->
        <aside id="sidebar" class="sidebar bg-azul-claro d-flex flex-column align-items-center">
            <div class="sidebar-top w-100 text-center py-3">
                <!-- image/logo area: ocupa el ancho del menu -->
                <div class="logo-area w-100 d-flex align-items-center justify-content-center">
                    <a href="/public/html/usuario/inicio.html">
                        <img src="/public/img/LOGO_SIGMAT.png" alt="Logo SIGMAT" class="img-fluid sidebar-logo">
                    </a>

                </div>
            </div>

            <nav class="nav flex-column w-100 px-1 mt-3" id="menu">
                <a href="/public/html/usuario/inicio.html" class="nav-link d-flex align-items-center gap-2 menu-item"
                    data-name="inicio">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>

                <a href="/public/html/usuario/generar_solicitudes.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item active" data-name="nueva">
                    <i class="bi bi-plus-square menu-icon"></i>
                    <span class="menu-text">Nueva solicitud</span>
                </a>

                <a href="/public/html/usuario/historial_solicitudes.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="mis">
                    <i class="bi bi-list-task menu-icon"></i>
                    <span class="menu-text">Mis solicitudes</span>
                </a>

                <a href="/public/html/usuario/descargar_comprobantes.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="pdf">
                    <i class="bi bi-file-earmark-pdf-fill menu-icon"></i>
                    <span class="menu-text">Descargar <br>comprobantes</span>
                </a>

                <a href="/public/html/notificaciones.html" class="nav-link d-flex align-items-center gap-2 menu-item"
                    data-name="noti">
                    <i class="bi bi-bell-fill menu-icon"></i>
                    <span class="menu-text">Notificaciones</span>
                </a>

                <div class="sidebar-divider my-2 w-100"></div>

                <a href="/public/html/usuario/cuenta.html" class="nav-link d-flex align-items-center gap-2 menu-item"
                    data-name="cuenta">
                    <i class="bi bi-person-fill menu-icon"></i>
                    <span class="menu-text">Cuenta</span>
                </a>

                <a href="/public/html/usuario/configuracion.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="config">
                    <i class="bi bi-gear-fill menu-icon"></i>
                    <span class="menu-text">Configuración</span>
                </a>

                <a href="#" class="d-flex align-items-center gap-2 nav-link menu-item" data-name="ayuda">
                    <i class="bi bi-question-circle-fill menu-icon"></i>
                    <span class="menu-text">Ayuda</span>
                </a>

                <a href="/public/index.html" class="d-flex align-items-center gap-2 nav-link menu-item"
                    data-name="cerrar">
                    <i class="bi bi-box-arrow-right menu-icon"></i>
                    <span class="menu-text">Cerrar sesión</span>
                </a>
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
                    <a href="/public/html/usuario/cuenta.html">
                        <img src="/public/img/icono-perfil.png" alt="Perfil" class="rounded-circle me-2" width="40"
                            height="40">
                    </a>


                    <!-- Nombre y rol (solo visible en tablet y desktop) -->
                    <div class="d-none d-md-block">
                        <span class="fw-bold text-white">Yire Díaz</span><br>
                        <small class="text-white">Solicitante</small>
                    </div>
                </div>


            </header>
            <!--TERMINA CODIGO PARA MENU----------------------------------------------------------------------------->

            <!-- CONTENT -->
            <main class="app-content p-4 overflow-auto">
                <!--  ENCABEZADO DE PLANTILLA -->
                <div class="template-placeholder mb-3" id="template-header">
                    <p class="text-center text-muted">
                        [ Encabezado de plantilla — se cargará automáticamente ]
                    </p>
                </div>

                <div>
                    <h3 class="text-center fw-bold text-azul mb-4">HISTORIAL DE SOLICITUDES</h3>
                </div>
                <!--  FORMULARIO -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <form id="formSolicitud">

                            <div class="mb-3">
                                <label class="form-label">Tipo de solicitud</label>
                                <select class="form-select" id="selectTipo">
                                    <option selected>Mantenimiento</option>
                                    <option>Centro de cómputo</option>
                                    <option>Recursos y Materiales</option>
                                </select>
                            </div>

                            <!-- Folio -->
                            <div class="mb-3">
                                <label class="form-label">Folio</label><br />
                                <span class="badge" id="folioBadge">---</span>
                            </div>



                            <div class="mb-3">
                                <label class="form-label">Área Solicitante</label>
                                <input type="text" class="form-control" id="areaSolicitante" />
                            </div>

                            <!-- Dentro del formulario -->
                            <div class="mb-3">
                                <label class="form-label">Nombre y Firma del Solicitante</label>
                                <div class="d-flex gap-2">
                                    <input type="text" id="nombreSolicitante" class="form-control"
                                        placeholder="Tu nombre" />
                                    <button type="button" class="btn btn-outline" id="btn-firma">
                                        <i class="bi bi-pencil" style="color: var(--blanco);"></i> Firmar
                                    </button>
                                </div>
                                <img id="firmaPreview" class="mt-2 d-none border rounded" style="max-height: 120px"
                                    alt="Firma" />
                            </div>

                            <!-- Modal para dibujar la firma -->
                            <div class="modal fade" id="signatureModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Dibujar firma</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Cerrar"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <canvas id="signatureCanvas" class="border w-100"
                                                style="height: 200px"></canvas>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" id="clearSignatureBtn">
                                                Limpiar
                                            </button>
                                            <button type="button" class="btn btn-success" id="saveSignatureBtn">
                                                Guardar firma
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Fecha de Elaboración</label>
                                <input type="date" class="form-control" id="fechaElab" />
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Descripción del servicio solicitado o falla a reparar</label>
                                <textarea class="form-control" rows="3" id="descSolicitud"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Añadir imagen</label><br />
                                <input type="file" class="form-control" id="inputImagen" />
                            </div>

                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="urgente" />
                                <label class="form-check-label text-danger" for="urgente">(Selecciona esta opción si
                                    necesitas que tu solicitud se atienda con prioridad por motivo de un evento escolar
                                    o institucional importante.)</label>
                            </div>

                            <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
                                <button type="submit" class="btn btn" id="btn-enviar">
                                    <i class="bi bi-send"></i> Enviar solicitud
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- 🔹 ESPACIO PARA PIE DE PÁGINA DE PLANTILLA -->
                <div class="template-placeholder mt-3" id="template-footer">
                    <p class="text-center text-muted">
                        [ Pie de página de plantilla — se cargará automáticamente ]
                    </p>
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
    <script src="{{ asset('js/usuario/solicitud_mc.js') }}"></script>

</body>

</html>