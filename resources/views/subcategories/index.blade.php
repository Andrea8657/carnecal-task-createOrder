@extends('layouts.dashboard')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">📑 Subcategorías</h1>
        <a href="{{ route('subcategories.create') }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">➕ Nueva Subcategoría</a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Nombre</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Categoría</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($subcategories as $subcategory)
                    <tr>
                        <td class="px-4 py-2">{{ $subcategory->nombre }}</td>
                        <td class="px-4 py-2">{{ $subcategory->category->nombre ?? '-' }}</td>
                        <td class="px-4 py-2 flex space-x-2">
                            <a href="{{ route('subcategories.edit',$subcategory) }}" class="text-blue-600 hover:underline">Editar</a>
                            <form method="POST" action="{{ route('subcategories.destroy',$subcategory) }}" onsubmit="return confirm('¿Eliminar?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center py-4 text-gray-500">No hay subcategorías.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
