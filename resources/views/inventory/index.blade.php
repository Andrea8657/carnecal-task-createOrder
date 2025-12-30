@extends('layouts.dashboard')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">📊 Inventarios</h1>

    @if(session('success'))
        <div x-data="{ show:true }" x-init="setTimeout(()=>show=false,3000)" x-show="show"
             class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4 flex justify-end">
        <a href="{{ route('inventory.create') }}"
           class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
            ➕ Nuevo Inventario
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Fecha</th>
                    <th class="px-4 py-2 text-right">Valor total</th>
                    <th class="px-4 py-2 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inventories as $inv)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($inv->fecha)->format('Y-m-d') }}</td>
                        <td class="px-4 py-2 text-right">${{ number_format($inv->valor_total, 2) }}</td>
                        <td class="px-4 py-2 text-center space-x-4">
                            <a href="{{ route('inventory.edit', $inv) }}" class="text-blue-600 hover:underline">Editar</a>
                            <form action="{{ route('inventory.destroy', $inv) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline"
                                        onclick="return confirm('¿Eliminar inventario?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">No hay inventarios.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
