<?php
$limite = 5;
$todos = Producto::catalogo_completo();
$productos = array_slice($todos, 0, $limite);
$total = count($todos);
?>
<section class="py-6">

    <div class="mb-8">
        <h2 class="text-3xl font-bold text-slate-800">Panel de Administración</h2>
        <p class="text-slate-500 mt-1">Seleccioná una sección para gestionar las tablas del sistema.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">


        <div class="lg:col-span-2 order-2 lg:order-1 bg-gradient-to-b from-white to-indigo-50/60 p-6 rounded-3xl border border-slate-200 shadow-md">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h2 class="text-xl font-bold text-slate-800">Productos</h2>
                <a href="index.php?p=crear_producto" class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded-xl ">
                    + Nuevo Producto
                </a>
            </div>

            <div class="overflow-x-auto">
                <div>
                    <table class="w-full border-collapse text-left text-slate-700">
                        <thead>
                            <tr class="border-b border-slate-200">
                                <th class="py-3 px-3 text-xs font-semibold uppercase tracking-wide text-slate-500">ID</th>
                                <th class="py-3 px-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Imagen</th>
                                <th class="py-3 px-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Insumo</th>
                                <th class="py-3 px-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Precio</th>
                                <th class="py-3 px-3 text-xs font-semibold uppercase tracking-wide text-slate-500 text-center">Opciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $item): ?>
                                <tr class="border-b border-slate-100 ho">
                                    <td class="py-3 px-3 text-slate-400"><?= $item->getId(); ?></td>
                                    <td class="py-3 px-3">
                                        <img
                                            src="../assets/imagenes/<?= $item->getImagen(); ?>"
                                            alt="<?= $item->getNombre(); ?>"
                                            class="w-12 h-12 object-contain bg-white rounded-xl border border-slate-100 p-1"
                                            onerror="this.src='../assets/imagenes/logo-davinci-alquiler.webp'">
                                    </td>
                                    <td class="py-3 px-3 font-semibold text-slate-800"><?= $item->getNombre(); ?></td>

                                    <td class="py-3 px-3 font-semibold text-slate-800">$<?= $item->getPrecio(); ?></td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        <a href="index.php?p=editar_producto&id=<?= $item->getId(); ?>" class="mr-2 inline-bl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="w-5 h-5 inline-block fill-current">
                                                <path d="M535.6 85.7C513.7 63.8 478.3 63.8 456.4 85.7L432 110.1L529.9 208L554.3 183.6C576.2 161.7 576.2 126.3 554.3 104.4L535.6 85.7zM236.4 305.7C230.3 311.8 225.6 319.3 222.9 327.6L193.3 416.4C190.4 425 192.7 434.5 199.1 441C205.5 447.5 215 449.7 223.7 446.8L312.5 417.2C320.7 414.5 328.2 409.8 334.4 403.7L496 241.9L398.1 144L236.4 305.7zM160 128C107 128 64 171 64 224L64 480C64 533 107 576 160 576L416 576C469 576 512 533 512 480L512 384C512 366.3 497.7 352 480 352C462.3 352 448 366.3 448 384L448 480C448 497.7 433.7 512 416 512L160 512C142.3 512 128 497.7 128 480L128 224C128 206.3 142.3 192 160 192L256 192C273.7 192 288 177.7 288 160C288 142.3 273.7 128 256 128L160 128z" />
                                            </svg></a>
                                        <a href="index.php?p=borrar_producto&id=<?= $item->getId(); ?>" class="inline-bl"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="w-5 h-5 inline-block fill-current">
                                                <path d="M232.7 69.9C237.1 56.8 249.3 48 263.1 48L377 48C390.8 48 403 56.8 407.4 69.9L416 96L512 96C529.7 96 544 110.3 544 128C544 145.7 529.7 160 512 160L128 160C110.3 160 96 145.7 96 128C96 110.3 110.3 96 128 96L224 96L232.7 69.9zM128 208L512 208L512 512C512 547.3 483.3 576 448 576L192 576C156.7 576 128 547.3 128 512L128 208zM216 272C202.7 272 192 282.7 192 296L192 488C192 501.3 202.7 512 216 512C229.3 512 240 501.3 240 488L240 296C240 282.7 229.3 272 216 272zM320 272C306.7 272 296 282.7 296 296L296 488C296 501.3 306.7 512 320 512C333.3 512 344 501.3 344 488L344 296C344 282.7 333.3 272 320 272zM424 272C410.7 272 400 282.7 400 296L400 488C400 501.3 410.7 512 424 512C437.3 512 448 501.3 448 488L448 296C448 282.7 437.3 272 424 272z" />
                                            </svg></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                <p class="text-sm text-slate-500">
                    Mostrando <?= count($productos); ?> de <?= $total; ?> productos
                </p>
                <a href="index.php?p=productos" class="bg-indigo-50 text-indigo-600 font-semibold px-4 py-2 rounded-xl hover:bg-indigo-100 transition">
                    Ver todos
                </a>
            </div>
        </div>

        <div class="order-1 lg:order-2 flex flex-col gap-6">

            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-md">
                <h2 class="text-xl font-bold text-slate-800 mb-2 pb-3 border-b border-slate-100">Administrar Alquileres</h2>
                <p class="text-sm text-slate-500 mb-4">Revisá las reservas y el estado de los equipos.</p>
                <a href="index.php?p=alquiler" class="block bg-pink-600 hover:bg-pink-700 text-white text-center font-semibold px-4 py-2.5 rounded-xl transition-colors">
                    Ir a Alquileres
                </a>
            </div>

            <div class=" p-6 rounded-3xl border border-slate-200 shadow-md ">
                <h2 class="text-xl font-bold text-slate-800 mb-2 pb-3 border-b border-slate-100">Carreras</h2>
                <div class="flex flex-col gap-2 mt-4">
                    <a href="index.php?p=carreras" class="bg-indigo-600 text-white text-center font-semibold px-4 py-2.5 rounded-xl ">Carreras</a>
                    <a href="index.php?p=crear_carrera" class="bg-indigo-50 text-indigo-600 text-center font-semibold px-4 py-2.5 rounded-xl ">+ Nueva Carrera</a>
                </div>
            </div>

            <div class=" p-6 rounded-3xl border border-slate-200 shadow-md ">
                <h2 class="text-xl font-bold text-slate-800 mb-2 pb-3 border-b border-slate-100">Categorías</h2>
                <div class="flex flex-col gap-2 mt-4">
                    <a href="index.php?p=categorias" class="bg-indigo-600 text-white text-center font-semibold px-4 py-2.5 rounded-xl ">Ver categorías </a>
                    <a href="index.php?p=crear_categoria" class="bg-indigo-50 text-indigo-600 text-center font-semibold px-4 py-2.5 rounded-xl h ">+ Nueva Categoría</a>
                </div>
            </div>

        </div>

    </div>

    </div>
</section>