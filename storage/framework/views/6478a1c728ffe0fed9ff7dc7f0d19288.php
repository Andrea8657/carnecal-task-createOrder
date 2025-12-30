<?php $__env->startSection('content'); ?>
<div class="container mx-auto py-8 px-4 sm:px-6 lg:px-8">
    
    <!-- Encabezado con Título y Botones de Acción -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-800">Detalle del Pedido</h1>
            <p class="mt-1 text-lg text-gray-500">Pedido #<?php echo e($order->id); ?></p>
        </div>
        <div class="flex items-center space-x-4 mt-4 sm:mt-0">
            <a href="<?php echo e(route('orders.index')); ?>" class="inline-flex items-center px-6 py-2.5 bg-gray-600 text-white font-semibold text-sm rounded-lg shadow-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Volver al Listado
            </a>
            <a href="<?php echo e(route('orders.edit', $order)); ?>" class="inline-flex items-center px-6 py-2.5 bg-blue-600 text-white font-semibold text-sm rounded-lg shadow-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200">
                <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Editar Pedido
            </a>
            <form action="<?php echo e(route('orders.destroy', $order)); ?>" method="POST" onsubmit="return confirm('¿Estás seguro de que quieres eliminar este pedido? Esta acción no se puede deshacer.');">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-red-600 text-white font-semibold text-sm rounded-lg shadow-md hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2 transition-all duration-200">
                    <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.134-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.067-2.09 1.02-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                    Eliminar Pedido
                </button>
            </form>
        </div>
    </div>

    <!-- Grid de Información Principal -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        
        <!-- Card: Detalles del Pedido -->
        <div class="lg:col-span-1 bg-white p-6 rounded-2xl shadow-lg">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-red-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m5.231 13.5h-8.021a5.25 5.25 0 01-5.25-5.25V6.375a5.25 5.25 0 015.25-5.25h8.021a5.25 5.25 0 015.25 5.25v8.021a5.25 5.25 0 01-5.25 5.25z" />
                </svg>
                <h2 class="text-2xl font-semibold text-gray-800">Detalles del Pedido</h2>
            </div>
            <div class="space-y-3 text-gray-600">
                <p><strong>Fecha del Pedido:</strong> <?php echo e(\Carbon\Carbon::parse($order->fecha)->format('d/m/Y')); ?></p>
                <p><strong>Fecha de Entrega:</strong> <?php echo e($order->fecha_entrega ? \Carbon\Carbon::parse($order->fecha_entrega)->format('d/m/Y') : 'No especificada'); ?></p>
                <p><strong>Creado por:</strong> <?php echo e($order->user->name ?? 'N/A'); ?></p>
            </div>
        </div>

        <!-- Card: Información del Cliente -->
        <div class="lg:col-span-1 bg-white p-6 rounded-2xl shadow-lg">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-red-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <h2 class="text-2xl font-semibold text-gray-800">Cliente</h2>
            </div>
            <div class="space-y-3 text-gray-600">
                <p><strong>Nombre:</strong> <?php echo e($order->client->nombre); ?> <?php echo e($order->client->apellido); ?></p>
                <p><strong>Email:</strong> <?php echo e($order->client->email ?? 'No especificado'); ?></p>
                <p><strong>Teléfono:</strong> <?php echo e($order->client->telefono ?? 'No especificado'); ?></p>
                <p><strong>Dirección:</strong> <?php echo e($order->client->direccion ?? 'No especificada'); ?></p>
            </div>
        </div>
        
        <!-- Card: Actualizar Estado -->
        <div class="lg:col-span-1 bg-white p-6 rounded-2xl shadow-lg">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-red-600 mr-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0011.667 0l3.181-3.183m-4.991-2.828a8.25 8.25 0 01-11.667 0l-3.181 3.183m0 0V7.5A2.25 2.25 0 015.25 5.25h13.5A2.25 2.25 0 0121 7.5v8.644" />
                </svg>
                <h2 class="text-2xl font-semibold text-gray-800">Actualizar Estado</h2>
            </div>
            <form action="<?php echo e(route('orders.updateStatus', $order)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <p class="mr-4"><strong>Estado Actual:</strong></p>
                        <span class="font-semibold px-3 py-1 text-sm rounded-full
                            <?php switch($order->status):
                                case ('pending'): ?> bg-yellow-100 text-yellow-800 border border-yellow-300 <?php break; ?>
                                <?php case ('completed'): ?> bg-green-100 text-green-800 border border-green-300 <?php break; ?>
                                <?php case ('cancelled'): ?> bg-red-100 text-red-800 border border-red-300 <?php break; ?>
                                <?php default: ?> bg-gray-100 text-gray-800 border border-gray-300
                            <?php endswitch; ?>">
                            <?php echo e(match($order->status) {
                                'pending' => 'Pendiente',
                                'completed' => 'Completado',
                                'cancelled' => 'Cancelado',
                                default => ucfirst($order->status), // Fallback para estados no definidos
                            }); ?>

                        </span>
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Nuevo Estado:</label>
                        <select name="status" id="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                            <option value="pending" <?php if($order->status == 'pending'): ?> selected <?php endif; ?>>Pendiente</option>
                            <option value="completed" <?php if($order->status == 'completed'): ?> selected <?php endif; ?>>Completado</option>
                            <option value="cancelled" <?php if($order->status == 'cancelled'): ?> selected <?php endif; ?>>Cancelado</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Actualizar Estado
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Card: Lista de Productos -->
    <div class="bg-white rounded-2xl shadow-lg mt-8">
        <div class="p-6">
            <h2 class="text-2xl font-semibold text-gray-800">Resumen de Productos</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left">
                <thead class="bg-gray-50 border-b border-t">
                    <tr>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase">Producto</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase text-center">Cantidad</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase text-right">Precio Unitario</th>
                        <th class="px-6 py-4 text-sm font-semibold text-gray-600 uppercase text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-base">
                    <?php $__currentLoopData = $order->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700"><?php echo e($detalle->product->nombre); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700 text-center"><?php echo e($detalle->cantidad); ?> (<?php echo e($detalle->presentacion); ?>)</td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700 text-right">$<?php echo e(number_format($detalle->precio_unitario, 2)); ?></td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-800 font-semibold text-right">$<?php echo e(number_format($detalle->cantidad * $detalle->precio_unitario, 2)); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
                <tfoot class="bg-gray-100 border-t-2 border-gray-300">
                    <tr>
                        <td colspan="3" class="px-6 py-5 text-right font-bold text-gray-800 text-lg uppercase">Total del Pedido:</td>
                        <td class="px-6 py-5 text-right font-bold text-gray-900 text-2xl">$<?php echo e(number_format($order->total, 2)); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Observaciones -->
    <?php if($order->observacion): ?>
    <div class="bg-white p-6 rounded-2xl shadow-lg mt-8">
        <div class="flex items-center mb-3">
            <svg class="w-6 h-6 text-red-600 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h3 class="text-2xl font-semibold text-gray-700">Observaciones</h3>
        </div>
        <p class="text-gray-600 bg-gray-50 p-4 rounded-lg border whitespace-normal break-words"><?php echo e($order->observacion); ?></p>
    </div>
    <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USUARIO\Desktop\carnecal-task-createOrder\resources\views/orders/show.blade.php ENDPATH**/ ?>