document.addEventListener("DOMContentLoaded", function () {
    const card = document.getElementById("card");
    const mostrarRegistro = document.getElementById("mostrarRegistro");
    const mostrarLogin = document.getElementById("mostrarLogin");
    const loginForm = document.getElementById("loginForm");
    const registerForm = document.getElementById("registerForm");
    const olvidarContrasenaBtn = document.getElementById("olvidarContrasena");
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // ─── Flip login/registro ───
    mostrarRegistro?.addEventListener("click", (e) => {
        e.preventDefault();
        card?.classList.add("flipped");
        setTimeout(() => registerForm?.querySelector("input")?.focus(), 400);
    });

    mostrarLogin?.addEventListener("click", (e) => {
        e.preventDefault();
        card?.classList.remove("flipped");
        setTimeout(() => loginForm?.querySelector("input")?.focus(), 400);
    });

    // ─── Validaciones en tiempo real ───
    registerForm?.querySelectorAll("input, select").forEach((input) => {
        input.addEventListener("input", () =>
            input.classList.remove("is-invalid")
        );
    });

    // ─── Indicador de fuerza de contraseña ───
    const passwordInput = registerForm?.querySelector('input[name="password"]');
    if (passwordInput) {
        const meter = document.createElement("div");
        meter.id = "passwordMeter";
        Object.assign(meter.style, {
            height: "5px",
            marginTop: "5px",
            borderRadius: "5px",
            backgroundColor: "#ddd",
            width: "0%",
        });
        passwordInput.parentNode.appendChild(meter);

        passwordInput.addEventListener("input", () => {
            const val = passwordInput.value;
            let strength = 0;
            if (val.length >= 8) strength++;
            if (/[A-Z]/.test(val)) strength++;
            if (/[a-z]/.test(val)) strength++;
            if (/[0-9]/.test(val)) strength++;
            if (/[\W_]/.test(val)) strength++;

            meter.style.width = strength * 20 + "%";
            meter.style.backgroundColor =
                strength < 3 ? "#de3b38" : strength < 4 ? "#f0ad4e" : "#82b48e";
        });
    }

    // ─── FUNCIONES DE VALIDACIÓN ───
    const validarNombre = (nombre) => /^[A-Za-zÀ-ÿ\s]+$/.test(nombre.trim());
    const validarUsuario = (usuario) =>
        /^[A-Za-z0-9._-]{3,50}$/.test(usuario.trim());
    const validarCorreo = (correo) =>
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo.trim());
    const validarContrasena = (pass) =>
        /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/.test(pass);

    // ─── LOGIN AJAX ───
    loginForm?.addEventListener("submit", async function (e) {
        e.preventDefault();
        const usuario = this.querySelector(
            'input[name="usuario"]'
        ).value.trim();
        const password = this.querySelector('input[name="password"]').value;

        if (!usuario || !password) {
            return Swal.fire({
                icon: "warning",
                title: "Campos vacíos",
                text: "Debes completar todos los campos",
            });
        }

        try {
            const res = await fetch("/login", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify({ usuario, password }),
            });
            const data = await res.json();

            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "¡Bienvenido!",
                    text: data.message,
                }).then(() => {
                    window.location.href = data.redirect; // Redirección según rol
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: data.errorTitle || "Error",
                    text: data.message,
                });
            }
        } catch {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Ocurrió un error en el servidor",
            });
        }
    });

    // ─── REGISTRO AJAX ───
    registerForm?.addEventListener("submit", async function (e) {
        e.preventDefault();

        const nombre = this.querySelector('input[name="nombre"]').value.trim();
        const apellidoP = this.querySelector(
            'input[name="apellido_paterno"]'
        ).value.trim();
        const apellidoM = this.querySelector(
            'input[name="apellido_materno"]'
        ).value.trim();
        const usuario = this.querySelector(
            'input[name="usuario"]'
        ).value.trim();
        const correo = this.querySelector('input[name="correo"]').value.trim();
        const password = this.querySelector('input[name="password"]').value;
        const confirmPassword = this.querySelector(
            'input[name="password_confirmation"]'
        ).value;
        const rol_id = this.querySelector('select[name="rol_id"]').value; // debe ser numérico

        if (
            !nombre ||
            !apellidoP ||
            !apellidoM ||
            !usuario ||
            !correo ||
            !password ||
            !confirmPassword ||
            !rol_id
        ) {
            return Swal.fire({
                icon: "warning",
                title: "Campos vacíos",
                text: "Todos los campos son obligatorios",
            });
        }

        if (
            !validarNombre(nombre) ||
            !validarNombre(apellidoP) ||
            !validarNombre(apellidoM)
        ) {
            return Swal.fire({
                icon: "error",
                title: "Error",
                text: "Nombre y apellidos solo pueden contener letras",
            });
        }

        if (!validarUsuario(usuario)) {
            return Swal.fire({
                icon: "error",
                title: "Error",
                text: "Usuario inválido: mínimo 3 caracteres, solo letras, números, puntos, guiones o guión bajo",
            });
        }

        if (!validarCorreo(correo)) {
            return Swal.fire({
                icon: "error",
                title: "Error",
                text: "Correo inválido",
            });
        }

        if (!validarContrasena(password)) {
            return Swal.fire({
                icon: "error",
                title: "Contraseña insegura",
                html: "Debe tener:<br>- Mínimo 8 caracteres<br>- 1 mayúscula<br>- 1 minúscula<br>- 1 número<br>- 1 símbolo",
            });
        }

        if (password !== confirmPassword) {
            return Swal.fire({
                icon: "error",
                title: "Error",
                text: "Las contraseñas no coinciden",
            });
        }

        const formData = new FormData(this);
        formData.append("_token", csrfToken);

        try {
            const res = await fetch("/register", {
                method: "POST",
                body: formData,
            });
            const data = await res.json();

            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "Registro exitoso",
                    text: data.message,
                }).then(() => {
                    this.reset();
                    // Redirigir al panel según rol
                    window.location.href = data.redirect;
                });
            } else if (data.errors) {
                Swal.fire({
                    icon: "error",
                    title: "Errores en el formulario",
                    html: Object.values(data.errors).flat().join("<br>"),
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.message,
                });
            }
        } catch {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Ocurrió un error en el servidor",
            });
        }
    });

    // ─── OLVIDÉ CONTRASEÑA ───
    olvidarContrasenaBtn?.addEventListener("click", function (e) {
        e.preventDefault();
        Swal.fire({
            title: "Recuperar contraseña",
            input: "email",
            inputLabel: "Ingresa tu correo",
            inputPlaceholder: "correo@ejemplo.com",
            showCancelButton: true,
            confirmButtonText: "Enviar",
            cancelButtonText: "Cancelar",
            preConfirm: (email) => {
                if (!email)
                    Swal.showValidationMessage("Debes ingresar un correo");
                return email;
            },
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const res = await fetch("/recuperar-password", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify({ correo: result.value }),
                    });
                    const data = await res.json();
                    Swal.fire({
                        icon: data.success ? "success" : "error",
                        title: data.success ? "¡Listo!" : "Error",
                        text: data.message,
                    });
                } catch {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "No se pudo conectar con el servidor",
                    });
                }
            }
        });
    });
});
