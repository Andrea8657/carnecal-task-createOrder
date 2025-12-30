@extends('layouts.dashboard')

@section('content')
<div class="max-w-6xl mx-auto" x-data="invForm()">
    <h1 class="text-2xl font-bold mb-6">➕ Nuevo Inventario</h1>

    <form method="POST" action="{{ route('inventory.store') }}" @submit.prevent="submitForm($event)">
        @csrf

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
            <input type="date" name="fecha" x-model="fecha"
                   class="border rounded w-full px-2 py-1" required>
        </div>

        <!-- Tabla de productos -->
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left">Producto</th>
                        <th class="px-3 py-2 text-left">Ubicación</th>
                        <th class="px-3 py-2 text-left">Peso Total</th>
                        <th class="px-3 py-2 text-right">Precio venta</th>
                        <th class="px-3 py-2 text-right">Valor total</th>
                        <th class="px-3 py-2 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(row, i) in items" :key="i">
                        <tr class="border-b">
                            <td class="px-3 py-2" x-text="row.product.nombre"></td>
                            <td class="px-3 py-2" x-text="row.location.name"></td>
                            <td class="px-3 py-2" x-text="`${row.cantidad} ${row.product.presentacion || ''}`"></td>
                            <td class="px-3 py-2 text-right"
                                x-text="Number(row.precio_venta).toLocaleString('es-CO',{style:'currency',currency:'COP'})">
                            </td>
                            <td class="px-3 py-2 text-right"
                                x-text="Number(row.valor_total).toLocaleString('es-CO',{style:'currency',currency:'COP'})">
                            </td>
                            <td class="px-3 py-2 text-center space-x-2">
                                <button type="button" class="text-green-600 hover:underline" @click="editRow(i)">Editar</button>
                                <button type="button" @click="removeRow(i)" class="text-red-600 hover:underline">Eliminar</button>
                            </td>
                        </tr>
                    </template>

                    <tr x-show="items.length === 0">
                        <td colspan="6" class="px-3 py-4 text-center text-sm text-gray-500">No hay productos agregados.</td>
                    </tr>
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="4" class="px-3 py-2 font-semibold text-right">Total inventario</td>
                        <td class="px-3 py-2 text-right font-bold"
                            x-text="total.toLocaleString('es-CO',{style:'currency',currency:'COP'})">
                        </td>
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
                Guardar
            </button>
        </div>
    </form>

    <!-- Modal -->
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

                <!-- Lista de sugerencias -->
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
</div>

<script>
function invForm() {
    return {
        fecha: '{{ date("Y-m-d") }}',
        items: [],
        total: 0,
        showModal: false,
        editIndex: null,
        form: { search: '', product: null, product_id: '', location_id: '', cantidad: 0, precio_venta: 0 },
        filteredProducts: [],
        products: Array.isArray(@json($products)) ? @json($products) : [],
        locations: Array.isArray(@json($locations)) ? @json($locations) : [],

        openModal() {
            console.log('Abriendo modal...');
            this.resetForm();
            this.showModal = true;
            this.editIndex = null;
        },

        closeModal() {
            this.showModal = false;
        },

        resetForm() {
            this.form = { search: '', product: null, product_id: '', location_id: '', cantidad: 0, precio_venta: 0 };
            this.filteredProducts = [];
        },

        filterProducts() {
            const q = (this.form.search || '').toString().trim().toLowerCase();
            if (!q) { this.filteredProducts = []; return; }
            this.filteredProducts = this.products.filter(p => (p.nombre || '').toLowerCase().includes(q));
        },

        selectProduct(prod) {
            this.form.product = prod;
            this.form.product_id = prod.id;
            this.form.search = prod.nombre;
            this.form.precio_venta = parseFloat(prod.precio) || 0;
            this.filteredProducts = [];
        },

        saveProduct() {
            if (!this.form.product) { alert('Seleccione un producto'); return; }
            if (!this.form.location_id) { alert('Seleccione una ubicación'); return; }
            if (!this.form.cantidad || this.form.cantidad <= 0) { alert('Ingrese cantidad válida'); return; }

            if (!Array.isArray(this.items)) this.items = [];

            const location = this.locations.find(l => l.id == this.form.location_id);
            if (!location) { alert('Ubicación no encontrada'); return; }

            const valor_total = Number(this.form.cantidad) * Number(this.form.precio_venta);

            if (this.editIndex !== null) {
                // Actualizar fila existente
                this.items[this.editIndex] = {
                    product: this.form.product,
                    product_id: this.form.product_id,
                    location: location,
                    location_id: this.form.location_id,
                    cantidad: Number(this.form.cantidad),
                    precio_venta: Number(this.form.precio_venta),
                    valor_total: Number(valor_total)
                };
            } else {
                // Verificar si ya existe el producto en la misma ubicación
                const existingIndex = this.items.findIndex(r =>
                    r.product_id === this.form.product_id && r.location_id == this.form.location_id
                );

                if (existingIndex !== -1) {
                    // Sumar cantidades y recalcular valor total
                    this.items[existingIndex].cantidad += Number(this.form.cantidad);
                    this.items[existingIndex].valor_total = this.items[existingIndex].cantidad * Number(this.form.precio_venta);
                } else {
                    // Agregar nuevo producto
                    this.items.push({
                        product: this.form.product,
                        product_id: this.form.product_id,
                        location: location,
                        location_id: this.form.location_id,
                        cantidad: Number(this.form.cantidad),
                        precio_venta: Number(this.form.precio_venta),
                        valor_total: Number(valor_total)
                    });
                }
            }

            this.recalcAll();
            this.closeModal();
            this.resetForm();
        },

        editRow(i) {
            const row = this.items[i];
            this.editIndex = i;
            this.form.product = row.product;
            this.form.product_id = row.product_id;
            this.form.search = row.product.nombre;
            this.form.location_id = row.location_id;
            this.form.cantidad = row.cantidad;
            this.form.precio_venta = row.precio_venta;
            this.showModal = true;
        },

        removeRow(i) {
            if (!confirm('Eliminar este producto?')) return;
            this.items.splice(i, 1);
            this.recalcAll();
        },

        recalcAll() {
            this.total = this.items.reduce((s, r) => s + Number(r.valor_total || 0), 0);
        },

        submitForm(e) {
            const formEl = e.target;
            if (this.items.length === 0) {
                alert('Debe agregar al menos un producto');
                return;
            }
            formEl.querySelectorAll('input[name^="items["]').forEach(n => n.remove());

            this.items.forEach((row, index) => {
                const fields = {
                    product_id: row.product_id,
                    location_id: row.location_id,
                    peso_total: row.cantidad,
                    precio_venta: row.precio_venta,
                };
                for (const key in fields) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `items[${index}][${key}]`;
                    input.value = fields[key];
                    formEl.appendChild(input);
                }
            });

            formEl.submit();
        }
    }
}

</script>
@endsection
