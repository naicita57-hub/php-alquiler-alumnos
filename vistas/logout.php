<div class="bg-formas-container py-10 container-pad">
    <div class="formas-coloridas">
        <div class="forma-luz luz-roja"></div>
        <div class="forma-luz luz-verde"></div>
        <div class="forma-luz luz-azul"></div>
    </div>

    <section class="relative z-10 max-w-md mx-auto">
        <form action="actions/logout_acc.php" method="POST"
            class="bg-white/80 backdrop-blur-md rounded-3xl p-6 md:p-8 border border-slate-200/80 shadow-sm flex flex-col gap-5 text-center">

            <h2 class="text-xl font-bold text-slate-800">Cerrar sesión</h2>
            <p class="text-slate-500 text-sm">
                Estás conectado como
                <strong><?= htmlspecialchars($_SESSION['loggedIn']['email'] ?? ''); ?></strong>.
                ¿Querés cerrar sesión?
            </p>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-indigo-600 text-white font-semibold px-4 py-3 rounded-xl hover:bg-indigo-700 transition">
                    Cerrar sesión
                </button>
                <a href="?p=inicio" class="flex-1 bg-slate-100 text-slate-600 font-semibold px-4 py-3 rounded-xl hover:bg-slate-200 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </section>
</div>