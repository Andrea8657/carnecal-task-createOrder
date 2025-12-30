<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📑 Subcategorías</h1>
        <a href="<?php echo e(route('subcategories.create')); ?>" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">➕ Nueva Subcategoría</a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Nombre</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Categoría</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php $__empty_1 = true; $__currentLoopData = $subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo e($subcategory->nombre); ?></td>
                        <td class="px-4 py-2"><?php echo e($subcategory->category->nombre ?? '-'); ?></td>
                        <td class="px-4 py-2 flex space-x-2">
                            <a href="<?php echo e(route('subcategories.edit',$subcategory)); ?>" class="text-blue-600 hover:underline">Editar</a>
                            <form method="POST" action="<?php echo e(route('subcategories.destroy',$subcategory)); ?>" onsubmit="return confirm('¿Eliminar?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" class="text-center py-4 text-gray-500">No hay subcategorías.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\carnecal-task-createOrder\resources\views/subcategories/index.blade.php ENDPATH**/ ?>