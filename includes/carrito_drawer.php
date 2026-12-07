<div id="carritoBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 opacity-0 pointer-events-none transition-opacity duration-300"></div>

<!-- Drawer -->
<aside id="carritoDrawer" class="fixed top-0 right-0 w-full max-w-md h-full bg-white z-50 shadow-2xl transform translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
        <h3 class="text-lg font-bold text-slate-800">Tu Carrito de Alquiler</h3>
        <button type="button" id="btnCerrarCarrito" class="p-2 text-slate-400 hover:text-slate-600 rounded-full cursor-pointer">✕</button>
    </div>

    <!-- Contenedor  -->
    <div id="contenedorCarrito" class="flex-1 overflow-y-auto p-5">
        <?php include "includes/carrito_contenido.php"; ?>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const drawer = document.getElementById('carritoDrawer');
        const backdrop = document.getElementById('carritoBackdrop');
        const btnCerrar = document.getElementById('btnCerrarCarrito');
        const contenedor = document.getElementById('contenedorCarrito');

        // 1. Abrir / Cerrar Drawer
        const abrir = () => {
            backdrop?.classList.replace('opacity-0', 'opacity-100');
            backdrop?.classList.remove('pointer-events-none');
            drawer?.classList.replace('translate-x-full', 'translate-x-0');
        };
        const cerrar = () => {
            backdrop?.classList.replace('opacity-100', 'opacity-0');
            backdrop?.classList.add('pointer-events-none');
            drawer?.classList.replace('translate-x-0', 'translate-x-full');
        };

        document.querySelectorAll('.btn-abrir-carrito').forEach(b => b.addEventListener('click', (e) => {
            e.preventDefault();
            abrir();
        }));
        btnCerrar?.addEventListener('click', cerrar);
        backdrop?.addEventListener('click', cerrar);

        // Abrir el carrito si la URL trae ?open_cart=1 (y limpiar el parámetro)
        const params = new URLSearchParams(location.search);
        if (params.has('open_cart')) {
            abrir();
            params.delete('open_cart');
            history.replaceState(null, '', location.pathname + (params.toString() ? '?' + params : ''));
        }

        const actualizarIcono = (cantidad) => {
            const icono = document.getElementById('carritoIcono');
            if (!icono || cantidad === null) return;
            icono.textContent = cantidad;
            icono.classList.toggle('hidden', Number(cantidad) <= 0);
        };

        const refrescarCarrito = async () => {
            const res = await fetch('actions/render_carrito.php');
            contenedor.innerHTML = await res.text();
            actualizarIcono(res.headers.get('carrito-icono-cantidad'));
        };

        // 3. Interceptar envíos de formularios del carrito y de "Agregar al carrito"
        document.addEventListener('submit', async (e) => {
            // Detecta si se envió el form de agregar desde detalle o cualquier form del drawer
            if (e.target.matches('.form-agregar-carrito, .form-carrito-ajax')) {
                e.preventDefault();

                // Determinar a qué action enviar (soporta formaction de botones como Quitar)
                const formAction = e.submitter?.getAttribute('formaction') || e.target.action;
                const formData = new FormData(e.target);
                if (e.submitter?.name) formData.append(e.submitter.name, e.submitter.value);

                // Enviar a PHP en segundo plano
                await fetch(formAction, {
                    method: 'POST',
                    body: formData
                });

                // Refrescar el HTML interno y desplegar
                await refrescarCarrito();
                abrir();
            }
        });
    });
</script>