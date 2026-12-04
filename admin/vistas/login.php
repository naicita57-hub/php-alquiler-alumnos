<?php
$input = "w-full bg-white/50 border border-slate-300 text-slate-700 text-sm rounded-xl p-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all";
$label = "text-[11px] font-bold uppercase tracking-wider text-slate-600";
?>
<section class="max-w-md mx-auto py-10">
    <?= Alerta::get_alertas(); ?>

    <form action="actions/login_acc.php" method="POST"
        class="bg-white rounded-3xl p-6 md:p-8 border border-slate-200 shadow-sm flex flex-col gap-5">

        <h2 class="text-xl font-bold text-slate-800 border-b border-slate-200 pb-3">Acceso administración</h2>

        <div class="flex flex-col gap-1.5">
            <label for="email" class="<?= $label ?>">Email</label>
            <input type="email" id="email" name="email" required class="<?= $input ?>">
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="password" class="<?= $label ?>">Contraseña</label>
            <input type="password" id="password" name="password" required class="<?= $input ?>">
        </div>

        <button type="submit" class="bg-indigo-600 text-white font-semibold px-4 py-3 rounded-xl hover:bg-indigo-700 transition">
            Ingresar
        </button>
    </form>
</section>