<?php 
$base_url = $base_url ?? ".";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$usuarioSesion = $_SESSION['usuario'] ?? null;
$rolUsuario = $usuarioSesion['rol'] ?? '';
$esStaff = in_array($rolUsuario, ['admin', 'asesor'], true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <link href="../dist/output.css" rel="stylesheet">

    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="bg-bg-card/70 sticky top-0 z-50 backdrop-blur-md">
    <nav class="flex flex-row border-2 border-solid rounded-xl">
        <a class="cursor-pointer p-2 pl-4 hover:text-brand-hover scale-100 hover:scale-110 transition-transform duration-300" href="<?= $base_url; ?>/home.php"><i class="fa-solid fa-house pr-2"></i>Inicio</a>
        <a class="cursor-pointer p-2 pl-4 hover:text-brand-hover scale-100 hover:scale-110 transition-transform duration-300" href="<?= $base_url; ?>/pages/rutinas.php"><i class="fa-solid fa-dumbbell pr-2"></i>Rutinas</a>
        <a class="cursor-pointer p-2 pl-4 hover:text-brand-hover scale-100 hover:scale-110 transition-transform duration-300" href="<?= $base_url; ?>/pages/alimentacion.php"><i class="fa-solid fa-utensils pr-2"></i>Alimentacion</a>
        <a class="cursor-pointer p-2 pl-4 hover:text-brand-hover scale-100 hover:scale-110 transition-transform duration-300" href="<?= $base_url; ?>/pages/calendario.php"><i class="fa-solid fa-calendar pr-2"></i>Calendario</a>
        <a class="cursor-pointer p-2 pl-4 hover:text-brand-hover scale-100 hover:scale-110 transition-transform duration-300" href="<?= $base_url; ?>/pages/tienda.php"><i class="fa-solid fa-cart-shopping pr-2"></i>Tienda</a>
        <a class="cursor-pointer p-2 pl-4 hover:text-brand-hover scale-100 hover:scale-110 transition-transform duration-300" href="<?= $base_url; ?>/pages/contactanos.php"><i class="fa-solid fa-circle-user pr-2"></i>Contactanos</a>
        <!-- Contenedor dinámico de autenticación -->
        <div id="nav-auth-slot" class="flex flex-wrap items-center gap-2 pr-2">
            <?php if ($usuarioSesion): ?>
                <span class="px-2 py-1 text-sm text-blue-200">
                    <i class="fa-solid fa-user-check pr-1 text-brand-hover"></i>
                    <?= htmlspecialchars((string) $usuarioSesion['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                    <span class="text-xs opacity-75">(<?= htmlspecialchars((string) $rolUsuario, ENT_QUOTES, 'UTF-8'); ?>)</span>
                </span>

                <?php if ($esStaff): ?>
                    <a
                        href="<?= $base_url; ?>/pages/dashboard.php"
                        class="rounded-lg border border-border-custom bg-bg-main px-3 py-1.5 text-sm font-semibold hover:border-brand-hover hover:text-brand-hover transition"
                    >
                        <i class="fa-solid fa-gauge pr-1"></i>Panel
                    </a>
                <?php endif; ?>

                <button
                    type="button"
                    id="btn-nav-logout"
                    class="cursor-pointer rounded-lg bg-brand-primary px-3 py-1.5 text-sm font-semibold text-white hover:bg-brand-hover hover:text-bg-main transition"
                >
                    <i class="fa-solid fa-right-from-bracket pr-1"></i>Salir
                </button>
            <?php else: ?>
                <a
                    href="<?= $base_url; ?>/pages/auth.php?tab=login"
                    class="rounded-lg border border-border-custom bg-bg-main px-3 py-1.5 text-sm font-semibold hover:border-brand-hover hover:text-brand-hover transition"
                >
                    <i class="fa-solid fa-right-to-bracket pr-1"></i>Ingresar
                </a>
                <a
                    href="<?= $base_url; ?>/pages/auth.php?tab=register"
                    class="rounded-lg bg-brand-primary px-3 py-1.5 text-sm font-semibold text-white hover:bg-brand-hover hover:text-bg-main transition"
                >
                    <i class="fa-solid fa-user-plus pr-1"></i>Registrarse
                </a>
            <?php endif; ?>
        </div>
    </nav>
</div>
</body>
</html>

<script>
(() => {
    const baseUrl = <?= json_encode($base_url, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
    const apiUrl = `${baseUrl}/index.php`;
    const slot = document.getElementById('nav-auth-slot');

    function escapar(texto) {
        return String(texto ?? '')
            .replace(/&/g, '&')
            .replace(/</g, '<')
            .replace(/>/g, '>')
            .replace(/"/g, '"');
    }

    function pintarEstadoAuth(usuario) {
        if (!slot) return;

        if (!usuario) {
            slot.innerHTML = `
                <a href="${baseUrl}/pages/auth.php?tab=login" class="rounded-lg border border-border-custom bg-bg-main px-3 py-1.5 text-sm font-semibold hover:border-brand-hover hover:text-brand-hover transition">
                    <i class="fa-solid fa-right-to-bracket pr-1"></i>Ingresar
                </a>
                <a href="${baseUrl}/pages/auth.php?tab=register" class="rounded-lg bg-brand-primary px-3 py-1.5 text-sm font-semibold text-white hover:bg-brand-hover hover:text-bg-main transition">
                    <i class="fa-solid fa-user-plus pr-1"></i>Registrarse
                </a>
            `;
            return;
        }

        const esStaffJs = usuario.rol === 'admin' || usuario.rol === 'asesor';
        const enlacePanel = esStaffJs
            ? `<a href="${baseUrl}/pages/dashboard.php" class="rounded-lg border border-border-custom bg-bg-main px-3 py-1.5 text-sm font-semibold hover:border-brand-hover hover:text-brand-hover transition"><i class="fa-solid fa-gauge pr-1"></i>Panel</a>`
            : '';

        slot.innerHTML = `
            <span class="px-2 py-1 text-sm text-blue-200">
                <i class="fa-solid fa-user-check pr-1 text-brand-hover"></i>
                ${escapar(usuario.nombre)}
                <span class="text-xs opacity-75">(${escapar(usuario.rol)})</span>
            </span>
            ${enlacePanel}
            <button type="button" id="btn-nav-logout" class="cursor-pointer rounded-lg bg-brand-primary px-3 py-1.5 text-sm font-semibold text-white hover:bg-brand-hover hover:text-bg-main transition">
                <i class="fa-solid fa-right-from-bracket pr-1"></i>Salir
            </button>
        `;

        document.getElementById('btn-nav-logout')?.addEventListener('click', manejarLogout);
    }

    async function manejarLogout() {
        try {
            await fetch(`${apiUrl}?recurso=auth&accion=logout`, {
                method: 'POST',
                credentials: 'include',
                headers: { 'Accept': 'application/json' }
            });
        } finally {
            pintarEstadoAuth(null);
            window.location.href = `${baseUrl}/home.php`;
        }
    }

    async function sincronizarSesion() {
        try {
            const res = await fetch(`${apiUrl}?recurso=auth&accion=me`, {
                method: 'GET',
                credentials: 'include',
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) {
                pintarEstadoAuth(null);
                return;
            }
            const data = await res.json();
            pintarEstadoAuth(data.ok ? data.data : null);
        } catch (_) {
            // Mantiene el estado renderizado por PHP si falla la red
        }
    }

    document.getElementById('btn-nav-logout')?.addEventListener('click', manejarLogout);
    sincronizarSesion();
})();
</script>