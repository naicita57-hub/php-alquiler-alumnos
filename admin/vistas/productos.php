<?php
$productos = Producto::catalogo_completo();
?>
<section class="py-8">
    <div class="p-4 bg-gradient-to-b from-white to-indigo-50/60 rounded-3xl border border-slate-200 shadow-md">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4 pb-3 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-800">Administración de Productos</h2>
            <a href="index.php?p=crear_producto" class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded-xl hover:bg-indigo-700 transition">
                <i class="fa-solid fa-plus" aria-hidden="true"></i> Crear Producto
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-slate-700">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="hidden sm:table-cell p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">ID</th>
                        <th class="p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Imagen</th>
                        <th class="p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Insumo</th>
                        <th class="hidden md:table-cell p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Descripción</th>
                        <th class="hidden lg:table-cell p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Categoría</th>
                        <th class="hidden lg:table-cell p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Carrera</th>
                        <th class="p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Precio</th>
                        <th class="p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Stock</th>
                        <th class="p-2 text-xs font-semibold uppercase tracking-wide text-slate-500 text-center">Opciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $item): ?>
                        <tr class="border-b border-slate-100 hover:bg-indigo-50/50 transition">
                            <td class="hidden sm:table-cell p-2 text-slate-400"><?= $item->getId(); ?></td>
                            <td class="p-2">
                                <img
                                    src="../assets/imagenes/<?= $item->getImagen(); ?>"
                                    alt="<?= $item->getNombre(); ?>"
                                    class="w-10 h-10 object-contain"
                                    onerror="this.src='../assets/imagenes/logo-davinci-alquiler.webp'">
                            </td>
                            <td class="p-2 font-semibold text-slate-800 min-w-[8rem]">
                                <?= $item->getNombre(); ?>
                                <span class="block lg:hidden text-xs font-normal text-slate-400">
                                    <?= str_replace('||', ', ', $item->nombre_categoria ?? ''); ?>
                                </span>
                            </td>
                            <td class="hidden md:table-cell p-2 text-sm text-slate-500 max-w-xs">
                                <p class="line-clamp-2"><?= $item->getDescripcion(); ?></p>
                            </td>
                            <td class="hidden lg:table-cell p-2"><?= str_replace('||', ', ', $item->nombre_categoria ?? ''); ?></td>
                            <td class="hidden lg:table-cell p-2"><?= str_replace('||', ', ', $item->nombre_carrera ?? ''); ?></td>
                            <td class="p-2 font-semibold text-slate-800 whitespace-nowrap">$<?= $item->getPrecio(); ?></td>
                            <td class="p-2 font-semibold text-slate-800 whitespace-nowrap"><?= $item->getStock(); ?></td>
                            <td class="p-2 text-center whitespace-nowrap">
                                <a href="index.php?p=editar_producto&id=<?= $item->getId(); ?>" class="mr-2 inline-block hover:scale-125 transition"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i></a>
                                <a href="index.php?p=borrar_producto&id=<?= $item->getId(); ?>" class="inline-block hover:scale-125 transition"><i class="fa-solid fa-trash-can" aria-hidden="true"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>