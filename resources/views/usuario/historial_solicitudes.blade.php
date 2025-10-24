<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Historial solicitudes</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/usuario/historial_solicitudes.css') }}">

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
                <a href="/public/html/usuario/inicio.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="inicio">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>

                <a href="/public/html/usuario/generar_solicitudes.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="nueva">
                    <i class="bi bi-plus-square menu-icon"></i>
                    <span class="menu-text">Nueva solicitud</span>
                </a>

                <a href="/public/html/usuario/historial_solicitudes.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item active" data-name="mis">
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
            <main class="app-content p-4">
                <!-- Aquí dejas el espacio para el contenido de cada interfaz -->
                <div class="container my-4">
                    <h3 class="text-center fw-bold text-azul mb-4">HISTORIAL DE SOLICITUDES</h3>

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

                    <!-- Tabla -->
                    <div class="table-responsive">
                        <table class="table align-middle tabla-solicitudes">
                            <thead>
                                <tr>
                                    <th>Folio</th>
                                    <th>Área</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th>¿Urgente?</th>
                                    <th>Editar</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody id="tabla-solicitudes">
                                <!-- Filas de ejemplo (serán reemplazadas por BD en el futuro) -->
                                <tr>
                                    <td data-label="Folio" class="fw-bold">F03M</td>
                                    <td data-label="Área">Mantenimiento</td>
                                    <td data-label="Tipo">Correctivo</td>
                                    <td data-label="Estado">En proceso</td>
                                    <td data-label="Fecha">27/05/2025</td>
                                    <td data-label="¿Urgente?">Sí</td>
                                    <td class="text-center">
                                        <button class="btn btn-icon-editar" onclick="abrirModalEditar(this)">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                    </td>
                                    <td class="acciones">
                                        <button class="btn btn-accion" onclick="abrirModalVer(this)">Ver</button>
                                        <button class="btn btn-accion" onclick="abrirModalFirmar(this)">Firmar</button>
                                    </td>
                                </tr>

                                <tr>
                                   <td data-label="folio" class="fw-bold">F03M</td>
                                    <td data-label="area">Mantenimiento</td>
                                    <td data-label="tipo">Correctivo</td>
                                    <td data-label="estado">En proceso</td>
                                    <td data-label="fecha">27/05/2025</td>
                                    <td data-label="urgente">Sí</td>
                                    <td class="text-center">
                                        <button class="btn btn-icon-editar" onclick="abrirModalEditar(this)">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                    </td>
                                    <td class="acciones">
                                        <button class="btn btn-accion" onclick="abrirModalVer(this)">Ver</button>
                                        <button class="btn btn-accion" onclick="abrirModalFirmar(this)">Firmar</button>
                                    </td>
                                </tr>

                                <!-- Agrega más filas según necesites -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Modal VER (solo lectura) -->
                <div class="modal fade" id="modalVer" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-azul text-white">
                                <h5 class="modal-title">Ver Solicitud</h5>
                                <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="formVer">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Área</label>
                                            <input type="text" class="form-control" id="ver_area" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Folio</label>
                                            <input type="text" class="form-control" id="ver_folio" disabled>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Área solicitante</label>
                                            <input type="text" class="form-control" id="ver_area_solic" disabled>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Nombre solicitante</label>
                                            <input type="text" class="form-control" id="ver_nombre" disabled>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Firma solicitante</label>
                                        <div id="ver_firma_solicitante" class="border p-2 text-center bg-light">[Firma
                                            del solicitante]</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Fecha de elaboración</label>
                                        <input type="text" class="form-control" id="ver_fecha" disabled>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Descripción del servicio / falla</label>
                                        <textarea class="form-control" id="ver_descripcion" rows="4"
                                            disabled></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Imagen adjunta</label>
                                        <div id="ver_imagen" class="border p-3 text-center bg-light">[Espacio para
                                            imagen]</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Firma Encargado del área</label>
                                        <div id="ver_firma_encargado" class="border p-2 text-center bg-light">[Firma
                                            encargado]</div>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal EDITAR (editable) -->
                <div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-azul text-white">
                                <h5 class="modal-title">Editar Solicitud</h5>
                                <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="formEditar">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Área</label>
                                            <input type="text" class="form-control" id="edit_area">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Folio</label>
                                            <input type="text" class="form-control" id="edit_folio">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Área solicitante</label>
                                            <input type="text" class="form-control" id="edit_area_solic">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Nombre solicitante</label>
                                            <input type="text" class="form-control" id="edit_nombre">
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Firma solicitante</label>
                                        <div class="d-flex gap-2 align-items-center">
                                            <div id="edit_preview_firma" class="border p-2 text-center bg-light">[Firma
                                                actual]</div>
                                            <button type="button" class="btn btn-sm btn-accion" data-bs-toggle="modal"
                                                data-bs-target="#modalFirmar">Seleccionar firma</button>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Fecha de elaboración</label>
                                        <input type="date" class="form-control" id="edit_fecha">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Descripción del servicio / falla</label>
                                        <textarea class="form-control" id="edit_descripcion" rows="4"></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Imagen adjunta</label>
                                        <input type="file" class="form-control" id="edit_imagen" accept="image/*">
                                        <div id="preview_imagen" class="mt-2 border p-2 d-none"></div>
                                    </div>
                                </form>
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-guardar" id="guardarEditar">Guardar</button>
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal FIRMAR (selección firma guardada) -->
                <div class="modal fade" id="modalFirmar" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-azul text-white">
                                <h5 class="modal-title">Seleccionar Firma</h5>
                                <button type="button" class="btn-close btn-close-white"
                                    data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                

                                <div class="row row-cols-1 row-cols-md-3 g-3">
                                    <div class="col">
                                        <label class="firma-card">
                                            <input type="radio" name="firma_sel" value="firma1">
                                            <div class="card p-2 text-center">
                                                <div class="firma-mock">Firma </div>
                                            </div>
                                        </label>
                                    </div>
                                  
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-success" id="confirmFirmar">Guardar</button>
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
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

    <!-- JS -->
    <script src="{{ asset('js/usuario/generar_solicitudes.js') }}"></script>

</body>

</html>