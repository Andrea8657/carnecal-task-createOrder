@extends('layouts.dashboard')

@section('content')
<div class="max-w-6xl mx-auto" x-data="editInvForm({{ json_encode($items) }})">
    <h1 class="text-2xl font-bold mb-6">✏️ Editar Inventario</h1>

    <form method="POST" action="{{ route('inventory.update', $inventory->id) }}" @submit.prevent="submitForm($event)">
        @csrf
        @method('PUT')

        <!-- Botón agregar producto -->
        <div class="mb-4 flex justify-end">
            <button type="button"
                    @click="openModal()"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                + Agregar producto
            </button>
        </div>

        <!-- Fecha -->
        <div class="mb-4">
            <label class="block text-sm mb-1 font-semibold">Fecha</label>
            <input type="date" name="fecha" value="{{ $inventory->fecha }}" x-model="fecha"
                   class="border rounded w-full px-2 py-1" required>
        </div>

        <!-- Tabla de productos -->
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left">Producto</th>
                        <th class="px-3 py-2 text-left">Peso total</th>
                        <th class="px-3 py-2 text-right">Precio venta</th>
                        <th class="px-3 py-2 text-right">Valor total</th>
                        <th class="px-3 py-2 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(row, i) in items" :key="i">
                        <tr class="border-b">
                            <td class="px-3 py-2" x-text="row.product.nombre"></td>
                            <td class="px-3 py-2">
                                <button type="button" class="text-black hover:underline font-semibold"
                                        @click="openWeightModal(i)">
                                    <span x-text="`${row.cantidad} ${row.product.presentacion || ''}`"></span>
                                </button>
                            </td>
                            <td class="px-3 py-2 text-right"
                                x-text="row.precio_venta.toLocaleString('es-CO', { style: 'currency', currency: 'COP' })"></td>
                            <td class="px-3 py-2 text-right"
                                x-text="row.valor_total.toLocaleString('es-CO', { style: 'currency', currency: 'COP' })"></td>
                            <td class="px-3 py-2 text-center space-x-2">
                                <button type="button" class="text-purple-600 hover:underline" @click="openMoveModal(i)">Mover</button>
                                <button type="button" class="text-green-600 hover:underline" @click="openDetailModal(i)">Editar</button>
                                <form :action="`/inventory/{{ $inventory->id }}/item/${row.product_id}`"
                                    method="POST"
                                    onsubmit="return confirm('¿Seguro que deseas eliminar este producto del inventario?');"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    </template>

                    <tr x-show="items.length === 0">
                        <td colspan="5" class="px-3 py-4 text-center text-sm text-gray-500">
                            No hay productos agregados.
                        </td>
                    </tr>
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="3" class="px-3 py-2 font-semibold text-right">Total inventario</td>
                        <td class="px-3 py-2 text-right font-bold"
                            x-text="total.toLocaleString('es-CO', { style: 'currency', currency: 'COP' })"></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Botones Guardar y Volver -->
        <div class="flex justify-end mt-6 space-x-3">
            <a href="{{ route('inventory.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">
                ← Volver
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                Guardar cambios
            </button>
        </div>
    </form>

    <!-- Modal agregar/editar producto -->
    <div x-show="showModal"
         class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
         x-cloak>
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
            <h2 class="text-lg font-bold mb-4" x-text="editIndex !== null ? 'Editar producto' : 'Agregar producto'"></h2>

            <!-- Buscador de productos -->
            <div class="mb-3">
                <label class="block text-sm mb-1">Producto</label>
                <input type="search"
                       placeholder="Buscar producto..."
                       x-model="form.search"
                       @input.debounce.200="filterProducts()"
                       class="w-full border-gray-300 rounded px-2 py-1"
                       :disabled="editIndex !== null">

                <ul x-show="filteredProducts.length > 0"
                    class="border rounded mt-1 bg-white max-h-40 overflow-y-auto">
                    <template x-for="prod in filteredProducts" :key="prod.id">
                        <li @click="selectProduct(prod)"
                            class="px-2 py-1 hover:bg-gray-100 cursor-pointer"
                            x-text="prod.nombre"></li>
                    </template>
                </ul>
            </div>

            <!-- Ubicación -->
            <div class="mb-3">
                <label class="block text-sm mb-1">Ubicación</label>
                <select x-model="form.location_id" class="w-full border-gray-300 rounded">
                    <option value="">Seleccione...</option>
                    @foreach($locations as $l)
                        <option value="{{ $l->id }}">{{ $l->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Cantidad + Presentación -->
            <div class="mb-3 flex items-center space-x-2">
                <div class="flex-1">
                    <label class="block text-sm mb-1">Peso Total</label>
                    <input type="number" min="0.001" step="0.001"
                           x-model.number="form.cantidad"
                           class="w-full border-gray-300 rounded">
                </div>
                <div class="pt-6">
                    <span class="px-3 py-1 bg-gray-200 rounded text-sm font-medium"
                          x-text="form.product && form.product.presentacion ? form.product.presentacion : '-'"></span>
                </div>
            </div>

            <!-- Precio venta -->
            <div class="mb-3">
                <label class="block text-sm mb-1">Precio venta</label>
                <p class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-100 text-gray-700"
                   x-text="form.precio_venta
                            ? form.precio_venta.toLocaleString('es-CO', { style: 'currency', currency: 'COP' })
                            : '$0'">
                </p>
            </div>

            <!-- Botones modal -->
            <div class="flex justify-end space-x-2">
                <button type="button"
                        @click="closeModal()"
                        class="px-3 py-1 bg-gray-200 rounded">
                    Cancelar
                </button>
                <button type="button"
                        @click="saveProduct()"
                        class="px-3 py-1 bg-red-600 text-white rounded">
                    <span x-text="editIndex !== null ? 'Actualizar' : 'Agregar'"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal detalle producto -->
    <div x-show="detailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" x-cloak>
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-2xl">
            <h2 class="text-lg font-bold mb-4">Editar producto</h2>

            <div class="mb-4">
                <label class="block text-sm font-semibold">Producto</label>
                <p class="px-3 py-2 border border-gray-300 rounded bg-gray-100 text-gray-700"
                   x-text="detailForm.product"></p>
            </div>

            <div class="overflow-x-auto mb-4">
                <table class="min-w-full border">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left">Ubicación</th>
                            <th class="px-3 py-2 text-left">Peso total</th>
                            <th class="px-3 py-2 text-left">Presentación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(d, i) in detailForm.detalles" :key="i">
                            <tr class="border-b">
                                <td class="px-3 py-2" x-text="d.location"></td>
                                <td class="px-3 py-2">
                                    <input type="number" step="0.01" :value="Number(d.peso_total).toFixed(2)"
                                           @input="d.peso_total = $event.target.value"
                                           class="border rounded w-full px-2 py-1 text-right">
                                </td>
                                <td class="px-3 py-2" x-text="d.presentacion"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end space-x-2">
                <button type="button" @click="detailModal = false" class="px-3 py-1 bg-gray-200 rounded">Cancelar</button>
                <button type="button" @click="saveDetailChanges()" class="px-3 py-1 bg-red-600 text-white rounded">Guardar cambios</button>
            </div>
        </div>
    </div>

    <!-- Modal pesos por ubicación -->
    <div x-show="weightModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" x-cloak>
        <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
            <h2 class="text-lg font-bold mb-4" x-text="weightForm.product ? weightForm.product.nombre : ''"></h2>

            <!-- Agrupamos por ubicación -->
            <template x-for="[loc, data] of Object.entries(
                weightForm.detalles.reduce((acc,d)=>{
                    if (!acc[d.location]) {
                        acc[d.location] = { peso_total: 0, presentacion: d.presentacion };
                    }
                    acc[d.location].peso_total += Number(d.peso_total);
                    return acc;
                }, {})
            )" :key="loc">
                <div class="mb-2 flex items-center space-x-2">
                    <span class="font-semibold" x-text="loc + ':'"></span>
                    <span x-text="data.peso_total.toFixed(1)"></span>
                    <span x-text="data.presentacion ? data.presentacion : ''"></span>
                </div>
            </template>

            <div class="flex justify-end mt-4">
                <button type="button" @click="closeWeightModal()" class="px-3 py-1 bg-gray-200 rounded">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- Modal Mover Producto -->
    <div x-show="showMoveModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6" @click.away="closeMoveModal">
            <h2 class="text-lg font-bold mb-4">Mover Producto</h2>

            <template x-if="moveForm.item">
                <div>
                    <!-- Producto -->
                    <p class="mb-4">
                        <span class="font-semibold">Producto:</span>
                        <span x-text="moveForm.item.product.nombre"></span>
                    </p>

                    <!-- Ubicación Origen -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Ubicación Origen *</label>
                        <select x-model="moveForm.origen_id"
                            @change="updateOrigenInfo"
                            class="w-full border-gray-300 rounded-lg shadow-sm">
                            <option value="">-- Selecciona --</option>
                            <template x-for="det in moveForm.item.detalles" :key="det.location_id">
                                <option :value="det.location_id" x-text="det.location"></option>
                            </template>
                        </select>
                        <p class="mt-1 text-sm text-gray-600" x-show="moveForm.origen_info">
                            Disponible:
                            <span
                                x-text="Number(moveForm.origen_info.peso_total) % 1 === 0
                                    ? Number(moveForm.origen_info.peso_total).toFixed(0)
                                    : Number(moveForm.origen_info.peso_total).toFixed(2)">
                            </span>
                            <template x-if="moveForm.item.product && moveForm.item.product.presentacion">
                                (<span x-text="moveForm.item.product.presentacion"></span>)
                            </template>
                        </p>
                    </div>

                    <!-- Ubicación Destino -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Ubicación Destino *</label>
                        <select x-model="moveForm.destino_id" class="w-full border-gray-300 rounded-lg shadow-sm">
                            <option value="">-- Selecciona --</option>
                            <template x-for="loc in filteredDestinoLocations" :key="loc.id">
                                <option :value="loc.id" x-text="loc.name"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Cantidad a mover -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Cantidad a mover *</label>
                        <input type="number" step="0.1" x-model.number="moveForm.cantidad"
                            class="w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-end space-x-2">
                        <button type="button" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400"
                            @click="closeMoveModal">Cancelar</button>
                        <button type="button" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700"
                            @click="confirmMove">Mover</button>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function editInvForm(initialItems){
    return {
        fecha: '{{ $inventory->fecha }}',
        items: initialItems.map(it => {
            const prod = @json($products).find(p => p.id == it.product_id);
            return {
                product: prod,
                product_id: it.product_id,
                cantidad: Number(it.peso_total),
                precio_venta: Number(it.precio_venta),
                valor_total: Number(it.valor_total),
                detalles: it.detalles || []
            };
        }),
        showModal: false,
        editIndex: null,
        showMoveModal: false,
        moveForm: { item: null, index: null, origen_id: '', destino_id: '', cantidad: 0, origen_info: null },
        form: { search: '', product: null, product_id: '', cantidad: 0, precio_venta: 0, location_id: '' },
        filteredProducts: [],
        detailModal: false,
        detailForm: { product: null, detalles: [] },
        moveModal: false,
        weightModal: false,
        weightForm: { product: null, detalles: [] },
        get total() {
            return this.items.reduce((s, r) => s + Number(r.valor_total || 0), 0);
        },
        get locations() { return @json($locations); },

        openModal() { this.resetForm(); this.editIndex=null; this.showModal=true; },
        closeModal() { this.showModal=false; },
        resetForm() { this.form={ search:'', product:null, product_id:'', cantidad:0, precio_venta:0, location_id:'' }; this.filteredProducts=[]; },
        filterProducts() {
            const q = (this.form.search || '').toLowerCase();
            if(!q){ this.filteredProducts=[]; return; }
            this.filteredProducts = @json($products).filter(p => p.nombre.toLowerCase().includes(q));
        },
        selectProduct(prod) {
            this.form.product=prod;
            this.form.product_id=prod.id;
            this.form.search=prod.nombre;
            this.form.precio_venta=parseFloat(prod.precio)||0;
            this.filteredProducts=[];
        },
        saveProduct() {
            if (!this.form.product) { alert('Seleccione un producto'); return; }
            if (!this.form.cantidad || this.form.cantidad <= 0) { alert('Ingrese cantidad válida'); return; }
            if (!this.form.location_id) { alert('Seleccione una ubicación'); return; }

            try {
                const existingIndex = this.items.findIndex(r => r.product_id === this.form.product_id);

                if (existingIndex !== -1) {
                    // 🟢 Producto ya existe
                    let item = this.items[existingIndex];

                    // Buscar si ya existe la misma ubicación
                    const detalleIndex = item.detalles.findIndex(d => d.location_id == this.form.location_id);

                    if (detalleIndex !== -1) {
                        // Ya existe → sumamos al peso
                        item.detalles[detalleIndex].peso_total =
                            Number(item.detalles[detalleIndex].peso_total) + Number(this.form.cantidad);
                    } else {
                        // Nueva ubicación
                        const locationName = this.locations.find(l => l.id == this.form.location_id)?.name || 'Sin ubicación';
                        item.detalles.push({
                            location_id: this.form.location_id,
                            location: locationName,
                            peso_total: Number(this.form.cantidad),
                            presentacion: this.form.product.presentacion
                        });
                    }

                    // 🔄 Recalcular SIEMPRE desde detalles
                    item.cantidad = item.detalles.reduce((s, d) => s + Number(d.peso_total), 0);
                    item.valor_total = item.cantidad * Number(item.precio_venta);

                } else {
                    // 🔴 Producto nuevo
                    const locationName = this.locations.find(l => l.id == this.form.location_id)?.name || 'Sin ubicación';
                    this.items.push({
                        product: this.form.product,
                        product_id: this.form.product_id,
                        precio_venta: Number(this.form.precio_venta),
                        detalles: [
                            {
                                location_id: this.form.location_id,
                                location: locationName,
                                peso_total: Number(this.form.cantidad),
                                presentacion: this.form.product.presentacion
                            }
                        ],
                        get cantidad() {
                            return this.detalles.reduce((s, d) => s + Number(d.peso_total), 0);
                        },
                        get valor_total() {
                            return this.cantidad * this.precio_venta;
                        }
                    });
                }
            } finally {
                this.closeModal();
                this.resetForm();
            }
        },

        openDetailModal(index){
            const row=this.items[index];
            this.detailForm.product=row.product.nombre;
            this.detailForm.detalles=JSON.parse(JSON.stringify(row.detalles));
            this.detailIndex=index;
            this.detailModal=true;
        },
        saveDetailChanges(){
            let totalPeso=0; this.detailForm.detalles.forEach(d=>totalPeso+=Number(d.peso_total));
            // actualizamos el item desde detalles
            this.items[this.detailIndex].detalles = JSON.parse(JSON.stringify(this.detailForm.detalles));
            this.items[this.detailIndex].cantidad = totalPeso;
            this.items[this.detailIndex].valor_total = totalPeso * this.items[this.detailIndex].precio_venta;
            this.detailModal=false;
        },

        // Modal pesos
        openWeightModal(index){
            const row=this.items[index];
            this.weightForm.product=row.product;
            // mantenemos la referencia para que reflecte cambios inmediatos
            this.weightForm.detalles=row.detalles;
            this.weightModal=true;
        },
        closeWeightModal(){ this.weightModal=false; },

        openMoveModal(index) {
            this.moveForm = {
                item: this.items[index],
                index: index,
                origen_id: '',
                destino_id: '',
                cantidad: 0,
                origen_info: null,
            };
            this.showMoveModal = true;
        },

        closeMoveModal() {
            this.showMoveModal = false;
            this.moveForm = { item: null, index: null, origen_id: '', destino_id: '', cantidad: 0, origen_info: null };
        },

        updateOrigenInfo() {
            let det = this.moveForm.item.detalles.find(d => d.location_id == this.moveForm.origen_id);
            this.moveForm.origen_info = det ? { ...det } : null;
        },

        get filteredDestinoLocations() {
            // todas las ubicaciones menos la seleccionada como origen
            return this.locations.filter(l => l.id != this.moveForm.origen_id);
        },

        // ======= LÓGICA MEJORADA PARA MOVER =======
        confirmMove() {
            // validaciones de front
            if (!this.moveForm.origen_id || !this.moveForm.destino_id || !this.moveForm.cantidad || this.moveForm.cantidad <= 0) {
                alert('Completa todos los campos');
                return;
            }

            let item = this.items[this.moveForm.index];

            // Origen (buscar por igualdad de valores para evitar issues con string/number)
            let origen = item.detalles.find(d => String(d.location_id) === String(this.moveForm.origen_id));
            if (!origen || Number(origen.peso_total) < Number(this.moveForm.cantidad)) {
                alert('Cantidad a mover inválida');
                return;
            }

            // restar en origen (usar Number para evitar concatenaciones)
            origen.peso_total = Number(origen.peso_total) - Number(this.moveForm.cantidad);

            // si origen queda en 0 o menor, borrarlo del arreglo
            if (Number(origen.peso_total) <= 0) {
                item.detalles = item.detalles.filter(d => String(d.location_id) !== String(this.moveForm.origen_id));
            }

            // Destino
            let destino = item.detalles.find(d => String(d.location_id) === String(this.moveForm.destino_id));
            if (destino) {
                destino.peso_total = Number(destino.peso_total) + Number(this.moveForm.cantidad);
            } else {
                let destinoLoc = this.locations.find(l => String(l.id) === String(this.moveForm.destino_id));
                item.detalles.push({
                    id: '', // se crea en BD al guardar
                    location_id: destinoLoc.id,
                    location: destinoLoc.name,
                    peso_total: Number(this.moveForm.cantidad),
                    presentacion: item.product?.presentacion || '',
                });
            }

            // Recalcular totales desde detalles (más robusto que asignar valores intermedios)
            item.cantidad = item.detalles.reduce((s, d) => s + Number(d.peso_total), 0);
            item.valor_total = Number((item.cantidad * Number(item.precio_venta)).toFixed(2));

            // Si el modal de peso está abierto mostrando este producto, refrescar su detalles (para que refleje de inmediato)
            if (this.weightModal && this.weightForm.product && this.weightForm.product.id === item.product.id) {
                // reasignar referencia (o hacer copia si prefieres)
                this.weightForm.detalles = item.detalles;
            }

            // Si el modal de detalle está abierto para este índice, actualizarlo también
            if (this.detailModal && this.detailIndex === this.moveForm.index) {
                this.detailForm.detalles = JSON.parse(JSON.stringify(item.detalles));
            }

            this.closeMoveModal();
        },
        // ======= FIN LÓGICA MOVER =======

        submitForm(e) {
            const formEl = e.target;
            // limpiar inputs ocultos previos (excepto token y method)
            formEl.querySelectorAll('input[type="hidden"]').forEach(el => {
                if (!['_token', '_method'].includes(el.name)) {
                    el.remove();
                }
            });

            // Añadir campo 'accion' requerido por el controlador
            const accionInput = document.createElement('input');
            accionInput.type = 'hidden';
            accionInput.name = 'accion';
            accionInput.value = 'editar'; // cuando guardas el inventario completo estamos enviando la acción "editar"
            formEl.appendChild(accionInput);

            // 🔄 Generar inputs ocultos para los items actuales
            this.items.forEach((row, index) => {
                ['product_id', 'precio_venta'].forEach(k => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `items[${index}][${k}]`;
                    input.value = row[k] || '';
                    formEl.appendChild(input);
                });

                row.detalles.forEach((d, dIndex) => {
                    ['id', 'location_id', 'peso_total'].forEach(k => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = `items[${index}][detalles][${dIndex}][${k}]`;
                        input.value = d[k] || '';
                        formEl.appendChild(input);
                    });
                });
            });

            formEl.submit();
        }
    }
}
</script>

@endsection
