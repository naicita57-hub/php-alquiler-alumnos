

<nav aria-label="Navegación principal" class="nav-bar relative z-10 bg-white/90 backdrop-blur-md border border-slate-200 px-4 py-3 flex flex-wrap items-center justify-between transition-all">
    <h1 class="sr-only">Da Vinci x dia Admin</h1>
   
    <a href="index.php?p=inicio" class="flex items-center gap-2 hover:opacity-90 transition-opacity">
        <img src="../assets/imagenes/logo-davinci-alquiler.webp" alt="Logo Davinci Alquiler" class="h-8 w-auto object-contain">
    </a>

    <!-- btn hamburgyesa-->
    <button type="button" id="menu-btn" aria-label="Abrir menú" class="md:hidden p-2 text-slate-600 hover:text-slate-900 focus:outline-none">
       <i class="fa-solid fa-bars text-2xl" aria-hidden="true"></i>
    </button>


    <ul id="menu" class="hidden w-full md:flex md:w-auto items-center gap-2 md:gap-3 font-medium  md:text-[16px] text-sm mt-0 md:mt-0 flex-col md:flex-row">
        <?php
        foreach ($secciones as $value) {
            if ($value->getInMenu()) {
        ?>
                <li class="w-full md:w-auto mt-3 text-center">
                    <a class="px-4 py-2  transition-all <?= ($seccion === $value->getVinculo()) ? 'text-pink-600 font-bold' : 'text-slate-600 hover:bg-slate-100' ?>" href="?p=<?= $value->getVinculo(); ?>"><?= $value->getTexto(); ?></a>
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