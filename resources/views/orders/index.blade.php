@extends('layouts.app')

@section('content')
<div class="container mx-auto py-6">
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif

    <h1 class="text-3xl font-bold mb-10">Listado de Pedidos</h1>

    <div class="mb-8">
        <a href="{{ route('orders.create') }}" class="px-6 py-2.5 bg-red-600 text-white font-semibold text-base rounded-lg shadow-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200">Crear Pedido</a>
    </div>

    {{-- Formulario de Filtros --}}
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">Filtrar Pedidos</h2>
        <form method="GET" action="{{ route('orders.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                {{-- ID Pedido --}}
                <div>
                    <label for="order_id" class="block text-sm font-medium text-gray-700">ID Pedido</label>
                    <input type="text" name="order_id" id="order_id" value="{{ request('order_id') }}" placeholder="Ej: 123" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                </div>

                {{-- Cliente --}}
                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-700">Cliente</label>
                    <select name="client_id" id="client_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                        <option value="">Todos los Clientes</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>{{ $client->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Estado --}}
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Estado</label>
                    <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                        <option value="">Todos los Estados</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pendiente</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completado</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                </div>

                {{-- Fechas de Entrega --}}
                <div class="col-span-1 md:col-span-2 lg:col-span-3 xl:col-span-1 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700">Fecha Desde</label>
                        <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700">Fecha Hasta</label>
                        <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm">
                    </div>
                </div>
            </div>

            {{-- Botones de Acción --}}
            <div class="flex justify-end space-x-2 mt-4">
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd" />
                    </svg>
                    Aplicar Filtros
                </button>
                <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    Limpiar Filtros
                </a>
            </div>
        </form>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table style="min-width: 100%; width: 100%; background-color: white; border-collapse: collapse;">
            <thead style="background-color: #b91c1c; color: white;">
                <tr>
                    <th style="width: 5%; padding: 0.75rem 1rem; text-align: center; border-bottom: 1px solid #e5e7eb;"># Pedido</th>
                    <th style="width: 15%; padding: 0.75rem 1rem; text-align: center; border-bottom: 1px solid #e5e7eb;">Creado por</th>
                    <th style="width: 15%; padding: 0.75rem 1rem; text-align: center; border-bottom: 1px solid #e5e7eb;">Cliente</th>
                    <th style="width: 10%; padding: 0.75rem 1rem; text-align: center; border-bottom: 1px solid #e5e7eb;">Fecha Entrega</th>
                    <th style="width: 35%; padding: 0.75rem 1rem; text-align: center; border-bottom: 1px solid #e5e7eb;">Observación</th>
                    <th style="width: 13%; padding: 0.75rem 1rem; text-align: center; border-bottom: 1px solid #e5e7eb;">Estado</th>
                    <th style="width: 2%; padding: 0.75rem 1rem; text-align: right; border-bottom: 1px solid #e5e7eb;">Total</th>
                    <th style="width: 12%; padding: 0.75rem 1rem; text-align: center; border-bottom: 1px solid #e5e7eb;">Acciones</th>
                </tr>
            </thead>
            <tbody style="font-size: 1rem;">
                @foreach($orders as $order)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 0.75rem 1rem; text-align: center;">{{ $order->id }}</td>
                    <td style="padding: 0.75rem 1rem; text-align: center;">{{ $order->user->name ?? 'N/A' }}</td>
                    <td style="padding: 0.75rem 1rem; text-align: center;">{{ $order->client->nombre }}</td>
                    <td style="padding: 0.75rem 1rem; text-align: center;">{{ $order->fecha_entrega ? \Carbon\Carbon::parse($order->fecha_entrega)->format('d/m/Y') : '' }}</td>
                    <td style="padding: 0.75rem 1rem; text-align: center; word-break: break-word;">{{ $order->observacion }}</td>
                    <td style="padding: 0.75rem 1rem; text-align: center;">
                        <span style="font-weight: 600; padding: 0.25rem 0.5rem; font-size: 0.75rem; border-radius: 9999px;
                            @switch($order->status)
                                @case('pending') background-color: #fef3c7; color: #b45309; border: 1px solid #fcd34d; @break
                                @case('completed') background-color: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; @break
                                @case('cancelled') background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; @break
                                @default background-color: #f3f4f6; color: #4b5563; border: 1px solid #d1d5db;
                            @endswitch">
                            {{ match($order->status) {
                                'pending' => 'Pendiente',
                                'completed' => 'Completado',
                                'cancelled' => 'Cancelado',
                                default => ucfirst($order->status), // Fallback
                            } }}
                        </span>
                    </td>
                    <td style="padding: 0.75rem 1rem; text-align: right;">${{ number_format($order->total, 2) }}</td>
                    <td style="padding: 0.75rem 1rem; text-align: center;">
                        <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center px-2 py-1 border border-transparent text-xs leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">Ver</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Enlaces de Paginación --}}
    <div class="mt-8">
        {{ $orders->links() }}
    </div>

</div>
@endsection
