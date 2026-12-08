<?php
$estaLogueado = Autenticacion::logueado();
$usuarioData  = $_SESSION['loggedIn'] ?? null;

$sLogin   = Secciones::buscar($secciones, 'login');
$sSignup  = Secciones::buscar($secciones, 'signup');
$sAlquil  = Secciones::buscar($secciones, 'mis_alquileres');
$sCerrar = Secciones::buscar($secciones, 'logout');
?>

<nav class="nav-bar relative z-40  bg-white/90 backdrop-blur-md border border-slate-200 px-4 py-3 flex flex-wrap items-center justify-between transition-all">

    <h1 class="sr-only">Da Vinci x dia</h1>

    <a href="index.php?p=inicio" class="flex items-center gap-2 hover:opacity-90 transition-opacity">
        <img src="assets/imagenes/logo-davinci-alquiler.webp" alt="Logo Davinci Alquiler" class="h-8 w-auto object-contain">
    </a>

    <div class="flex items-center gap-2 md:hidden">
        <button
            type="button"
            class="btn-abrir-carrito relative p-2 text-slate-600 hover:text-pink-600 focus:outline-none"
            aria-label="Abrir carrito">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <?php if (class_exists('Carrito') && Carrito::cantidad_total() > 0): ?>
                <span class="absolute -top-0.5 -right-0.5 bg-pink-600 text-white text-[10px] font-bold min-w-4 h-4 px-1 rounded-full flex items-center justify-center">
                    <?= Carrito::cantidad_total(); ?>
                </span>
            <?php endif; ?>
        </button>
        <button id="menu-btn" class="p-2 text-slate-600 hover:text-slate-900 focus:outline-none" aria-label="Abrir menú">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-6 h-6">
                <path d="M4 5h16" />
                <path d="M4 12h16" />
                <path d="M4 19h16" />
            </svg>
        </button>
    </div>

    <ul id="menu" class="hidden w-full md:flex md:w-auto items-center gap-2 md:gap-3 font-medium md:text-[15px] text-sm mt-3 md:mt-0 flex-col md:flex-row">

        <?php foreach ($secciones as $value): ?>
            <?php
            if ($value->getInMenu() && !$value->getMiCuenta()):
                $esActivo = ($seccion === $value->getVinculo());
            ?>
                <li class="w-full md:w-auto text-center">
                    <a class="px-3 py-2 block transition-all rounded-lg <?= $esActivo ? 'text-pink-600 font-bold' : 'text-slate-600 hover:bg-slate-100' ?>" href="?p=<?= $value->getVinculo(); ?>">
                        <?= $value->getTexto(); ?>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>

        <li class="hidden md:block text-slate-300">|</li>

        <?php if ($estaLogueado && $usuarioData): ?>
            <li class="relative z-20 w-full md:w-auto text-center">

                <button
                    type="button"
                    id="userMenuBtn"
                    class="flex items-center justify-center gap-2 px-3 py-2 text-slate-700 hover:text-pink-600 font-bold transition-colors w-full md:w-auto rounded-lg hover:bg-slate-100 cursor-pointer">
                    <div class="w-7 h-7 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>

                    <span><?= ($usuarioData['nombre']); ?></span>

                    <svg id="userMenuArrow" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div
                    id="userMenuDropdown"
                    class="hidden w-full mt-2 bg-slate-50 border border-slate-200 rounded-xl shadow-none p-2 text-center z-50 space-y-1 md:absolute md:right-0 md:top-full md:mt-2 md:w-52 md:bg-white md:rounded-2xl md:shadow-xl md:text-left">
                    <div class="px-3 py-2 border-b border-slate-100 text-[11px] text-slate-400 font-normal">
                        Sesión iniciada como<br>
                        <strong class="text-xs text-slate-700 font-bold truncate block"><?= ($usuarioData['email']); ?></strong>
                    </div>
                    <a
                        href="?p=<?= $sAlquil->getVinculo(); ?>"
                        class="flex items-center justify-center md:justify-start gap-2.5 px-3 py-2 text-xs text-slate-700 hover:bg-pink-50 hover:text-pink-600 rounded-xl transition-colors font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-pink-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002-2h2a2 2 0 002 2" />
                        </svg>
                        <?= $sAlquil->getTexto(); ?>
                    </a>
                    <a
                        href="actions/logout_acc.php"
                        class="flex items-center justify-center md:justify-start gap-2.5 px-3 py-2 text-xs text-red-600 hover:bg-red-50 rounded-xl transition-colors font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <?= $sCerrar->getTexto(); ?>
                    </a>
                </div>
            </li>
        <?php else: ?>

            <li class="w-full md:w-auto text-center">
                <a href="?p=<?= $sLogin->getVinculo(); ?>" class="px-3 py-2 block text-slate-600 hover:text-pink-600 font-medium transition-colors">
                    <?= $sLogin->getTexto(); ?>
                </a>
            </li>
            <li class="w-full md:w-auto text-center">
                <a href="?p=<?= $sSignup->getVinculo(); ?>" class="px-3.5 py-1.5 block bg-pink-600 hover:bg-pink-700 text-white font-bold rounded-full text-xs transition-colors shadow-sm">
                    <?= $sSignup->getTexto(); ?>
                </a>
            </li>
        <?php endif; ?>

        <li class="hidden md:block w-full md:w-auto text-center">
            <button
                type="button"
                class="btn-abrir-carrito px-3 py-2 transition-all flex items-center justify-center gap-1.5 w-full md:w-auto cursor-pointer rounded-lg text-slate-700 hover:bg-slate-100 font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span class="hidden md:inline">Carrito</span>

                <span id="carritoIcono"
                    class="bg-pink-600 text-white text-[11px] font-bold px-2 py-0.5 rounded-full <?= Carrito::cantidad_total() > 0 ? '' : 'hidden' ?>">
                    <?= Carrito::cantidad_total(); ?>
                </span>
            </button>
        </li>

    </ul>
</nav>

<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('menu');
    btn?.addEventListener('click', () => menu.classList.toggle('hidden'));

    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('userMenuBtn');
        const dropdown = document.getElementById('userMenuDropdown');
        const arrow = document.getElementById('userMenuArrow');

        if (btn && dropdown) {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const estaOculto = dropdown.classList.contains('hidden');

                if (estaOculto) {
                    dropdown.classList.remove('hidden');
                    arrow?.classList.add('rotate-180');
                } else {
                    dropdown.classList.add('hidden');
                    arrow?.classList.remove('rotate-180');
                }
            });

            dropdown.addEventListener('click', (e) => {
                e.stopPropagation();
            });
            document.addEventListener('click', () => {
                dropdown.classList.add('hidden');
                arrow?.classList.remove('rotate-180');
            });
        }
    });
</script>