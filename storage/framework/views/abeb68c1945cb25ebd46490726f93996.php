<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">➕ Nuevo Cliente</h1>

    <!-- Mensajes de validación -->
    <?php if($errors->any()): ?>
        <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
            <ul class="list-disc list-inside text-sm">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('clients.store')); ?>" method="POST" class="bg-white p-6 rounded shadow space-y-6">
        <?php echo csrf_field(); ?>

         <!-- Nombre y Telefono (en 2 columnas en desktop, 1 en móvil) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
            <input type="text" name="nombre" value="<?php echo e(old('nombre')); ?>"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500"
                   required>
        </div>
        

        <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
        <input type="text" name="telefono" value="<?php echo e(old('telefono')); ?>"
               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
    </div>
    </div>

        <!-- Documento y Correo (en 2 columnas en desktop, 1 en móvil) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Documento</label>
                <input type="text" name="documento" value="<?php echo e(old('documento')); ?>"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Correo</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
            </div>
        </div>

        <!-- Dirección -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
            <input type="text" name="direccion" value="<?php echo e(old('direccion')); ?>"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
        </div>

        <!-- Botones -->
        <div class="flex flex-col sm:flex-row sm:justify-end sm:space-x-4 space-y-2 sm:space-y-0">
            <a href="<?php echo e(route('clients.index')); ?>"
               class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 text-center">
               ← Volver
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Guardar
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\carnecal-task-createOrder\resources\views/clients/create.blade.php ENDPATH**/ ?>