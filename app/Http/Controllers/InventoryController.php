<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryProduct;
use App\Models\Product;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::orderBy('fecha', 'desc')->get();

        return view('inventory.index', compact('inventories'));
    }

    public function create()
    {
        $products   = Product::orderBy('nombre')->get(['id','nombre','precio', 'presentacion']); // si tienes 'precio' en products
        $locations  = Location::orderBy('name')->get(['id','name']);

        return view('inventory.create', compact('products', 'locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fecha'                     => ['required','date'],
            'items'                     => ['required','array','min:1'],
            'items.*.product_id'        => ['required','exists:products,id'],
            'items.*.location_id'       => ['required','exists:locations,id'],
            'items.*.peso_total'        => ['required','numeric','min:0.001'],
            'items.*.precio_venta'      => ['required','numeric','min:0'],
        ]);

        DB::transaction(function () use ($request) {
            $inventory = Inventory::create([
                'fecha' => $request->fecha,
                'valor_total' => 0,
            ]);

            $suma = 0;

            foreach ($request->items as $row) {
                $valorLinea = round($row['peso_total'] * $row['precio_venta'], 2);

                InventoryProduct::create([
                    'inventory_id' => $inventory->id,
                    'product_id'   => $row['product_id'],
                    'location_id'  => $row['location_id'],
                    'peso_total'   => $row['peso_total'],
                    'precio_venta' => $row['precio_venta'],
                    'valor_total'  => $valorLinea,
                ]);

                $suma += $valorLinea;
            }

            $inventory->update(['valor_total' => $suma]);
        });

        return redirect()->route('inventory.index')
            ->with('success', 'Inventario creado correctamente.');
    }

    public function edit(Inventory $inventory)
    {
        $inventory->load(['items.product', 'items.location']);
        $products   = Product::orderBy('nombre')->get(['id','nombre','precio','presentacion']);
        $locations  = Location::orderBy('name')->get(['id','name']);

        // Agrupamos items por producto y sumamos
        $items = $inventory->items
        ->groupBy('product_id')
        ->map(function ($group) {
            $producto = $group->first()->product;

            return [
                'inventory_id' => $group->first()->inventory_id,
                'product_id'   => $producto->id,
                'nombre'       => $producto->nombre,
                'presentacion' => $producto->presentacion,
                'peso_total'   => $group->sum('peso_total'),
                'precio_venta' => $producto->precio,
                'valor_total'  => $group->sum('valor_total'),
                'detalles'     => $group->map(function($g){
                    return [
                        'id'           => $g->id,
                        'location_id'  => $g->location_id,
                        'location'     => $g->location->name,
                        'peso_total'   => $g->peso_total,
                        'presentacion' => $g->product->presentacion,
                    ];
                })->toArray()
            ];
        })
        ->values()
        ->toArray();

        return view('inventory.edit', compact('inventory', 'products', 'locations', 'items'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'accion' => ['required', 'in:editar,mover'],
        ]);

        DB::transaction(function () use ($request, $inventory) {

            if ($request->accion === 'mover') {
                // 🔄 Lógica para mover producto
                $request->validate([
                    'product_id' => ['required','exists:products,id'],
                    'origen_id'  => ['required','exists:locations,id'],
                    'destino_id' => ['required','exists:locations,id','different:origen_id'],
                    'cantidad'   => ['required','numeric','min:0.001'],
                ]);

                // Buscar item origen
                $origen = $inventory->items()
                    ->where('product_id', $request->product_id)
                    ->where('location_id', $request->origen_id)
                    ->first();

                // Buscar item destino
                $destino = $inventory->items()
                    ->where('product_id', $request->product_id)
                    ->where('location_id', $request->destino_id)
                    ->first();

                if (!$origen || $origen->peso_total < $request->cantidad) {
                    throw new \Exception("No hay suficiente cantidad en la ubicación de origen.");
                }

                // Restar en origen
                $origen->update([
                    'peso_total'  => $origen->peso_total - $request->cantidad,
                    'valor_total' => round(($origen->peso_total - $request->cantidad) * $origen->precio_venta, 2),
                ]);

                // Sumar en destino
                if ($destino) {
                    $destino->update([
                        'peso_total'  => $destino->peso_total + $request->cantidad,
                        'valor_total' => round(($destino->peso_total + $request->cantidad) * $destino->precio_venta, 2),
                    ]);
                } else {
                    $inventory->items()->create([
                        'product_id'   => $request->product_id,
                        'location_id'  => $request->destino_id,
                        'peso_total'   => $request->cantidad,
                        'precio_venta' => $origen->precio_venta,
                        'valor_total'  => round($request->cantidad * $origen->precio_venta, 2),
                    ]);
                }

            } else {
                // ✏️ Lógica de editar (lo que ya tenías)
                $request->validate([
                    'fecha'                          => ['required','date'],
                    'items'                          => ['required','array','min:1'],
                    'items.*.product_id'             => ['required','exists:products,id'],
                    'items.*.precio_venta'           => ['required','numeric','min:0'],
                    'items.*.detalles'               => ['required','array','min:1'],
                    'items.*.detalles.*.location_id' => ['required','exists:locations,id'],
                    'items.*.detalles.*.peso_total'  => ['required','numeric','min:0.001'],
                ]);

                $inventory->update(['fecha' => $request->fecha]);

                foreach ($request->items as $row) {
                    foreach ($row['detalles'] as $detalle) {
                        if (!empty($detalle['id'])) {
                            $item = $inventory->items()->find($detalle['id']);
                            if ($item) {
                                $item->update([
                                    'product_id'   => $row['product_id'],
                                    'location_id'  => $detalle['location_id'],
                                    'peso_total'   => $detalle['peso_total'],
                                    'precio_venta' => $row['precio_venta'],
                                    'valor_total'  => round($detalle['peso_total'] * $row['precio_venta'], 2),
                                ]);
                            }
                        } else {
                            $item = $inventory->items()
                                ->where('product_id', $row['product_id'])
                                ->where('location_id', $detalle['location_id'])
                                ->first();

                            if ($item) {
                                $item->update([
                                    'peso_total'   => $detalle['peso_total'],
                                    'precio_venta' => $row['precio_venta'],
                                    'valor_total'  => round($detalle['peso_total'] * $row['precio_venta'], 2),
                                ]);
                            } else {
                                $inventory->items()->create([
                                    'product_id'   => $row['product_id'],
                                    'location_id'  => $detalle['location_id'],
                                    'peso_total'   => $detalle['peso_total'],
                                    'precio_venta' => $row['precio_venta'],
                                    'valor_total'  => round($detalle['peso_total'] * $row['precio_venta'], 2),
                                ]);
                            }
                        }
                    }
                }
            }

            // 🔎 Recalcular valor total siempre
            $suma = $inventory->items()->sum('valor_total');
            $inventory->update(['valor_total' => $suma]);
        });

        return redirect()->route('inventory.index')
            ->with('success', $request->accion === 'mover'
                ? 'Producto movido correctamente.'
                : 'Inventario actualizado correctamente.'
            );
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Inventario eliminado correctamente.');
    }

    public function destroyItem($inventoryId, $productId)
    {
        DB::transaction(function () use ($inventoryId, $productId) {
            // Eliminar todos los registros de ese producto en el inventario
            InventoryProduct::where('inventory_id', $inventoryId)
                ->where('product_id', $productId)
                ->delete();

            // Recalcular el valor_total del inventario
            $suma = InventoryProduct::where('inventory_id', $inventoryId)->sum('valor_total');

            Inventory::where('id', $inventoryId)->update(['valor_total' => $suma]);
        });

        return back()->with('success', 'Producto eliminado del inventario correctamente.');
    }
}
