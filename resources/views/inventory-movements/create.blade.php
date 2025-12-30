@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">Crear Movimiento de Inventario</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">¡Error!</strong>
            <span class="block sm:inline">Por favor, corrige los siguientes errores:</span>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('inventory-movements.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-4">
                <label for="product_id" class="block">Producto *</label>
                <select name="product_id" id="product_id" class="w-full border px-3 py-2 rounded" required>
                    <option value="">Seleccione un producto</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="location_id" class="block">Ubicación *</label>
                <select name="location_id" id="location_id" class="w-full border px-3 py-2 rounded" required>
                    <option value="">Seleccione una ubicación</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->id }}">{{ $location->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label for="quantity" class="block">Cantidad *</label>
                <input type="number" name="quantity" id="quantity" class="w-full border px-3 py-2 rounded" required min="0.01" step="0.01">
            </div>
            <div class="mb-4">
                <label for="type" class="block">Tipo de Movimiento *</label>
                <select name="type" id="type" class="w-full border px-3 py-2 rounded" required>
                    <option value="entry">Entrada</option>
                    <option value="exit">Salida</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="date" class="block">Fecha *</label>
                <input type="date" name="date" id="date" class="w-full border px-3 py-2 rounded" required>
            </div>
            <div class="mb-4 md:col-span-2">
                <label for="description" class="block">Descripción</label>
                <textarea name="description" id="description" class="w-full border px-3 py-2 rounded"></textarea>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Guardar Movimiento</button>
            <a href="{{ route('inventory-movements.index') }}" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">Cancelar</a>
        </div>
    </form>
</div>
@endsection
