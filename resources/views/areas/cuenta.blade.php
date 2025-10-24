<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Cuenta</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/areas/cuenta.css') }}">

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
                    <a href="/public/html/areas/inicio.html">
                        <img src="/public/img/LOGO_SIGMAT.png" alt="Logo SIGMAT" class="img-fluid sidebar-logo">
                    </a>

                </div>
            </div>

            <nav class="nav flex-column w-100 px-1 mt-3" id="menu">
                <a href="/public/html/areas/inicio.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="inicio">
                    <i class="bi bi-house-door-fill menu-icon"></i>
                    <span class="menu-text">Inicio</span>
                </a>

                <a href="/public/html/areas/solicitudes.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="solicitudes">
                    <i class="bi bi-list-task menu-icon"></i>
                    <span class="menu-text">Solicitudes</span>
                </a>
                
                 <a href="/public/html/areas/agenda_mantenimiento_preventivo.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="agenda">
                    <i class="bi bi-calendar-fill menu-icon"></i>
                    <span class="menu-text">Agenda <br>mantenimiento <br>preventivo</span>
                </a>

                <a href="/public/html/areas/reportes.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="reportes">
                    <i class="bi bi-file-earmark-pdf-fill menu-icon"></i>
                    <span class="menu-text">Reportes</span>
                </a>

                <a href="/public/html/notificaciones.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="notificaciones">
                    <i class="bi bi-bell-fill menu-icon"></i>
                    <span class="menu-text">Notificaciones</span>
                </a>

                <div class="sidebar-divider my-2 w-100"></div>

                <a href="/public/html/areas/cuenta.html" class="nav-link d-flex align-items-center gap-2 menu-item active" data-name="cuenta">
                    <i class="bi bi-person-fill menu-icon"></i>
                    <span class="menu-text">Cuenta</span>
                </a>

                <a href="/public/html/areas/configuracion.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="config">
                    <i class="bi bi-gear-fill menu-icon"></i>
                    <span class="menu-text">Configuración</span>
                </a>

                <a href="/public/html/areas/" class="d-flex align-items-center gap-2 nav-link menu-item" data-name="ayuda">
                    <i class="bi bi-question-circle-fill menu-icon"></i>
                    <span class="menu-text">Ayuda</span>
                </a>

                <a href="/public/index.html" class="d-flex align-items-center gap-2 nav-link menu-item" data-name="cerrar">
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
                    <a href="/public/html/areas/cuenta.html">
                        <img src="/public/img/icono-perfil.png" alt="Perfil" class="rounded-circle me-2" width="40"
                            height="40">
                    </a>

                    <!-- Nombre y rol (solo visible en tablet y desktop) -->
                    <div class="d-none d-md-block">
                        <span class="fw-bold text-white">Sergio Caralampio</span><br>
                        <small class="text-white">Jefe del área de cómputo</small>
                    </div>
                </div>

            </header>
            <!--TERMINA CODIGO PARA MENU----------------------------------------------------------------------------->

            <!-- CONTENT -->
            <main class="app-content p-4">
                <!-- Aquí dejas el espacio para el contenido de cada interfaz -->
                <div class="container py-4">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="card shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <div class="text-center mb-4">

                                        <div class="position-relative d-inline-block">
                                            <img src="/public/img/icono-perfil.png"
                                                class="rounded-circle profile-img" id="profileImg">
                                            <button type="button"
                                                class="btn btn-sm btn-dark position-absolute bottom-0 end-0 rounded-circle"
                                                id="uploadBtn">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <!-- input oculto -->
                                            <input type="file" id="fileInput" accept="image/*" class="d-none">
                                        </div>


                                        <p class="mt-2 fw-semibold">Foto de perfil</p>
                                    </div>

                                    <h5 class="text-primary fw-bold mb-3">DATOS PERSONALES</h5>

                                    <!-- Formulario -->
                                    <form id="perfilForm" class="row g-3">

                                        <!-- Nombre -->
                                        <div class="col-md-6">
                                            <label class="form-label">Nombre:</label>
                                            <input type="text" class="form-control editable" id="nombre">
                                        </div>

                                        <!-- Apellido -->
                                        <div class="col-md-6">
                                            <label class="form-label">Apellido:</label>
                                            <input type="text" class="form-control editable" id="apellido">
                                        </div>

                                        <!-- Correo -->
                                        <div class="col-md-6">
                                            <label class="form-label">Correo:</label>
                                            <input type="email" class="form-control editable" id="correo">
                                        </div>

                                        <!-- Contraseña -->
                                        <div class="col-md-6">
                                            <label class="form-label">Contraseña:</label>
                                            <input type="password" class="form-control editable" id="contrasena">
                                        </div>

                                        <!-- Solo en Perfil de Área -->
                                        <div class="col-md-6 perfil-area">
                                            <label class="form-label">Área:</label>
                                            <input type="text" class="form-control editable" id="area">
                                        </div>

                                        <!-- Solo en Perfil Supervisor/Usuario -->
                                        <div class="col-md-6 perfil-supervisor">
                                            <label class="form-label">Formato de fecha y hora:</label>
                                            <select class="form-select editable" id="formatoFecha">
                                                <option value="dd/mm/yyyy">dd/mm/yyyy</option>
                                                <option value="mm/dd/yyyy">mm/dd/yyyy</option>
                                                <option value="yyyy-mm-dd">yyyy-mm-dd</option>
                                                <option value="24h">24 horas</option>
                                                <option value="12h">12 horas</option>
                                            </select>
                                        </div>

                                        <!-- Firma digital -->
                                        <div class="col-12">
                                            <label class="form-label">Firma digital:</label>
                                            <div class="border rounded p-2 bg-white">
                                                <canvas id="signaturePad" class="w-100" height="200"></canvas>
                                            </div>
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-outline-secondary btn-sm"
                                                    id="clearSignature">Limpiar</button>
                                            </div>
                                        </div>


                                        <!-- Botón -->
                                        <div class="col-12 text-center">
                                            <button type="button" class="btn btn-primary px-5"
                                                id="actionBtn">Guardar</button>
                                        </div>
                                    </form>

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

                    <!-- Resultado opcional -->
                    <p class="mt-3" id="searchResultText"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS y dependencias -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Tu JS -->
    <script src="{{ asset('js/areas/cuenta.js') }}"></script>

</body>

</html>