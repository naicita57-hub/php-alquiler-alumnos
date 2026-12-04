<section class="max-w-md mx-auto py-10">
    <form action="actions/logout_acc.php" method="POST"
        class="bg-white rounded-3xl p-6 md:p-8 border border-slate-200 shadow-sm flex flex-col gap-5 text-center">

        <h2 class="text-xl font-bold text-slate-800">Cerrar sesión</h2>
        <p class="text-slate-500 text-sm">
            Sesión iniciada como <strong><?= htmlspecialchars($_SESSION['loggedIn']['email'] ?? ''); ?></strong>.
            ¿Querés salir?
        </p>

        <div class="flex gap-3">
            <button type="submit" class="flex-1 bg-indigo-600 text-white font-semibold px-4 py-3 rounded-xl hover:bg-indigo-700 transition">
                Cerrar sesión
            </button>
            <a href="index.php?p=inicio" class="flex-1 bg-slate-100 text-slate-600 font-semibold px-4 py-3 rounded-xl hover:bg-slate-200 transition">
                Cancelar
            </a>
        </div>
    </form>
</section>