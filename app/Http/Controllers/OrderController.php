<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Client;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) // Inyectar Request
    {
        $query = Order::with('client', 'user');

        // Filtro por ID de Cliente
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        // Filtro por Estado
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtro por ID de Pedido
        if ($request->filled('order_id')) {
            $query->where('id', $request->order_id);
        }

        // Filtro por Rango de Fecha de Entrega
        if ($request->filled('start_date')) {
            $query->whereDate('fecha_entrega', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('fecha_entrega', '<=', $request->end_date);
        }

        // Ordenar por fecha de creación descendente
        $query->latest();

        // Aplicar paginación
        $orders = $query->paginate(10); // 10 pedidos por página

        // Obtener clientes para el filtro del frontend
        $clients = Client::all(['id', 'nombre']);

        // Retorna la vista de listado de pedidos, pasando los pedidos, clientes y parámetros de request para mantener el estado del filtro.
        return view('orders.index', compact('orders', 'clients', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Obtiene todos los clientes y productos de la base de datos.
        $clients = Client::all();
        $products = Product::all();
        // Retorna la vista de creación de pedidos, pasando los clientes y productos como variables.
        return view('orders.create', compact('clients', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        // La validación se ejecuta automáticamente a través de StoreOrderRequest.
        // Obtenemos los datos validados para mayor seguridad.
        $validated = $request->validated();

        try {
            // Inicia una transacción de base de datos para garantizar la integridad de los datos.
            DB::beginTransaction();

            // Crea un nuevo pedido con los datos validados.
            $order = Order::create([
                'client_id' => $validated['client_id'],
                'user_id' => auth()->id(),
                'fecha' => now(),
                'fecha_entrega' => $validated['delivery_date'] ?? null,
                'observacion' => $validated['observacion'] ?? null,
                'status' => 'pending',
                'total' => 0, // El total se calculará a continuación.
            ]);

            $total = 0;

            // Itera sobre los productos del pedido para crear los detalles del pedido.
            foreach ($validated['products'] as $product) {
                // TODO: La gestión de inventario (verificación y reducción de stock) debe implementarse aquí.
                // Por ahora, se omite para no interferir con otras partes del sistema.

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product['product_id'],
                    'cantidad' => $product['quantity'],
                    'precio_unitario' => $product['price'],
                    'presentacion' => $product['presentacion'], // Usar el valor del formulario
                ]);
                // Suma el subtotal del producto al total del pedido.
                $total += $product['quantity'] * $product['price'];
            }

            // Actualiza el total del pedido.
            $order->update(['total' => $total]);

            // Confirma la transacción.
            DB::commit();

            // Redirige al listado de pedidos con un mensaje de éxito.
            return redirect()->route('orders.index')->with('success', "Pedido #{$order->id} creado con éxito.");
        } catch (\Exception $e) {
            // En caso de error, revierte la transacción.
            DB::rollBack();
            // Redirige a la página anterior con un mensaje de error.
            return back()->withErrors(['error' => 'Ocurrió un error al crear el pedido. ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        // Carga las relaciones para tener acceso a los datos del cliente y los detalles del producto.
        $order->load('client', 'user', 'detalles.product');
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        // Carga los detalles para que podamos pasarlos a la vista de edición.
        $order->load('detalles.product');

        // Obtenemos todos los clientes y productos para los menús desplegables del formulario.
        $clients = Client::all();
        $products = Product::all();

        // Retornamos la vista de edición, pasando todos los datos necesarios.
        return view('orders.edit', compact('order', 'clients', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreOrderRequest $request, Order $order)
    {
        $validated = $request->validated();

        try {
            DB::beginTransaction();

            // 1. Actualizar los datos principales del pedido
            $order->update([
                'client_id' => $validated['client_id'],
                'fecha_entrega' => $validated['delivery_date'] ?? null,
                'observacion' => $validated['observacion'] ?? null,
            ]);

            // 2. Sincronizar los detalles del pedido
            // Borramos los detalles antiguos para evitar inconsistencias.
            $order->detalles()->delete();

            $total = 0;

            // 3. Creamos los nuevos detalles a partir de los datos del formulario
            foreach ($validated['products'] as $product) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product['product_id'],
                    'cantidad' => $product['quantity'],
                    'precio_unitario' => $product['price'],
                    'presentacion' => $product['presentacion'],
                ]);
                $total += $product['quantity'] * $product['price'];
            }

            // 4. Actualizamos el total final del pedido
            $order->update(['total' => $total]);

            DB::commit();

            return redirect()->route('orders.show', $order)->with('success', '¡Pedido actualizado con éxito!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ocurrió un error al actualizar el pedido: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Update the status of the specified order.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,completed,cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('orders.show', $order)->with('success', '¡Estado del pedido actualizado con éxito!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        try {
            $order->delete();
            return redirect()->route('orders.index')->with('success', "Pedido #{$order->id} ha sido eliminado con éxito.");
        } catch (\Exception $e) {
            return back()->with('error', 'Ocurrió un error al eliminar el pedido: ' . $e->getMessage());
        }
    }
}