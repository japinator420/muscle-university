<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso y Registro — Muscle University</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <link href="../dist/output.css" rel="stylesheet">
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="min-h-screen flex flex-col items-center justify-center bg-bg-main text-slate-50 p-6">

    <section class="w-full max-w-xl rounded-2xl border border-border-custom bg-bg-card p-10 shadow-2xl">
        
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold tracking-tight">Bienvenido</h1>
            <p class="mt-2 text-base text-blue-200">Inicia sesión o crea tu cuenta para continuar.</p>
        </div>

        <!-- Pestañas -->
        <div class="mb-8 grid grid-cols-2 gap-2 rounded-xl border border-border-custom bg-bg-main p-1.5">
            <button type="button" data-tab="login" class="auth-tab cursor-pointer rounded-lg bg-brand-primary py-3 text-base font-semibold text-white transition">
                Iniciar sesión
            </button>
            <button type="button" data-tab="register" class="auth-tab cursor-pointer rounded-lg py-3 text-base font-semibold text-blue-200 transition hover:text-white">
                Registrarse
            </button>
        </div>

        <!-- Mensajes -->
        <div id="auth-feedback" class="mb-5 text-center text-sm font-medium" role="alert" aria-live="polite"></div>

        <!-- Formulario Login -->
        <form id="form-login" data-panel="login" class="auth-form flex flex-col gap-5" novalidate>
            <div class="flex flex-col gap-2">
                <label for="login-correo" class="text-base font-medium">Correo electrónico</label>
                <input id="login-correo" name="correo" type="email" required autocomplete="email" placeholder="correo@ejemplo.com"
                    class="rounded-xl border border-border-custom bg-bg-main p-3.5 text-base text-white outline-none transition focus:border-brand-hover" />
            </div>

            <div class="flex flex-col gap-2">
                <label for="login-password" class="text-base font-medium">Contraseña</label>
                <input id="login-password" name="password" type="password" required autocomplete="current-password" placeholder="Tu contraseña"
                    class="rounded-xl border border-border-custom bg-bg-main p-3.5 text-base text-white outline-none transition focus:border-brand-hover" />
            </div>

            <button type="submit" class="mt-4 cursor-pointer rounded-xl bg-brand-primary p-4 text-base font-semibold text-white transition hover:bg-brand-hover hover:text-bg-main">
                Iniciar sesión
            </button>
        </form>

        <!-- Formulario Registro -->
        <form id="form-register" data-panel="register" class="auth-form hidden flex-col gap-5" novalidate>
            <div class="flex flex-col gap-2">
                <label for="reg-nombre" class="text-base font-medium">Nombre completo</label>
                <input id="reg-nombre" name="nombre" type="text" maxlength="50" required autocomplete="name" placeholder="Tu nombre"
                    class="rounded-xl border border-border-custom bg-bg-main p-3.5 text-base text-white outline-none transition focus:border-brand-hover" />
            </div>

            <div class="flex flex-col gap-2">
                <label for="reg-correo" class="text-base font-medium">Correo electrónico</label>
                <input id="reg-correo" name="correo" type="email" maxlength="100" required autocomplete="email" placeholder="correo@ejemplo.com"
                    class="rounded-xl border border-border-custom bg-bg-main p-3.5 text-base text-white outline-none transition focus:border-brand-hover" />
            </div>

            <div class="flex flex-col gap-2">
                <label for="reg-edad" class="text-base font-medium">Edad (opcional)</label>
                <input id="reg-edad" name="edad" type="number" min="14" max="120" placeholder="Ej. 22"
                    class="rounded-xl border border-border-custom bg-bg-main p-3.5 text-base text-white outline-none transition focus:border-brand-hover" />
            </div>

            <div class="flex flex-col gap-2">
                <label for="reg-password" class="text-base font-medium">Contraseña (mínimo 8 caracteres)</label>
                <input id="reg-password" name="password" type="password" minlength="8" required autocomplete="new-password" placeholder="Mínimo 8 caracteres"
                    class="rounded-xl border border-border-custom bg-bg-main p-3.5 text-base text-white outline-none transition focus:border-brand-hover" />
            </div>

            <button type="submit" class="mt-4 cursor-pointer rounded-xl bg-brand-primary p-4 text-base font-semibold text-white transition hover:bg-brand-hover hover:text-bg-main">
                Crear cuenta
            </button>
        </form>

    </section>

    <div class="text-center text-2xl mt-10">
        <a href="../home.php" class="hover:text-brand-hover transition"><i class="fa-solid fa-house pr-2"></i>Regresar</a>
    </div>

    <script>
        const API_AUTH = '../index.php';
        const tabs = document.querySelectorAll('.auth-tab');
        const forms = document.querySelectorAll('.auth-form');
        const feedback = document.getElementById('auth-feedback');
        const formLogin = document.getElementById('form-login');
        const formRegister = document.getElementById('form-register');

        function setFeedback(mensaje, tipo = 'error') {
            feedback.textContent = mensaje;
            feedback.className = 'mb-5 text-center text-sm font-medium ' + (
                tipo === 'ok' ? 'text-emerald-400' : 'text-red-400'
            );
        }

        function activarPestana(objetivo) {
            setFeedback('');

            tabs.forEach((t) => {
                const activa = t.dataset.tab === objetivo;
                t.classList.toggle('bg-brand-primary', activa);
                t.classList.toggle('text-white', activa);
                t.classList.toggle('text-blue-200', !activa);
                t.classList.toggle('hover:text-white', !activa);
            });

            forms.forEach((form) => {
                const visible = form.dataset.panel === objetivo;
                form.classList.toggle('hidden', !visible);
                form.classList.toggle('flex', visible);
            });
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => activarPestana(tab.dataset.tab));
        });

        // Permite abrir ?tab=register o ?tab=login desde el navbar
        const params = new URLSearchParams(window.location.search);
        const tabInicial = params.get('tab');
        if (tabInicial === 'register' || tabInicial === 'login') {
            activarPestana(tabInicial);
        }

        function obtenerDestinoPostAuth() {
            const redirect = params.get('redirect');
            // Solo permite rutas relativas internas seguras
            if (redirect && redirect.startsWith('../') && !redirect.startsWith('//')) {
                return redirect;
            }
            return '../home.php';
        }

        function alternarBoton(form, bloqueado, texto) {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn) return;
            if (!btn.dataset.textoOriginal) {
                btn.dataset.textoOriginal = btn.textContent.trim();
            }
            btn.disabled = bloqueado;
            btn.classList.toggle('opacity-60', bloqueado);
            btn.classList.toggle('cursor-not-allowed', bloqueado);
            btn.textContent = bloqueado ? texto : btn.dataset.textoOriginal;
        }

        async function enviarSolicitudAuth(accion, payload) {
            const respuesta = await fetch(`${API_AUTH}?recurso=auth&accion=${encodeURIComponent(accion)}`, {
                method: 'POST',
                credentials: 'include',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            });

            const data = await respuesta.json().catch(() => ({
                ok: false,
                mensaje: 'La respuesta del servidor no es un JSON válido.',
            }));

            return { status: respuesta.status, data };
        }

        formLogin.addEventListener('submit', async (e) => {
            e.preventDefault();
            setFeedback('');

            const correo = formLogin.correo.value.trim();
            const password = formLogin.password.value;

            if (!correo || !password) {
                setFeedback('Ingresa tu correo y contraseña.');
                return;
            }

            alternarBoton(formLogin, true, 'Verificando...');

            try {
                const { status, data } = await enviarSolicitudAuth('login', { correo, password });

                if (status !== 200 || !data.ok) {
                    setFeedback(data.mensaje || 'No se pudo iniciar sesión.');
                    alternarBoton(formLogin, false, '');
                    return;
                }

                setFeedback(data.mensaje || 'Inicio de sesión exitoso.', 'ok');
                setTimeout(() => {
                    window.location.href = obtenerDestinoPostAuth();
                }, 400);
            } catch (_) {
                setFeedback('Error de conexión con el servidor.');
                alternarBoton(formLogin, false, '');
            }
        });

        formRegister.addEventListener('submit', async (e) => {
            e.preventDefault();
            setFeedback('');

            const nombre = formRegister.nombre.value.trim();
            const correo = formRegister.correo.value.trim();
            const edadValor = formRegister.edad.value.trim();
            const password = formRegister.password.value;

            if (!nombre || !correo || !password) {
                setFeedback('Nombre, correo y contraseña son obligatorios.');
                return;
            }

            const payload = { nombre, correo, password };
            if (edadValor !== '') {
                payload.edad = Number(edadValor);
            }

            alternarBoton(formRegister, true, 'Creando cuenta...');

            try {
                const { status, data } = await enviarSolicitudAuth('register', payload);

                if (status !== 201 || !data.ok) {
                    setFeedback(data.mensaje || 'No se pudo completar el registro.');
                    alternarBoton(formRegister, false, '');
                    return;
                }

                setFeedback(data.mensaje || 'Cuenta creada correctamente.', 'ok');
                setTimeout(() => {
                    window.location.href = obtenerDestinoPostAuth();
                }, 500);
            } catch (_) {
                setFeedback('Error de conexión con el servidor.');
                alternarBoton(formRegister, false, '');
            }
        });
    </script>
</body>
</html>
