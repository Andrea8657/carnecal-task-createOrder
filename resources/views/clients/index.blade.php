@extends('layouts.dashboard')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">👥 Clientes</h1>
        <a href="{{ route('clients.create') }}" 
           class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
           ➕ Nuevo Cliente
        </a>
    </div>

    <!-- Mensajes de éxito -->
     @if(session('success'))
    <div 
        x-data="{ show: true }" 
        x-init="setTimeout(() => show = false, 5000)" 
        x-show="show"
        x-transition
        class="bg-green-100 text-green-800 p-4 rounded mb-4"
    >
        {{ session('success') }}
    </div>
@endif

    <!-- Tabla de clientes -->
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Nombre</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Documento</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Teléfono</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Correo</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($clients as $client)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $client->nombre }}</td>
                        <td class="px-4 py-2">{{ $client->documento }}</td>
                        <td class="px-4 py-2">{{ $client->telefono }}</td>
                        <td class="px-4 py-2">{{ $client->email }}</td>
                        <td class="px-4 py-2 flex space-x-2">
                            <a href="{{ route('clients.edit', $client) }}" 
                               class="text-blue-600 hover:underline">Editar</a>
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este cliente?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                            No hay clientes registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
