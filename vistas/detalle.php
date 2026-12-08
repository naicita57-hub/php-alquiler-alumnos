<?php
require_once "functions/autoload.php";


$id = $_GET['id'] ?? null;
$producto = $id ? Producto::get_x_id((int)$id) : null;
$fechaRetiroFiltro     = $_GET['fecha_retiro'] ?? $_GET['retiro'] ?? null;
$fechaDevolucionFiltro = $_GET['fecha_devolucion'] ?? $_GET['devolucion'] ?? null;
$fechaRetiroInicial = $fechaRetiroFiltro ?: date('Y-m-d');
$fechaDevolucionInicial = $fechaDevolucionFiltro ?: '';

$tieneFechasFiltradas  = !empty($fechaRetiroFiltro) && !empty($fechaDevolucionFiltro);

?>

<div class="container mx-auto px-4 py-6 max-w-5xl">

    <div class="formas-coloridas">
        <div class="forma-luz luz-roja"></div>
        <div class="forma-luz luz-verde"></div>
        <div class="forma-luz luz-azul"></div>
    </div>

    <a href="index.php?p=productos"
        class="hidden sm:inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-indigo-600 bg-white/70 backdrop-blur-md px-4 py-2 rounded-xl border border-slate-200/80 shadow-sm transition-all mb-6">
        <i class="fa-solid fa-arrow-left text-sm" aria-hidden="true"></i> Volver al catálogo
    </a>

    <?php if ($producto != null): ?>
        <article>
            <div class="bg-white/80 backdrop-blur-md rounded-3xl p-6 md:p-8 border border-slate-200/80 shadow-md grid grid-cols-1 md:grid-cols-2 gap-8 items-center relative">
                <div class="sm:hidden w-12 h-1.5 bg-slate-200 rounded-full mx-auto -mt-2 mb-2"></div>
                <div class="w-full aspect-square  rounded-2xl overflow-hidden border border-slate-100 p-6 flex items-center justify-center">
                    <img src="assets/imagenes/<?= $producto->getImagen(); ?>"
                        alt="<?= $producto->getNombre(); ?>"
                        class="w-full h-full object-contain hover:scale-105 transition-transform duration-300">
                </div>
                <div class="flex flex-col justify-between h-full space-y-6">
                    <div>
                        <?php foreach ($producto->getCategoria() as $categoria): ?>
                            <a href="index.php?p=productos&filtro=<?= $categoria['id']; ?>"
                                class="text-xs font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full inline-block">
                                <?= ($categoria['nombre']); ?>
                            </a>
                        <?php endforeach; ?>

                        <h2 class="text-2xl md:text-3xl font-extrabold text-slate-800 mt-3 leading-tight">
                            <?= $producto->getNombre(); ?>
                        </h2>

                        <p class="text-slate-600 text-sm md:text-base leading-relaxed mt-4">
                            <?= $producto->getDescripcion(); ?>
                        </p>
                    </div>

                    <div class="pt-6 border-t border-slate-200/80 space-y-5">

                        <div class="flex items-baseline gap-2">
                            <span class="text-xs text-slate-500 font-medium">
                                Precio por día:
                            </span>
                            <div class="flex flex-col">
                                <span class="text-sm text-slate-400">
                                    $<?= number_format($producto->getSinIva(), 2, ',', '.'); ?> sin IVA
                                </span>
                                <div>
                                    <span class="text-3xl font-black text-indigo-600">
                                        $<?= number_format($producto->getPrecio(), 0, ',', '.'); ?>
                                    </span>
                                    <span class="text-xs font-normal text-slate-500">/día</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3 text-xs font-semibold">

                            <div class="bg-slate-100 px-3 py-1.5 rounded-xl text-slate-700 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full <?= $producto->getStock() > 2 ? 'bg-emerald-500' : 'bg-rose-500' ?>"></span>
                                <span>Stock: <strong><?= $producto->getStock(); ?> unidades</strong></span>
                            </div>

                            <div class="bg-slate-100 px-3 py-1.5 rounded-xl text-slate-700">
                                <span>Ingreso: <strong><?= $producto->getFechaIngreso(); ?></strong></span>
                            </div>
                        </div>

                        <div class="pt-2">

<button 
    type="button" 
    id="btnAbrirDisponibilidad"
    class="w-full inline-flex items-center justify-center gap-2.5 bg-pink-600 hover:bg-pink-800 active:scale-[0.99] text-white font-bold text-sm px-6 py-4 rounded-2xl shadow-lg transition-all cursor-pointer"
>
    <i class="fa-solid fa-calendar-days text-xl text-white" aria-hidden="true"></i>
    <span>Consultar disponibilidad</span>
</button>
<?php if ($tieneFechasFiltradas): ?>
    <form action="actions/add_item_acc.php" method="POST" class="mt-3">
        <input type="hidden" name="id_producto" value="<?= $producto->getId(); ?>">
        <input type="hidden" name="cantidad" value="1">
        <input type="hidden" name="fecha_retiro" value="<?= htmlspecialchars($fechaRetiroFiltro); ?>">
        <input type="hidden" name="fecha_devolucion" value="<?= htmlspecialchars($fechaDevolucionFiltro); ?>">
        
        <button 
            type="submit" 
            class="w-full inline-flex items-center justify-center gap-2.5 border-2 border-pink-600 bg-transparent text-pink-600 hover:bg-pink-600 hover:text-white active:scale-[0.99] font-bold text-sm px-6 py-3.5 rounded-2xl shadow-sm transition-all cursor-pointer"
        >
            <i class="fa-solid fa-cart-plus text-xl" aria-hidden="true"></i>
            <span>Agregar al Carrito (<?= date('d/m', strtotime($fechaRetiroFiltro)); ?> al <?= date('d/m', strtotime($fechaDevolucionFiltro)); ?>)</span>
        </button>
    </form>
<?php endif; ?>

<!-- 2. Modal calendario -->
<div 
    id="modalDisponibilidad" 
    role="dialog"
    aria-modal="true"
    aria-labelledby="titulo-modal-disponibilidad"
    aria-hidden="true"
    inert
    class="fixed inset-x-0 top-14 bottom-0 backdrop-blur-sm z-50 flex items-start justify-center p-2 sm:p-4 opacity-0 pointer-events-none transition-opacity duration-300">
    <div 
        id="modalContenido"
        class="bg-white w-full rounded-t-[2.5rem] sm:rounded-3xl max-w-full sm:max-w-lg p-5 sm:p-6 shadow-2xl space-y-5 sm:space-y-6 relative transform scale-95 transition-transform duration-300 max-h-[calc(100vh-5.5rem)] overflow-y-auto"
    >
        
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 id="titulo-modal-disponibilidad" class="text-base font-bold text-slate-900">Seleccioná tu período</h3>
                <p class="text-xs text-slate-400 mt-0.5">1er clic: Retiro | 2do clic: Devolución</p>
            </div>
            <button type="button" id="btnCerrarModal" aria-label="Cerrar disponibilidad" class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200 flex items-center justify-center font-bold text-sm">
                <i class="fa-solid fa-xmark text-base" aria-hidden="true"></i>
            </button>
        </div>

        <div class="grid grid-cols-2 gap-3 bg-slate-50 p-3 rounded-2xl border border-slate-100">
            <div>
                <label for="calFechaRetiro" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Retiro</label>
                <input type="date" id="calFechaRetiro" min="<?= date('Y-m-d'); ?>" value="<?= htmlspecialchars($fechaRetiroInicial, ENT_QUOTES, 'UTF-8'); ?>" class="w-full bg-white border border-slate-200 rounded-xl px-2.5 py-1.5 text-xs font-semibold text-slate-800 outline-none">
            </div>
            <div>
                <label for="calFechaDevolucion" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Devolución</label>
                <input type="date" id="calFechaDevolucion" min="<?= date('Y-m-d'); ?>" value="<?= htmlspecialchars($fechaDevolucionInicial, ENT_QUOTES, 'UTF-8'); ?>" class="w-full bg-white border border-slate-200 rounded-xl px-2.5 py-1.5 text-xs font-semibold text-slate-800 outline-none">
            </div>
        </div>

        <div class="flex items-center justify-around text-[11px] font-semibold text-slate-500 pt-1 border-t border-slate-100">
            <span class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Disponible
            </span>
            <span class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Agotado
            </span>
            <span class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-slate-900"></span> Tu Selección
            </span>
        </div>

        <div class="grid grid-cols-7 text-center text-[10px] font-bold text-slate-400 uppercase tracking-wider">
            <span>Dom</span><span>Lun</span><span>Mar</span><span>Mié</span><span>Jue</span><span>Vie</span><span>Sáb</span>
        </div>

        <div id="grillaCalendario" class="grid grid-cols-7 gap-1.5 text-center">
            <!-- Se dibuja por JS con interacción de 2 clics -->
        </div>

        <!-- Alerta de Estado del Rango -->
        <div id="alertaDisponibilidad" class="p-3.5 rounded-2xl text-xs font-semibold transition-all bg-emerald-50 text-emerald-800 border border-emerald-200 text-center">
            Cargando fechas disponibles...
        </div>

    
        <form class="form-agregar-carrito" action="actions/add_item_acc.php" method="post">
            <input type="hidden" name="id_producto" value="<?= $producto->getId(); ?>">
            <input type="hidden" name="cantidad" value="1">
            <input type="hidden" name="fecha_retiro" id="fechaRetiroCarrito">
            <input type="hidden" name="fecha_devolucion" id="fechaDevolucionCarrito">
            <button type="submit" id="btnConfirmarAgregar" class="w-full bg-pink-600 hover:bg-pink-700 text-white font-bold py-3.5 rounded-2xl text-xs transition-all shadow-md cursor-pointer">
                Confirmar
            </button>
        </form>

    </div>
</div>

                </div>
            </div>
        </article>
    <?php else: ?>
        <div class="bg-white/80 backdrop-blur-md rounded-3xl p-8 border border-slate-200/80 shadow-md text-center max-w-lg mx-auto py-12 space-y-4">
            <i class="fa-solid fa-triangle-exclamation block h-20 text-5xl leading-[5rem] text-amber-500" aria-hidden="true"></i>
            <h2 class="text-2xl font-extrabold text-slate-800">Producto no encontrado</h2>
            <p class="text-slate-600 text-sm">El equipo que estás buscando no existe o fue retirado del catálogo.</p>
            <a href="index.php?p=productos"
                class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-6 py-3 rounded-xl transition-colors shadow-sm">
                Ver todos los productos
            </a>
        </div>
    <?php endif; ?>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal           = document.getElementById('modalDisponibilidad');
    if (modal) document.body.appendChild(modal);
    const btnAbrir        = document.getElementById('btnAbrirDisponibilidad');
    const btnCerrar       = document.getElementById('btnCerrarModal');
    const inputRetiro     = document.getElementById('calFechaRetiro');
    const inputDevolucion = document.getElementById('calFechaDevolucion');
    const grilla          = document.getElementById('grillaCalendario');
    const alerta          = document.getElementById('alertaDisponibilidad');
    const btnConfirmar    = document.getElementById('btnConfirmarAgregar');
    const formAgregar     = document.querySelector('.form-agregar-carrito');
    const fechaRetiroCarrito = document.getElementById('fechaRetiroCarrito');
    const fechaDevolucionCarrito = document.getElementById('fechaDevolucionCarrito');
    const idProducto      = <?= (int)$producto->getId(); ?>;

    let datosDias        = {};
    let fechaInicioSel   = inputRetiro.value;
    let fechaFinSel      = inputDevolucion.value;
    let pasoSeleccion    = 0; // 0: Listo para 1er clic (Inicio), 1: Esperando 2do clic (Fin)
    const cerrarModal = () => {
        modal?.classList.add('opacity-0', 'pointer-events-none');
        modal?.setAttribute('inert', '');
        modal?.setAttribute('aria-hidden', 'true');
    };

    formAgregar?.addEventListener('submit', () => {
        fechaRetiroCarrito.value = inputRetiro.value;
        fechaDevolucionCarrito.value = inputDevolucion.value;
    });

    // Modal Visibility
    btnAbrir?.addEventListener('click', () => {
        modal?.classList.remove('opacity-0', 'pointer-events-none');
        modal?.removeAttribute('inert');
        modal?.setAttribute('aria-hidden', 'false');
        cargarCalendario();
    });
    btnCerrar?.addEventListener('click', cerrarModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) cerrarModal(); });

    // Fetch Backend Data & Render
    async function cargarCalendario() {
        try {
            const res  = await fetch(`actions/check_disponibilidad.php?id_producto=${idProducto}`);
            const data = await res.json();
            if (data.success) {
                datosDias = data.dias;
                renderizarGrilla();
                validarRangoSeleccionado();
            }
        } catch(e) { console.error(e); }
    }

    // Render Grid Days
    function renderizarGrilla() {
        grilla.innerHTML = '';
        const hoy = new Date();
        const primerDiaSemana = new Date(hoy.getFullYear(), hoy.getMonth(), 1).getDay();

        // Relleno inicial de la semana (días vacíos previos)
        for (let i = 0; i < primerDiaSemana; i++) {
            const v = document.createElement('div');
            grilla.appendChild(v);
        }

        // Renderizar los próximos 30 días
        Object.keys(datosDias).forEach(fechaStr => {
            const info   = datosDias[fechaStr];
            const dObj   = new Date(fechaStr + 'T00:00:00');
            const numDia = dObj.getDate();

            const cell = document.createElement('button');
            cell.type  = 'button';

            const esInicio  = fechaStr === fechaInicioSel;
            const esFin     = fechaStr === fechaFinSel;
            const esEnRango = fechaInicioSel && fechaFinSel && fechaStr > fechaInicioSel && fechaStr < fechaFinSel;

            // Clases según estado
            let cls = "p-2 rounded-xl text-xs font-bold border transition-all relative flex flex-col items-center justify-center h-10 ";

            if (info.agotado) {
                cls += "bg-rose-50 border-rose-200 text-rose-400 cursor-not-allowed opacity-60 ";
            } else if (esInicio || esFin) {
                cls += "bg-slate-900 border-slate-900 text-white shadow-md scale-105 z-10 ";
            } else if (esEnRango) {
                cls += "bg-pink-100 border-pink-200 text-pink-900 font-extrabold ";
            } else {
                cls += "bg-emerald-50/80 border-emerald-200 text-emerald-800 hover:bg-emerald-200 cursor-pointer ";
            }

            cell.className = cls;
            cell.innerHTML = `<span>${numDia}</span>`;

            // Lógica de Clics (Range Picker)
            if (!info.agotado) {
                cell.addEventListener('click', () => manejarClicDia(fechaStr));
            }

            grilla.appendChild(cell);
        });
    }

    // Lógica interactiva de Selección en 2 Clics
    function manejarClicDia(fechaStr) {
        if (pasoSeleccion === 0 || fechaStr < fechaInicioSel) {
            // 1er Clic: Selecciona Inicio (Retiro)
            fechaInicioSel = fechaStr;
            fechaFinSel    = '';
            pasoSeleccion  = 1;
        } else {
            // 2do Clic: Selecciona Fin (Devolución)
            fechaFinSel   = fechaStr;
            pasoSeleccion = 0;
        }

        // Actualizar inputs visibles
        inputRetiro.value     = fechaInicioSel;
        inputDevolucion.value = fechaFinSel || fechaInicioSel;
        
        renderizarGrilla();
        validarRangoSeleccionado();
    }

    // Validar el rango completo seleccionado
    async function validarRangoSeleccionado() {
        const r = inputRetiro.value;
        const d = inputDevolucion.value;

        if (!r || !d || d < r) {
            alerta.className = "p-3.5 rounded-2xl text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 text-center";
            alerta.textContent = " Por favor elegí la fecha de devolución en el calendario.";
            btnConfirmar.disabled = true;
            btnConfirmar.classList.add('opacity-50', 'cursor-not-allowed');
            return;
        }

        // Verificar si hay algún día agotado dentro del rango seleccionado
        let hayAgotadoEnRango = false;
        Object.keys(datosDias).forEach(f => {
            if (f >= r && f <= d && datosDias[f].agotado) {
                hayAgotadoEnRango = true;
            }
        });

        if (hayAgotadoEnRango) {
            alerta.className = "p-3.5 rounded-2xl text-xs font-semibold bg-rose-50 text-rose-800 border border-rose-200 text-center";
            alerta.textContent = " Tu selección incluye días sin stock disponible.";
            btnConfirmar.disabled = true;
            btnConfirmar.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            // Consultar total final al backend
            const res  = await fetch(`actions/check_disponibilidad.php?id_producto=${idProducto}&fecha_retiro=${r}&fecha_devolucion=${d}`);
            const data = await res.json();
            
            if (data.success && data.rango?.disponibles > 0) {
                alerta.className = "p-3.5 rounded-2xl text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 text-center";
                alerta.innerHTML = `Rango disponible. Unidades libres: <strong>${data.rango.disponibles}</strong>`;
                btnConfirmar.disabled = false;
                btnConfirmar.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }
    }

    inputRetiro?.addEventListener('change', () => { fechaInicioSel = inputRetiro.value; renderizarGrilla(); validarRangoSeleccionado(); });
    inputDevolucion?.addEventListener('change', () => { fechaFinSel = inputDevolucion.value; renderizarGrilla(); validarRangoSeleccionado(); });
});
</script>
