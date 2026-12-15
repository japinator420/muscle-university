<?php
// Guardia de sesión y rol: solo permite acceso a usuarios autenticados con rol admin o asesor.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$usuario = $_SESSION['usuario'] ?? null;
$rol = $usuario['rol'] ?? '';

if (!$usuario || !in_array($rol, ['admin', 'asesor'], true)) {
    header('Location: ./auth.php?tab=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Muscle University</title>
    <link href="../dist/output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="min-h-screen bg-bg-main text-slate-50 p-6">

    <main class="mx-auto max-w-6xl">
        <!-- BLOQUE 1: Encabezado con datos de sesión y enlace único de regreso al home -->
        <header class="mb-8 flex items-center justify-between border-b border-border-custom pb-4">
            <div>
                <h1 class="text-2xl font-bold">Panel de Gestión</h1>
                <p class="text-sm text-blue-200">
                    <?= htmlspecialchars((string) $usuario['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                    (<?= htmlspecialchars((string) $rol, ENT_QUOTES, 'UTF-8'); ?>)
                </p>
            </div>
            <a href="../home.php" class="rounded-xl border border-border-custom bg-bg-card px-4 py-2 text-sm font-semibold hover:border-brand-hover hover:text-brand-hover transition">
                <i class="fa-solid fa-house pr-2"></i>Volver al home
            </a>
        </header>

        <!-- BLOQUE 2: Pestañas para alternar entre productos, categorías, suscripciones y asesores -->
        <div class="mb-6 flex flex-wrap gap-2 rounded-xl border border-border-custom bg-bg-card p-1.5 w-fit">
            <button type="button" data-entity="productos" class="entity-tab cursor-pointer rounded-lg bg-brand-primary px-4 py-2 text-sm font-semibold text-white">
                Productos
            </button>
            <button type="button" data-entity="categorias" class="entity-tab cursor-pointer rounded-lg px-4 py-2 text-sm font-semibold text-blue-200 hover:text-white">
                Categorías
            </button>
            <button type="button" data-entity="suscripciones" class="entity-tab cursor-pointer rounded-lg px-4 py-2 text-sm font-semibold text-blue-200 hover:text-white">
                Suscripciones
            </button>
            <button type="button" data-entity="asesores" class="entity-tab cursor-pointer rounded-lg px-4 py-2 text-sm font-semibold text-blue-200 hover:text-white">
                Asesores
            </button>
        </div>

        <!-- Mensajes de estado de operaciones -->
        <div id="dash-feedback" class="mb-4 text-sm font-medium"></div>

        <!-- BLOQUE 3: Formulario CRUD dinámico (visible solo para admin en productos y categorías) -->
        <section id="crud-section" class="mb-8 rounded-2xl border border-border-custom bg-bg-card p-6">
            <h2 id="form-title" class="mb-4 text-lg font-semibold">Nuevo producto</h2>

            <form id="crud-form" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3" novalidate>
                <input type="hidden" id="item-id" name="id" />

                <!-- Campos comunes -->
                <div class="flex flex-col gap-1.5">
                    <label for="campo-nombre" class="text-sm font-medium">Nombre</label>
                    <input id="campo-nombre" name="nombre" type="text" required
                        class="rounded-xl border border-border-custom bg-bg-main p-3 text-sm text-white outline-none focus:border-brand-hover" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="campo-estado" class="text-sm font-medium">Estado</label>
                    <select id="campo-estado" name="estado"
                        class="rounded-xl border border-border-custom bg-bg-main p-3 text-sm text-white outline-none focus:border-brand-hover">
                        <option value="1">Activo (1)</option>
                        <option value="0">Inactivo (0)</option>
                    </select>
                </div>

                <!-- Campos exclusivos de producto -->
                <div id="campos-producto" class="contents">
                    <div class="flex flex-col gap-1.5">
                        <label for="campo-categoria" class="text-sm font-medium">Categoría</label>
                        <select id="campo-categoria" name="id_categoria"
                            class="rounded-xl border border-border-custom bg-bg-main p-3 text-sm text-white outline-none focus:border-brand-hover">
                            <option value="">Selecciona una categoría</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="campo-precio" class="text-sm font-medium">Precio</label>
                        <input id="campo-precio" name="precio" type="number" step="0.01" min="0"
                            class="rounded-xl border border-border-custom bg-bg-main p-3 text-sm text-white outline-none focus:border-brand-hover" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="campo-imagen-prod" class="text-sm font-medium">Imagen producto (URL / ruta)</label>
                        <input id="campo-imagen-prod" name="imagen_prod" type="text"
                            class="rounded-xl border border-border-custom bg-bg-main p-3 text-sm text-white outline-none focus:border-brand-hover" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="campo-fecha-ingreso" class="text-sm font-medium">Fecha de ingreso</label>
                        <input id="campo-fecha-ingreso" name="fecha_ingreso" type="date"
                            class="rounded-xl border border-border-custom bg-bg-main p-3 text-sm text-white outline-none focus:border-brand-hover" />
                    </div>
                </div>

                <!-- Campos exclusivos de categoría -->
                <div id="campos-categoria" class="contents hidden">
                    <div class="flex flex-col gap-1.5">
                        <label for="campo-categoria-padre" class="text-sm font-medium">Categoría padre</label>
                        <select id="campo-categoria-padre" name="id_categoria_padre"
                            class="rounded-xl border border-border-custom bg-bg-main p-3 text-sm text-white outline-none focus:border-brand-hover">
                            <option value="">Ninguna (raíz)</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="campo-imagen-ref" class="text-sm font-medium">Imagen referencial (URL / ruta)</label>
                        <input id="campo-imagen-ref" name="imagen_referencial" type="text"
                            class="rounded-xl border border-border-custom bg-bg-main p-3 text-sm text-white outline-none focus:border-brand-hover" />
                    </div>
                </div>

                <!-- Descripción compartida -->
                <div class="flex flex-col gap-1.5 sm:col-span-2 lg:col-span-3">
                    <label for="campo-descripcion" class="text-sm font-medium">Descripción</label>
                    <textarea id="campo-descripcion" name="descripcion" rows="2"
                        class="rounded-xl border border-border-custom bg-bg-main p-3 text-sm text-white outline-none focus:border-brand-hover"></textarea>
                </div>

                <div class="sm:col-span-2 lg:col-span-3 flex flex-wrap gap-3 pt-2">
                    <button type="submit" id="btn-guardar" class="cursor-pointer rounded-xl bg-brand-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-hover hover:text-bg-main transition">
                        Guardar
                    </button>
                    <button type="button" id="btn-cancelar" class="hidden cursor-pointer rounded-xl border border-amber-400/50 bg-amber-500/10 px-4 py-2.5 text-sm font-semibold text-amber-200 hover:bg-amber-500/20 transition">
                        Cancelar edición
                    </button>
                    <button type="button" id="btn-limpiar" class="cursor-pointer rounded-xl border border-border-custom bg-bg-main px-4 py-2.5 text-sm font-semibold text-blue-200 hover:text-white transition">
                        Limpiar
                    </button>
                </div>
            </form>
        </section>

        <!-- BLOQUE 4: Buscador, filtro por estado y tabla de resultados -->
        <section class="overflow-x-auto rounded-2xl border border-border-custom bg-bg-card p-6">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <h2 id="table-title" class="text-lg font-semibold">Listado de productos</h2>

                <div class="flex flex-wrap gap-2">
                    <div class="relative">
                        <input id="buscar-input" type="search" placeholder="Buscar..."
                            class="rounded-xl border border-border-custom bg-bg-main py-2 pl-3 pr-8 text-sm text-white outline-none focus:border-brand-hover" />
                        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute right-3 top-2.5 text-xs text-blue-200"></i>
                    </div>

                    <select id="filtro-estado"
                        class="rounded-xl border border-border-custom bg-bg-main px-3 py-2 text-sm text-white outline-none focus:border-brand-hover">
                        <option value="todos">Todos los estados</option>
                        <option value="activo">Activos</option>
                        <option value="inactivo">Inactivos</option>
                    </select>
                </div>
            </div>

            <table class="w-full text-left text-sm">
                <thead id="table-head" class="border-b border-border-custom text-blue-200"></thead>
                <tbody id="table-body" class="divide-y divide-border-custom/50"></tbody>
            </table>
        </section>
    </main>

    <script>
        // ==========================================
        // 1. Estado global y permisos de sesión
        // ==========================================
        const API = '../index.php';
        const ROL_USUARIO = <?= json_encode((string) $rol, JSON_UNESCAPED_UNICODE); ?>;
        const ES_ADMIN = ROL_USUARIO === 'admin';

        let entidadActiva = 'productos';
        let categoriasCache = [];
        let registrosActuales = [];

        const tabs = document.querySelectorAll('.entity-tab');
        const crudSection = document.getElementById('crud-section');
        const form = document.getElementById('crud-form');
        const camposProducto = document.getElementById('campos-producto');
        const camposCategoria = document.getElementById('campos-categoria');
        const feedback = document.getElementById('dash-feedback');
        const buscarInput = document.getElementById('buscar-input');
        const filtroEstado = document.getElementById('filtro-estado');
        const btnCancelar = document.getElementById('btn-cancelar');

        // ==========================================
        // 2. Utilidades y comunicación con el backend
        // ==========================================
        function setFeedback(msg, ok = false) {
            feedback.textContent = msg;
            feedback.className = `mb-4 text-sm font-medium ${ok ? 'text-emerald-400' : 'text-red-400'}`;
        }

        function escaparTexto(valor) {
            return String(valor ?? '')
                .replace(/&/g, '&')
                .replace(/</g, '<')
                .replace(/>/g, '>')
                .replace(/"/g, '"');
        }

        // Envía peticiones JSON con credenciales de sesión hacia index.php.
        async function apiRequest(recurso, accion, method = 'GET', body = null, params = {}) {
            const opts = {
                method,
                credentials: 'include',
                headers: { 'Accept': 'application/json' },
            };
            if (body) {
                opts.headers['Content-Type'] = 'application/json';
                opts.body = JSON.stringify(body);
            }

            const query = new URLSearchParams({ recurso, accion, ...params });
            const res = await fetch(`${API}?${query.toString()}`, opts);
            const texto = await res.text();

            let data;
            try {
                data = JSON.parse(texto);
            } catch {
                data = {
                    ok: false,
                    mensaje: texto.trim() ? `Respuesta inválida: ${texto.trim().slice(0, 150)}` : 'Respuesta vacía del servidor',
                };
            }

            return { status: res.status, data };
        }

        // ==========================================
        // 3. Filtrado local por búsqueda y estado
        // ==========================================
        function estaActivoRegistro(item) {
            if (typeof item.estado === 'string') {
                const est = item.estado.toLowerCase().trim();
                if (est === 'activo' || est === 'activa' || est === '1') return true;
                if (est === 'inactivo' || est === 'inactiva' || est === 'vencida' || est === '0') return false;
            }
            return Number(item.estado ?? 1) === 1;
        }

        function obtenerRegistrosFiltrados() {
            const termino = buscarInput.value.trim().toLowerCase();
            const estadoSel = filtroEstado.value;

            return registrosActuales.filter((item) => {
                if (estadoSel === 'activo' && !estaActivoRegistro(item)) return false;
                if (estadoSel === 'inactivo' && estaActivoRegistro(item)) return false;
                if (!termino) return true;

                const textoFila = Object.values(item)
                    .filter((v) => v !== null && typeof v !== 'object')
                    .join(' ')
                    .toLowerCase();

                return textoFila.includes(termino);
            });
        }

        // ==========================================
        // 4. Sincronización de formulario, modo edición y selects
        // ==========================================
        function sincronizarVistaPorEntidad() {
            const esProducto = entidadActiva === 'productos';
            const esCategoria = entidadActiva === 'categorias';
            const puedeGestionar = ES_ADMIN && (esProducto || esCategoria);

            crudSection.classList.toggle('hidden', !puedeGestionar);
            camposProducto.classList.toggle('hidden', !esProducto);
            camposCategoria.classList.toggle('hidden', !esCategoria);

            if (esProducto) {
                document.getElementById('form-title').textContent = 'Nuevo producto';
                document.getElementById('table-title').textContent = 'Listado de productos';
            } else if (esCategoria) {
                document.getElementById('form-title').textContent = 'Nueva categoría';
                document.getElementById('table-title').textContent = 'Listado de categorías';
            } else if (entidadActiva === 'suscripciones') {
                document.getElementById('table-title').textContent = 'Suscripciones y clientes';
            } else {
                document.getElementById('table-title').textContent = 'Listado de asesores';
            }

            document.getElementById('item-id').value = '';
            document.getElementById('btn-guardar').textContent = 'Guardar';
            btnCancelar.classList.add('hidden');
            form.reset();
            document.getElementById('campo-estado').value = '1';
        }

        async function cargarCategoriasSelects() {
            const { status, data } = await apiRequest('categorias', 'listar');
            if (status === 200 && data.ok && Array.isArray(data.data)) {
                categoriasCache = data.data;

                const selProd = document.getElementById('campo-categoria');
                selProd.innerHTML = '<option value="">Selecciona una categoría</option>' +
                    categoriasCache.map(c => `<option value="${escaparTexto(c.id_categoria)}">${escaparTexto(c.nombre)}</option>`).join('');

                const selPadre = document.getElementById('campo-categoria-padre');
                selPadre.innerHTML = '<option value="">Ninguna (raíz)</option>' +
                    categoriasCache.map(c => `<option value="${escaparTexto(c.id_categoria)}">${escaparTexto(c.nombre)}</option>`).join('');
            }
        }

        // ==========================================
        // 5. Renderizado de tabla según entidad y rol
        // ==========================================
        function renderTabla() {
            const thead = document.getElementById('table-head');
            const tbody = document.getElementById('table-body');
            const filas = obtenerRegistrosFiltrados();

            if (!filas.length) {
                thead.innerHTML = '';
                tbody.innerHTML = `<tr><td class="py-6 text-center text-blue-200">No hay registros que coincidan con el filtro.</td></tr>`;
                return;
            }

            if (entidadActiva === 'productos') {
                const colAccionesHead = ES_ADMIN ? '<th class="py-2">Acciones</th>' : '';
                thead.innerHTML = `<tr><th class="py-2 pr-4">ID</th><th class="py-2 pr-4">Nombre</th><th class="py-2 pr-4">Categoría</th><th class="py-2 pr-4">Precio</th><th class="py-2 pr-4">Estado</th><th class="py-2 pr-4">Ingreso</th>${colAccionesHead}</tr>`;
                tbody.innerHTML = filas.map(p => {
                    const cat = categoriasCache.find(c => String(c.id_categoria) === String(p.id_categoria));
                    const colAccionesBody = ES_ADMIN
                        ? `<td class="py-3 flex gap-2">
                               <button type="button" onclick='editarItem(${JSON.stringify(p)})' class="cursor-pointer rounded-lg border border-border-custom px-2.5 py-1 text-xs hover:border-brand-hover">Editar</button>
                               <button type="button" onclick="eliminarItem(${Number(p.id_producto)})" class="cursor-pointer rounded-lg bg-red-600/80 px-2.5 py-1 text-xs text-white hover:bg-red-600">Eliminar</button>
                           </td>`
                        : '';
                    return `<tr>
                        <td class="py-3 pr-4">${escaparTexto(p.id_producto)}</td>
                        <td class="py-3 pr-4 font-medium">${escaparTexto(p.nombre)}</td>
                        <td class="py-3 pr-4 text-blue-200">${escaparTexto(cat ? cat.nombre : (p.id_categoria ?? '-'))}</td>
                        <td class="py-3 pr-4">${escaparTexto(p.precio ?? '-')}</td>
                        <td class="py-3 pr-4">${estaActivoRegistro(p) ? 'Activo' : 'Inactivo'}</td>
                        <td class="py-3 pr-4">${escaparTexto(p.fecha_ingreso ?? '-')}</td>
                        ${colAccionesBody}
                    </tr>`;
                }).join('');
            } else if (entidadActiva === 'categorias') {
                const colAccionesHead = ES_ADMIN ? '<th class="py-2">Acciones</th>' : '';
                thead.innerHTML = `<tr><th class="py-2 pr-4">ID</th><th class="py-2 pr-4">Nombre</th><th class="py-2 pr-4">Categoría padre</th><th class="py-2 pr-4">Estado</th>${colAccionesHead}</tr>`;
                tbody.innerHTML = filas.map(c => {
                    const padre = categoriasCache.find(x => String(x.id_categoria) === String(c.id_categoria_padre));
                    const colAccionesBody = ES_ADMIN
                        ? `<td class="py-3 flex gap-2">
                               <button type="button" onclick='editarItem(${JSON.stringify(c)})' class="cursor-pointer rounded-lg border border-border-custom px-2.5 py-1 text-xs hover:border-brand-hover">Editar</button>
                               <button type="button" onclick="eliminarItem(${Number(c.id_categoria)})" class="cursor-pointer rounded-lg bg-red-600/80 px-2.5 py-1 text-xs text-white hover:bg-red-600">Eliminar</button>
                           </td>`
                        : '';
                    return `<tr>
                        <td class="py-3 pr-4">${escaparTexto(c.id_categoria)}</td>
                        <td class="py-3 pr-4 font-medium">${escaparTexto(c.nombre)}</td>
                        <td class="py-3 pr-4 text-blue-200">${escaparTexto(padre ? padre.nombre : (c.id_categoria_padre ?? '-'))}</td>
                        <td class="py-3 pr-4">${estaActivoRegistro(c) ? 'Activo' : 'Inactivo'}</td>
                        ${colAccionesBody}
                    </tr>`;
                }).join('');
            } else if (entidadActiva === 'suscripciones') {
                thead.innerHTML = '<tr><th class="py-2 pr-4">ID</th><th class="py-2 pr-4">Cliente</th><th class="py-2 pr-4">Correo</th><th class="py-2 pr-4">Edad</th><th class="py-2 pr-4">Estado</th><th class="py-2">Inicio / Registro</th></tr>';
                tbody.innerHTML = filas.map(u => {
                    const fecha = u.inicio_contrato ?? u.fecha_registro ?? '-';
                    return `<tr>
                        <td class="py-3 pr-4">${escaparTexto(u.id_usuario ?? u.id)}</td>
                        <td class="py-3 pr-4 font-medium">${escaparTexto(u.nombre)}</td>
                        <td class="py-3 pr-4 text-blue-200">${escaparTexto(u.correo)}</td>
                        <td class="py-3 pr-4">${escaparTexto(u.edad ?? '-')}</td>
                        <td class="py-3 pr-4">${estaActivoRegistro(u) ? 'Activo' : 'Inactivo'}</td>
                        <td class="py-3">${escaparTexto(fecha)}</td>
                    </tr>`;
                }).join('');
            } else {
                thead.innerHTML = '<tr><th class="py-2 pr-4">ID</th><th class="py-2 pr-4">Asesor</th><th class="py-2 pr-4">Correo</th><th class="py-2 pr-4">Edad</th><th class="py-2 pr-4">Estado</th><th class="py-2">Inicio contrato / Registro</th></tr>';
                tbody.innerHTML = filas.map(u => {
                    const fecha = u.inicio_contrato ?? u.fecha_registro ?? '-';
                    return `<tr>
                        <td class="py-3 pr-4">${escaparTexto(u.id_usuario ?? u.id)}</td>
                        <td class="py-3 pr-4 font-medium">${escaparTexto(u.nombre)}</td>
                        <td class="py-3 pr-4 text-blue-200">${escaparTexto(u.correo)}</td>
                        <td class="py-3 pr-4">${escaparTexto(u.edad ?? '-')}</td>
                        <td class="py-3 pr-4">${estaActivoRegistro(u) ? 'Activo' : 'Inactivo'}</td>
                        <td class="py-3">${escaparTexto(fecha)}</td>
                    </tr>`;
                }).join('');
            }
        }

        // ==========================================
        // 6. Operaciones CRUD (restringidas a admin) y carga de datos
        // ==========================================
        window.editarItem = (item) => {
            if (!ES_ADMIN || (entidadActiva !== 'productos' && entidadActiva !== 'categorias')) return;
            const esProd = entidadActiva === 'productos';
            const id = esProd ? item.id_producto : item.id_categoria;

            document.getElementById('item-id').value = id ?? '';
            document.getElementById('campo-nombre').value = item.nombre ?? '';
            document.getElementById('campo-descripcion').value = item.descripcion ?? '';
            document.getElementById('campo-estado').value = estaActivoRegistro(item) ? '1' : '0';

            if (esProd) {
                document.getElementById('campo-categoria').value = item.id_categoria ?? '';
                document.getElementById('campo-precio').value = item.precio ?? '';
                document.getElementById('campo-imagen-prod').value = item.imagen_prod ?? '';
                document.getElementById('campo-fecha-ingreso').value = (item.fecha_ingreso ?? '').slice(0, 10);
                document.getElementById('form-title').textContent = `Editar producto #${id}`;
            } else {
                document.getElementById('campo-categoria-padre').value = item.id_categoria_padre ?? '';
                document.getElementById('campo-imagen-ref').value = item.imagen_referencial ?? '';
                document.getElementById('form-title').textContent = `Editar categoría #${id}`;
            }

            document.getElementById('btn-guardar').textContent = 'Actualizar';
            btnCancelar.classList.remove('hidden');
            crudSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        };

        window.eliminarItem = async (id) => {
            if (!ES_ADMIN || (entidadActiva !== 'productos' && entidadActiva !== 'categorias')) return;
            if (!confirm('¿Eliminar este registro?')) return;

            const { status, data } = await apiRequest(
                entidadActiva,
                'eliminar',
                'DELETE',
                null,
                { id: Number(id) }
            );

            setFeedback(
                data.mensaje || (status === 200 ? 'Eliminado' : 'Error al eliminar'),
                status === 200 && data.ok
            );

            if (status === 200 && data.ok) cargarEntidad();
        };

        // Obtiene los registros de la entidad activa (filtrando por rol en suscripciones y asesores).
        async function cargarEntidad() {
            if (entidadActiva === 'productos' || entidadActiva === 'categorias') {
                await cargarCategoriasSelects();
            }

            const esUsuarioRol = entidadActiva === 'suscripciones' || entidadActiva === 'asesores';
            const recursoConsulta = esUsuarioRol ? 'usuarios' : entidadActiva;
            const rolSolicitado = entidadActiva === 'asesores' ? 'asesor' : 'cliente';
            const params = esUsuarioRol ? { rol: rolSolicitado } : {};

            const { status, data } = await apiRequest(recursoConsulta, 'listar', 'GET', null, params);

            if (status === 200 && data.ok) {
                const lista = Array.isArray(data.data) ? data.data : [];
                registrosActuales = esUsuarioRol
                    ? lista.filter((u) => String(u.rol ?? '').toLowerCase().trim() === rolSolicitado)
                    : lista;
                renderTabla();
            } else {
                registrosActuales = [];
                renderTabla();
                setFeedback(data.mensaje || 'No se pudieron cargar los datos.');
            }
        }

        // ==========================================
        // 7. Eventos de UI e inicialización
        // ==========================================
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!ES_ADMIN || (entidadActiva !== 'productos' && entidadActiva !== 'categorias')) return;

            const id = document.getElementById('item-id').value.trim();
            const esActualizacion = Boolean(id);
            const accion = esActualizacion ? 'actualizar' : 'crear';
            const metodo = esActualizacion ? 'PATCH' : 'POST';
            const params = esActualizacion ? { id: Number(id) } : {};

            const payload = {
                nombre: document.getElementById('campo-nombre').value.trim(),
                descripcion: document.getElementById('campo-descripcion').value.trim(),
                estado: Number(document.getElementById('campo-estado').value),
            };

            if (entidadActiva === 'productos') {
                payload.id_categoria = Number(document.getElementById('campo-categoria').value);
                payload.precio = Number(document.getElementById('campo-precio').value);
                payload.imagen_prod = document.getElementById('campo-imagen-prod').value.trim();
                const fecha = document.getElementById('campo-fecha-ingreso').value;
                if (fecha) payload.fecha_ingreso = fecha;
            } else {
                const padreVal = document.getElementById('campo-categoria-padre').value;
                payload.id_categoria_padre = padreVal ? Number(padreVal) : null;
                payload.imagen_referencial = document.getElementById('campo-imagen-ref').value.trim();
            }

            const { status, data } = await apiRequest(entidadActiva, accion, metodo, payload, params);
            const ok = (status === 200 || status === 201) && data.ok;
            setFeedback(data.mensaje || (ok ? 'Guardado correctamente' : 'Error al guardar'), ok);

            if (ok) {
                sincronizarVistaPorEntidad();
                cargarEntidad();
            }
        });

        buscarInput.addEventListener('input', renderTabla);
        filtroEstado.addEventListener('change', renderTabla);

        btnCancelar.addEventListener('click', () => {
            sincronizarVistaPorEntidad();
            feedback.textContent = '';
        });

        document.getElementById('btn-limpiar').addEventListener('click', sincronizarVistaPorEntidad);

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                entidadActiva = tab.dataset.entity;
                buscarInput.value = '';
                filtroEstado.value = 'todos';
                feedback.textContent = '';

                tabs.forEach((t) => {
                    const activa = t === tab;
                    t.classList.toggle('bg-brand-primary', activa);
                    t.classList.toggle('text-white', activa);
                    t.classList.toggle('text-blue-200', !activa);
                });

                sincronizarVistaPorEntidad();
                cargarEntidad();
            });
        });

        sincronizarVistaPorEntidad();
        cargarEntidad();
    </script>
</body>
</html>
