<?php $__env->startSection('content'); ?>
<div class="container mx-auto py-6">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Crear Nuevo Pedido</h1>

    <?php if($errors->any()): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
            <p class="font-bold">¡Error! Por favor, corrige los siguientes errores:</p>
            <ul class="mt-2 list-disc list-inside">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('orders.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        
        <!-- Sección de Datos Generales -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h2 class="text-2xl font-semibold mb-4 text-gray-700 border-b pb-3">Datos Generales</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                <div>
                    <label for="client_id" class="block text-gray-700 font-medium mb-2">Cliente *</label>
                    <select name="client_id" id="client_id" class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="">Seleccione un cliente</option>
                        <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($client->id); ?>" <?php echo e(old('client_id') == $client->id ? 'selected' : ''); ?>><?php echo e($client->nombre); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['client_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="delivery_date" class="block text-gray-700 font-medium mb-2">Fecha de Entrega</label>
                    <input type="date" name="delivery_date" id="delivery_date" class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="<?php echo e(old('delivery_date')); ?>">
                    <?php $__errorArgs = ['delivery_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="md:col-span-2">
                    <label for="observacion" class="block text-gray-700 font-medium mb-2">Observaciones</label>
                    <textarea name="observacion" id="observacion" class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="3"><?php echo e(old('observacion')); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Sección de Productos -->
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h2 class="text-2xl font-semibold mb-4 text-gray-700 border-b pb-3">Productos del Pedido</h2>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end mb-4">
                <div class="md:col-span-4">
                    <label for="product_select" class="block text-gray-700 font-medium mb-2">Producto</label>
                    <select id="product_select" class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Seleccione un producto</option>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($product->id); ?>" data-price="<?php echo e($product->precio_venta ?? '0.00'); ?>"><?php echo e($product->nombre); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="quantity_input" class="block text-gray-700 font-medium mb-2">Cantidad</label>
                    <input type="number" id="quantity_input" class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" min="0.01" step="0.01" value="1">
                </div>
                <div class="md:col-span-2">
                    <label for="unit_select" class="block text-gray-700 font-medium mb-2">Unidad</label>
                    <select id="unit_select" class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="unidad">Unidad</option>
                        <option value="kilo">Kilo</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="price_input" class="block text-gray-700 font-medium mb-2">Precio Unitario</label>
                    <input type="number" id="price_input" class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" min="0.01" step="0.01" value="0.00">
                </div>
                <div class="md:col-span-2">
                    <button type="button" id="add_product_btn" class="w-full px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200 mt-7">Añadir</button>
                </div>
            </div>

            <div class="mt-6 overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                            <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cantidad</th>
                            <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unidad</th>
                            <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio Unit.</th>
                            <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                            <th class="py-3 px-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="products_table_body" class="divide-y divide-gray-200">
                        <!-- Filas de productos dinámicas -->
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="4" class="py-3 px-4 text-right font-bold text-gray-700">Total del Pedido:</td>
                            <td id="order_total" class="py-3 px-4 font-bold text-gray-800 text-lg">0.00</td>
                            <td class="py-3 px-4"></td>
                        </tr>
                    </tfoot>
                </table>
                <?php $__errorArgs = ['products'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-sm mt-2 d-block">Debes añadir al menos un producto al pedido.</span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        <!-- Contenedor para los inputs ocultos que se enviarán al controlador -->
        <div id="hidden_product_inputs"></div>

        <!-- Botones de Acción -->
        <div class="flex justify-end gap-4 mt-8">
            <a href="<?php echo e(route('orders.index')); ?>" class="px-6 py-2 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300 transition-colors duration-200">Cancelar</a>
            <button type="submit" class="px-6 py-2 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors duration-200">Guardar Pedido</button>
        </div>
    </form>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const productSelect = document.getElementById('product_select');
        const quantityInput = document.getElementById('quantity_input');
        const priceInput = document.getElementById('price_input');
        const unitSelect = document.getElementById('unit_select');
        const addProductBtn = document.getElementById('add_product_btn');
        const productsTableBody = document.getElementById('products_table_body');
        const hiddenProductInputsDiv = document.getElementById('hidden_product_inputs');
        const orderTotalDisplay = document.getElementById('order_total');

        let productsInOrder = [];
        let productCounter = 0;

        productSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            priceInput.value = parseFloat(selectedOption.dataset.price || 0).toFixed(2);
        });

        addProductBtn.addEventListener('click', function () {
            const productId = productSelect.value;
            if (!productId) {
                alert('Por favor, seleccione un producto.');
                return;
            }
            const productName = productSelect.options[productSelect.selectedIndex].textContent;
            const quantity = parseFloat(quantityInput.value);
            const price = parseFloat(priceInput.value);
            const unit = unitSelect.value;

            if (isNaN(quantity) || quantity <= 0 || isNaN(price) || price <= 0) {
                alert('Por favor, ingrese una cantidad y un precio válidos.');
                return;
            }

            const existingProduct = productsInOrder.find(item => item.productId === productId && item.unit === unit);

            if (existingProduct) {
                existingProduct.quantity += quantity;
            } else {
                productsInOrder.push({
                    id: productCounter++,
                    productId: productId,
                    productName: productName,
                    quantity: quantity,
                    price: price,
                    unit: unit
                });
            }

            renderTableAndInputs();
            
            productSelect.value = '';
            quantityInput.value = '1';
            priceInput.value = '0.00';
            unitSelect.value = 'unidad';
        });

        function renderTableAndInputs() {
            productsTableBody.innerHTML = '';
            hiddenProductInputsDiv.innerHTML = '';
            let grandTotal = 0;

            productsInOrder.forEach((product, index) => {
                const subtotal = product.quantity * product.price;
                grandTotal += subtotal;

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td class="py-3 px-4 whitespace-nowrap">${product.productName}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${product.quantity}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${product.unit}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${product.price.toFixed(2)}</td>
                    <td class="py-3 px-4 whitespace-nowrap">${subtotal.toFixed(2)}</td>
                    <td class="py-3 px-4 whitespace-nowrap">
                        <button type="button" data-id="${product.id}" class="remove-product-btn text-red-500 hover:text-red-700 font-semibold">Eliminar</button>
                    </td>
                `;
                productsTableBody.appendChild(row);

                hiddenProductInputsDiv.innerHTML += `
                    <input type="hidden" name="products[${index}][product_id]" value="${product.productId}">
                    <input type="hidden" name="products[${index}][quantity]" value="${product.quantity}">
                    <input type="hidden" name="products[${index}][price]" value="${product.price}">
                    <input type="hidden" name="products[${index}][presentacion]" value="${product.unit}">
                `;
            });

            orderTotalDisplay.textContent = grandTotal.toFixed(2);
            attachRemoveListeners();
        }

        function attachRemoveListeners() {
            document.querySelectorAll('.remove-product-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const idToRemove = parseInt(this.dataset.id);
                    productsInOrder = productsInOrder.filter(p => p.id !== idToRemove);
                    renderTableAndInputs();
                });
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USUARIO\Desktop\carnecal-task-createOrder\resources\views/orders/create.blade.php ENDPATH**/ ?>