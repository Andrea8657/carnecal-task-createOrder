@extends('layouts.dashboard')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📍 Ubicaciones</h1>
        <a href="{{ route('locations.create') }}"
           class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
           ➕ Nueva Ubicación
        </a>
    </div>

    <!-- Mensaje de éxito -->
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

    <!-- Tabla de ubicaciones -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Nombre</th>
                    <th class="px-4 py-2 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($locations as $location)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $location->name }}</td>
                        <td class="px-4 py-2 text-center space-x-4">
                            <!-- Editar -->
                            <a href="{{ route('locations.edit', $location) }}"
                               class="text-blue-600 hover:underline">
                                Editar
                            </a>
                            <!-- Eliminar -->
                            <form action="{{ route('locations.destroy', $location) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('¿Eliminar esta ubicación?')"
                                        class="text-red-600 hover:underline">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-4 py-2 text-center text-gray-500">
                            No hay ubicaciones registradas
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
