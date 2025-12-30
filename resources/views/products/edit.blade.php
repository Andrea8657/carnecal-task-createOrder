@extends('layouts.dashboard')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">✏️ Editar Producto</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-6 rounded shadow space-y-6">
        @csrf
        @method('PUT')

        <!-- Nombre -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
            <input type="text" name="nombre" value="{{ old('nombre', $product->nombre) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500" required>
        </div>

        <!-- Presentación -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Presentación *</label>
            <input type="text" name="presentacion" value="{{ old('presentacion', $product->presentacion) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500" required>
        </div>

        <!-- Descripción -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
            <textarea name="descripcion" rows="3"
                      class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">{{ old('descripcion', $product->descripcion) }}</textarea>
        </div>

        <!-- Precio, Precio Venta y Stock -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Precio Costo *</label>
                <input type="number" step="0.01" name="precio" value="{{ old('precio', $product->precio) }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Precio Venta *</label>
                <input type="number" step="0.01" name="precio_venta" value="{{ old('precio_venta', $product->precio_venta) }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Stock *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500" required>
            </div>
        </div>

        <!-- Subcategoría -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Subcategoría *</label>
            <select name="subcategory_id"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500" required>
                <option value="">Seleccione...</option>
                @foreach($subcategories as $subcategory)
                    <option value="{{ $subcategory->id }}"
                        @selected(old('subcategory_id', $product->subcategory_id) == $subcategory->id)>
                        {{ $subcategory->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Botones -->
        <div class="flex flex-col sm:flex-row sm:justify-end sm:space-x-4 space-y-2 sm:space-y-0">
            <a href="{{ route('products.index') }}"
               class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 text-center">← Volver</a>
            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Guardar cambios</button>
        </div>
    </form>
</div>
@endsection
