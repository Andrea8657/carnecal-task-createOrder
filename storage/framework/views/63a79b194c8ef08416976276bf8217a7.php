<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">🥩 Productos</h1>

        <div class="flex space-x-2">
            <form action="<?php echo e(route('products.import')); ?>" method="POST" enctype="multipart/form-data" id="importForm">
                <?php echo csrf_field(); ?>
                <input type="file" name="file" id="fileInput" accept=".xlsx,.csv" class="hidden" required>
                <button type="button"
                    onclick="document.getElementById('fileInput').click()"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    📤 Importar
                </button>
            </form>

            <a href="<?php echo e(route('products.export')); ?>"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                📥 Exportar
            </a>

            <a href="<?php echo e(route('products.create')); ?>"
            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
            ➕ Nuevo Producto
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Nombre</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Presentación</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Subcategoría</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Categoría</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Precio Costo</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Precio Venta</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2"><?php echo e($product->nombre); ?></td>
                        <td class="px-4 py-2"><?php echo e($product->presentacion ?? '-'); ?></td>
                        <td class="px-4 py-2"><?php echo e($product->subcategory->nombre ?? '-'); ?></td>
                        <td class="px-4 py-2"><?php echo e($product->subcategory->category->nombre ?? '-'); ?></td>
                        <td class="px-4 py-2">$<?php echo e(number_format($product->precio, 2)); ?></td>
                        <td class="px-4 py-2">$<?php echo e(number_format($product->precio_venta, 2)); ?></td>
                        <td class="px-4 py-2 flex space-x-2">
                            <a href="<?php echo e(route('products.edit', $product)); ?>" class="text-blue-600 hover:underline">Editar</a>
                            <form action="<?php echo e(route('products.destroy', $product)); ?>" method="POST" onsubmit="return confirm('¿Eliminar producto?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-gray-500">No hay productos registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('fileInput').addEventListener('change', function() {
        if (this.files.length > 0) {
            document.getElementById('importForm').submit();
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USUARIO\Desktop\carnecal-task-createOrder\resources\views/products/index.blade.php ENDPATH**/ ?>