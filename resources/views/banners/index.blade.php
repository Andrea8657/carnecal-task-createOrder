{{-- resources/views/banners/index.blade.php --}}
@extends('layouts.dashboard')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-6 gap-3">
        <h1 class="text-2xl font-bold">🖼️ Banners</h1>
        <a href="{{ route('banners.create') }}"
           class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-center">
            ➕ Nuevo Banner
        </a>
    </div>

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

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full bg-white rounded shadow overflow-hidden">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-6 py-3 text-sm font-medium text-gray-700">Nombre</th>
                    <th class="px-6 py-3 text-sm font-medium text-gray-700">Imagen</th>
                    <th class="px-6 py-3 text-sm font-medium text-gray-700">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-800">{{ $banner->nombre }}</td>
                    <td class="px-6 py-4">
                        @if($banner->imagen && file_exists(storage_path('app/public/' . $banner->imagen)))
                            <img src="{{ asset('storage/' . $banner->imagen) }}"
                                 alt="{{ $banner->nombre }}"
                                 class="w-full max-w-[200px] max-h-60 rounded object-contain border bg-gray-50">
                        @else
                            <span class="text-gray-400">Sin imagen</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 space-x-2 whitespace-nowrap">
                        <a href="{{ route('banners.edit', $banner) }}"
                           class="text-blue-600 hover:underline">Editar</a>
                        <form action="{{ route('banners.destroy', $banner) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                            No hay banners registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
