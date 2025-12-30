@extends('layouts.dashboard')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📂 Categorías</h1>
        <a href="{{ route('categories.create') }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">➕ Nueva Categoría</a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Nombre</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($categories as $category)
                    <tr>
                        <td class="px-4 py-2">{{ $category->nombre }}</td>
                        <td class="px-4 py-2 flex space-x-2">
                            <a href="{{ route('categories.edit',$category) }}" class="text-blue-600 hover:underline">Editar</a>
                            <form method="POST" action="{{ route('categories.destroy',$category) }}" onsubmit="return confirm('¿Eliminar?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-center py-4 text-gray-500">No hay categorías.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
