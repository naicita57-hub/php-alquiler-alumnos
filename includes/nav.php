
<nav class="nav-bar relative z-10 bg-white/90 backdrop-blur-md border border-slate-200 px-4 py-3 flex flex-wrap items-center justify-between transition-all">

    <h1 class="sr-only">Da Vinci x dia</h1>

    <a href="index.php?p=inicio" class="flex items-center gap-2 hover:opacity-90 transition-opacity">
        <img src="assets/imagenes/logo-davinci-alquiler.webp" alt="Logo Davinci Alquiler" class="h-8 w-auto object-contain">
    </a>

    
    <button id="menu-btn" class="md:hidden p-2 text-slate-600 hover:text-slate-900 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6 lucide lucide-menu preview-icon">
            <path d="M4 5h16" />
            <path d="M4 12h16" />
            <path d="M4 19h16" />
        </svg>
    </button>

    
    <ul id="menu" class="hidden w-full md:flex md:w-auto items-center gap-2 md:gap-3 font-medium md:text-[16px] text-sm mt-0 md:mt-0 flex-col md:flex-row">
        <?php
        foreach ($secciones as $value) {
            if ($value->getInMenu()) {
                $esCarrito = ($value->getVinculo() === 'carrito');
                $esActivo  = ($seccion === $value->getVinculo());
        ?>
                <li class="w-full md:w-auto mt-3 md:mt-0 text-center">
                    <?php if ($esCarrito): ?>
                        <!-- drawer -->
                        <button 
                            type="button" 
                            class="btn-abrir-carrito px-4 py-2 transition-all flex items-center justify-center gap-1.5 w-full md:w-auto cursor-pointer rounded-lg <?= $esActivo ? 'text-pink-600 font-bold' : 'text-slate-600 hover:bg-slate-100' ?>"
                        >
                            <span><?= $value->getTexto(); ?></span>
                            
                            <!-- cant carritos agregados -->
                            <?php if (class_exists('Carrito') && Carrito::cantidad_total() > 0): ?>
                                <span class="bg-pink-600 text-white text-[11px] font-bold px-2 py-0.5 rounded-full">
                                    <?= Carrito::cantidad_total(); ?>
                                </span>
                            <?php endif; ?>
                        </button>
                    <?php else: ?>
                      
                        <a class="px-4 py-2 block transition-all rounded-lg <?= $esActivo ? 'text-pink-600 font-bold' : 'text-slate-600 hover:bg-slate-100' ?>" href="?p=<?= $value->getVinculo(); ?>">
                            <?= $value->getTexto(); ?>
                        </a>
                    <?php endif; ?>
                </li>
        <?php
            }
        }
        ?>
    </ul>

</nav>


<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('menu');
    btn?.addEventListener('click', () => menu.classList.toggle('hidden'));
</script>