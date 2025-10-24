<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Generar lista de verificación</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tipografías -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/areas/generar_lista_verificacion.css') }}">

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
                
                 <a href="/public/html/areas/agenda_mantenimiento_preventivo.html" class="nav-link d-flex align-items-center gap-2 menu-item active" data-name="agenda">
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

                <a href="/public/html/areas/cuenta.html" class="nav-link d-flex align-items-center gap-2 menu-item" data-name="cuenta">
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
                <!-- ENCABEZADO -->
                <header class="bg-white border-bottom py-4 text-center">
                    <div class="container">
                        <div class="placeholder-header"></div>
                    </div>
                </header>


                <!-- TÍTULO -->
                <div class="text-center mb-4">
                    <h3 class="text-center fw-bold text-azul mb-4">FORMATO PARA LA LISTA DE VERIFICACIÓN DE INFRAESTRUCTURA Y EQUIPO</h3>
                </div>

                <!-- CAMPOS JEFE -->
                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Jefe(a) del departamento de</label>
                        <input type="text" class="form-control" placeholder="Escribir...">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Jefe(a) del área verificada</label>
                        <input type="text" class="form-control" placeholder="Escribir...">
                    </div>
                </div>

                <!-- TABLA -->
                <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                    <table class="table table-bordered align-middle text-center" id="verificacionTable">
                        <thead class="table sticky-top">
                            <tr>
                                <th>Espacio Revisado</th>
                                <th>Hallazgo</th>
                                <th>Fecha</th>
                                <th>Atendido</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td data-label="Espacio Revisado">
                                    <input type="text" class="form-control" placeholder="Escriba aquí">
                                </td>
                                <td data-label="Hallazgo">
                                    <input type="text" class="form-control" placeholder="Escriba aquí">
                                </td>
                                <td data-label="Seleccionar Fecha">
                                    <input type="date" class="form-control">
                                </td>
                                <td data-label="Atendido">
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check" name="atendido0" id="si0">
                                        <label class="btn btn-outline-success btn-sm" for="si0">Sí</label>
                                        <input type="radio" class="btn-check" name="atendido0" id="no0">
                                        <label class="btn btn-outline-danger btn-sm" for="no0">No</label>
                                    </div>
                                </td>
                                <td data-label="Acciones">
                                    <button class="btn btn-danger btn-sm removeRow">
                                        <i class="bi bi-trash"></i> Eliminar
                                    </button>
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>

                <!-- BOTÓN ADD -->
                <div class="my-3">
                    <button id="addRow" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Añadir fila
                    </button>
                </div>

                <!-- CAMPOS FINALES -->
                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Depto. de Recursos Materiales y Servicios y/o Mantenimiento de
                            Equipo</label>
                        <input type="text" class="form-control" placeholder="Escribir...">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Jefe(a) del Área Verificada</label>
                        <input type="text" class="form-control" placeholder="Escribir...">
                    </div>
                </div>

                <!-- BOTÓN GUARDAR -->
                <div class="text-center">
                    <button id="guardar" class="btn btn-primary btn-lg shadow">
                        <i class="bi bi-save"></i> Guardar
                    </button>
                </div>

                <!-- PIE DE PÁGINA -->
                <footer class="bg-white border-top py-4 text-center">
                    <div class="container">
                        <div class="placeholder-footer"></div>
                        
                    </div>
                </footer>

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
    <script src="{{ asset('js/areas/generar_lista_verificacion.js') }}"></script>

</body>

</html>