<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        window.baseUrl = "{{ url('/') }}";
    </script>

    <title>SIGMAT</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <!-- ICONO -->
    <link rel="icon" type="image/png" href="{{ asset('img/LETRA_LOGO.png') }}" />
</head>

<body class="bg-celeste-100">

    <main class="container-fluid min-vh-100 d-flex align-items-center justify-content-center p-4">
        <div class="row w-100 gx-0 justify-content-center">
            <div class="col-12 col-xl-10">
                <div class="card shadow-lg overflow-hidden border-0 rounded-4" id="card">
                    <div class="row g-0">
                        <!-- IZQUIERDA: LOGO -->
                        <div class="col-12 col-md-6 left-hero d-flex align-items-center justify-content-center p-4">
                            <div class="hero-inner text-center w-100">
                                <div class="logo-box mx-auto mb-3">
                                    <img src="{{ asset('img/LOGO_SIGMAT.png') }}" alt="SIGMAT" class="img-fluid">
                                </div>
                            </div>
                        </div>

                        <!-- DERECHA: FORMULARIOS -->
                        <div class="col-12 col-md-6 right-forms p-4">
                            <div class="forms-wrap h-100 d-flex flex-column justify-content-center">

                                <!-- LOGIN PANEL -->
                                <section id="loginPanel" class="form-panel active">
                                    <h2 class="display-6 fw-bold text-dark-blue mb-1">¡Hola, <br>bienvenido!</h2>
                                    <p class="mb-4 text-secondary">Inicie sesión en su cuenta</p>

                                    <form id="loginForm" method="POST" action="{{ route('login') }}">
                                        @csrf
                                        <div class="mb-3 input-with-icon">
                                            <label class="form-label text-muted"><i class="bi bi-person-fill me-1"></i>
                                                Usuario</label>
                                            <input type="text" name="usuario" class="form-control custom-input"
                                                placeholder="Nombre de usuario" required>
                                        </div>

                                        <div class="mb-3 input-with-icon">
                                            <label class="form-label text-muted"><i class="bi bi-lock-fill me-1"></i>
                                                Contraseña</label>
                                            <input type="password" name="password" class="form-control custom-input"
                                                placeholder="Contraseña" required>
                                        </div>

                                        <div class="d-grid mb-2">
                                            <button type="submit"
                                                class="btn btn-lg btn-primary-custom shadow-sm">Iniciar Sesión</button>
                                        </div>
                                    </form>

                                    <div class="links-login">
                                        <a href="#" id="olvidarContrasena">¿Ha olvidado su contraseña?</a>
                                        <a href="#" id="mostrarRegistro">¿No tienes una cuenta?</a>
                                    </div>
                                </section>

                                <!-- REGISTRO PANEL -->
                                <section id="registerPanel" class="form-panel">
                                    <p class="mb-4 text-secondary">Registre una cuenta</p>

                                    <form id="registerForm" method="POST" action="{{ route('register') }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-12 col-sm-6 mb-3">
                                                <label class="form-label text-muted"><i
                                                        class="bi bi-card-text me-1"></i> Nombre</label>
                                                <input type="text" name="nombre" class="form-control custom-input"
                                                    placeholder="Nombre(s)" required>
                                            </div>

                                            <div class="col-12 col-sm-6 mb-3">
                                                <label class="form-label text-muted"><i
                                                        class="bi bi-file-earmark-person me-1"></i> Apellido
                                                    Paterno</label>
                                                <input type="text" name="apellido_paterno"
                                                    class="form-control custom-input" placeholder="Apellido paterno"
                                                    required>
                                            </div>

                                            <div class="col-12 col-sm-6 mb-3">
                                                <label class="form-label text-muted"><i
                                                        class="bi bi-file-earmark-person me-1"></i> Apellido
                                                    Materno</label>
                                                <input type="text" name="apellido_materno"
                                                    class="form-control custom-input" placeholder="Apellido materno"
                                                    required>
                                            </div>

                                            <div class="col-12 col-sm-6 mb-3">
                                                <label class="form-label text-muted"><i class="bi bi-person me-1"></i>
                                                    Usuario</label>
                                                <input type="text" name="usuario" class="form-control custom-input"
                                                    placeholder="Usuario" required>
                                            </div>

                                            <div class="col-12 col-sm-6 mb-3">
                                                <label class="form-label text-muted"><i class="bi bi-envelope me-1"></i>
                                                    Correo</label>
                                                <input type="email" name="correo" class="form-control custom-input"
                                                    placeholder="correo@ejemplo.com" required>
                                            </div>

                                            <div class="col-12 col-sm-6 mb-3">
                                                <label class="form-label text-muted"><i class="bi bi-lock me-1"></i>
                                                    Contraseña</label>
                                                <input type="password" name="password"
                                                    class="form-control custom-input" placeholder="Contraseña"
                                                    required>
                                            </div>

                                            <div class="col-12 col-sm-6 mb-3">
                                                <label class="form-label text-muted"><i
                                                        class="bi bi-lock-fill me-1"></i> Confirmar contraseña</label>
                                                <input type="password" name="password_confirmation"
                                                    class="form-control custom-input"
                                                    placeholder="Confirmar contraseña" required>
                                            </div>

                                            <div class="col-12 col-sm-6 mb-3">
                                                <label class="form-label text-muted"><i
                                                        class="bi bi-person-fill me-1"></i> Rol</label>
                                                <select name="rol_id" class="form-select custom-input" required>
                                                    <option value="" disabled selected>Selecciona un rol</option>
                                                    <option value="1">Usuario</option>
                                                    <option value="2">Encargado de área</option>
                                                    <option value="3">Supervisor general</option>
                                                </select>

                                            </div>

                                        </div>

                                        <div class="d-grid mb-2 mt-2">
                                            <button type="submit"
                                                class="btn btn-lg btn-primary-custom shadow-sm">Crear Cuenta</button>
                                        </div>
                                    </form>

                                    <div class="small mt-2">
                                        ¿Ya tienes una cuenta? <a href="#" id="mostrarLogin"
                                            class="link-primary">Inicia sesión aquí</a>
                                    </div>
                                </section>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS -->
    <script src="{{ asset('js/login.js') }}"></script>
</body>

</html>
