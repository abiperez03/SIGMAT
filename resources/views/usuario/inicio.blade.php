<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Inicio</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
   <link rel="stylesheet" href="{{ asset('css/usuario/inicio.css') }}">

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
                    class="nav-link d-flex align-items-center gap-2 menu-item active" data-name="inicio">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>

                <a href="/public/html/usuario/generar_solicitudes.html"
                    class="nav-link d-flex align-items-center gap-2 menu-item" data-name="nueva">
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
            <main class="app-content p-4">

                <!--  Espacio para el contenido de cada interfaz -->
                <div class="dashboard-wrap">
                    <div class="panel-card position-relative">
                        <div class="row g-3">
                            <!-- IZQUIERDA: resumen -->
                            <div class="col-lg-4">
                                <div class="left-card h-100">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="panel-title">SOLICITUDES REALIZADAS</div>
                                        <!-- espacio para icono pequeño -->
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
                                            <div class="numero">32</div>
                                        </div>
                                        <!-- placeholder para imagen/ilustración -->
                                        <div
                                            style="width:84px; height:56px; border-radius:8px; background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(0,0,0,0.03)); display:flex; align-items:center; justify-content:center;">
                                            <!-- Imagen svg o png aquí -->
                                            <i class="bi bi-bar-chart-line-fill"
                                                style="font-size:28px; color:#dceff6;"></i>
                                        </div>
                                    </div>

                                    <!-- pequeñas estadísticas -->
                                    <div class="stats-grid">
                                        <div class="small-stat">
                                            <!-- icono-->
                                            <i class="bi bi-gear-fill"
                                                style="font-size:20px; color:var(--azul-oscuro);"></i>
                                            <div class="num mt-2">12</div>
                                            <div class="lbl">Mantenimiento</div>
                                        </div>
                                        <div class="small-stat">
                                            <i class="bi bi-laptop-fill"
                                                style="font-size:20px; color:var(--azul-oscuro);"></i>
                                            <div class="num mt-2">25</div>
                                            <div class="lbl">Centro de cómputo</div>
                                        </div>
                                        <div class="small-stat">
                                            <i class="bi bi-journal-text"
                                                style="font-size:20px; color:var(--azul-oscuro);"></i>
                                            <div class="num mt-2">278</div>
                                            <div class="lbl">Recursos y materiales</div>
                                        </div>
                                    </div>

                                    <!-- actividad reciente -->
                                    <div class="donut-wrap">
                                        <div class="donut" aria-hidden="true"></div>
                                        <div>
                                            <div style="font-weight:700; font-size:25px; color:var(--azul-oscuro);">
                                                Actividad reciente
                                            </div>
                                            <div style="font-size:18px; color:var(--gris-letras); margin-top:6px;">
                                                <div><span
                                                        style="display:inline-block;width:10px;height:10px;background:var(--verde);border-radius:50%;margin-right:6px;"></span>25%
                                                    Centro de cómputo</div>
                                                <div><span
                                                        style="display:inline-block;width:10px;height:10px;background:#bfe0d1;border-radius:50%;margin-right:6px;"></span>8%
                                                    Recursos y materiales</div>
                                                <div><span
                                                        style="display:inline-block;width:10px;height:10px;background:#b0ddea;border-radius:50%;margin-right:6px;"></span>12%
                                                    Mantenimiento</div>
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
                                            <button class="btn-custom btn-compartir" id="btnShare" title="Compartir">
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

                                    <!-- tabla simulada -->
                                    <div class="list-table mt-2">
                                        <div class="list-body" id="listBody">
                                            <!-- filas generadas por JS (simuladas) -->
                                        </div>

                                        <!-- mostrar mas -->
                                        <div class="mostrar-mas" id="mostrarMasBtn">Mostrar más solicitudes <i
                                                class="bi bi-chevron-down"></i></div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal detalle (ejemplo) -->
                <div class="modal fade" id="detalleModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detalle de solicitud</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Cerrar"></button>
                            </div>
                            <div class="modal-body">
                                <p id="detalleContent">Aquí se mostrará el detalle de la solicitud (ejemplo)</p>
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
    <script src="{{ asset('js/usuario/inicio.js') }}"></script>

</body>

</html>