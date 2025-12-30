<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📍 Ubicaciones</h1>
        <a href="<?php echo e(route('locations.create')); ?>"
           class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
           ➕ Nueva Ubicación
        </a>
    </div>

    <!-- Mensaje de éxito -->
    <?php if(session('success')): ?>
        <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 5000)"
        x-show="show"
        x-transition
        class="bg-green-100 text-green-800 p-4 rounded mb-4"
        >
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Tabla de ubicaciones -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Nombre</th>
                    <th class="px-4 py-2 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2"><?php echo e($location->name); ?></td>
                        <td class="px-4 py-2 text-center space-x-4">
                            <!-- Editar -->
                            <a href="<?php echo e(route('locations.edit', $location)); ?>"
                               class="text-blue-600 hover:underline">
                                Editar
                            </a>
                            <!-- Eliminar -->
                            <form action="<?php echo e(route('locations.destroy', $location)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit"
                                        onclick="return confirm('¿Eliminar esta ubicación?')"
                                        class="text-red-600 hover:underline">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="2" class="px-4 py-2 text-center text-gray-500">
                            No hay ubicaciones registradas
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USUARIO\Desktop\carnecal-task-createOrder\resources\views/locations/index.blade.php ENDPATH**/ ?>