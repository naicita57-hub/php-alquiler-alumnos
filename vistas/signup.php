<?php
$input = "w-full bg-white/50 border border-slate-300 text-slate-700 text-sm rounded-xl p-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all";
$label = "text-[11px] font-bold uppercase tracking-wider text-slate-600";
?>
<div class="bg-formas-container py-10 container-pad">
    <div class="formas-coloridas">
        <div class="forma-luz luz-roja"></div>
        <div class="forma-luz luz-verde"></div>
        <div class="forma-luz luz-azul"></div>
    </div>

    <section class="relative z-10 max-w-md mx-auto">
        <?= Alerta::get_alertas(); ?>

        <form action="actions/signup_acc.php" method="POST"
            class="bg-white/80 backdrop-blur-md rounded-3xl p-6 md:p-8 border border-slate-200/80 shadow-sm flex flex-col gap-5">

            <h2 class="text-xl font-bold text-slate-800 border-b border-slate-200/80 pb-3">Crear cuenta</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="flex flex-col gap-1.5">
                    <label for="nombre" class="<?= $label ?>">Nombre</label>
                    <input type="text" id="nombre" name="nombre" required class="<?= $input ?>">
                </div>
                <div class="flex flex-col gap-1.5">
                    <label for="apellido" class="<?= $label ?>">Apellido</label>
                    <input type="text" id="apellido" name="apellido" required class="<?= $input ?>">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="<?= $label ?>">Email</label>
                <input type="email" id="email" name="email" required class="<?= $input ?>">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="<?= $label ?>">Contraseña</label>
                <input type="password" id="password" name="password" minlength="6" required class="<?= $input ?>">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password2" class="<?= $label ?>">Repetir contraseña</label>
                <input type="password" id="password2" name="password2" minlength="6" required class="<?= $input ?>">
            </div>

            <button type="submit" class="bg-indigo-600 text-white font-semibold px-4 py-3 rounded-xl hover:bg-indigo-700 transition">
                Registrarme
            </button>

            <p class="text-sm text-slate-500 text-center">
                ¿Ya tenés cuenta? <a href="?p=login" class="text-indigo-600 font-semibold">Iniciá sesión</a>
            </p>
        </form>
    </section>
</div>