@extends('layouts.dashboard')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">✏️ Editar Cliente</h1>

    <!-- Mensajes de validación -->
    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clients.update', $client) }}" method="POST" class="bg-white p-6 rounded shadow space-y-6">
        @csrf
        @method('PUT')

        <!-- Nombre y Teléfono -->
         <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
            <input type="text" name="nombre" value="{{ old('nombre', $client->nombre) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500"
                   required>
        </div>
        <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono', $client->telefono) }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
            </div>
</div>

        <!-- Documento y Correo -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Documento</label>
                <input type="text" name="documento" value="{{ old('documento', $client->documento) }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
            </div>
            <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Correo</label>
            <input type="email" name="email" value="{{ old('email', $client->email) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
        </div>
        </div>

        <!-- Dirección -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
            <input type="text" name="direccion" value="{{ old('direccion', $client->direccion) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
        </div>

        <!-- Botones -->
        <div class="flex flex-col sm:flex-row sm:justify-end sm:space-x-4 space-y-2 sm:space-y-0">
            <a href="{{ route('clients.index') }}"
               class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 text-center">
               ← Volver
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Guardar cambios
            </button>
        </div>
    </form>
</div>
@endsection
