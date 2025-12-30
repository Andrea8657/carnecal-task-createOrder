<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Validator;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('subcategory')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $subcategories = Subcategory::all();
        return view('products.create', compact('subcategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:products,nombre',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'subcategory_id' => 'required|exists:subcategories,id',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Producto creado correctamente.');
    }

    public function edit(Product $product)
    {
        $subcategories = Subcategory::all();
        return view('products.edit', compact('product', 'subcategories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:products,nombre',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'subcategory_id' => 'required|exists:subcategories,id',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Producto eliminado correctamente.');
    }
    public function export()
    {
        $products = Product::with('subcategory.category')->get()->map(function ($product) {
            return [
                'Nombre'        => $product->nombre,
                'Presentación'  => $product->presentacion,
                'Descripción'   => $product->descripcion,
                'Precio Costo'  => $product->precio,
                'Precio Venta'  => $product->precio_venta,
                'Stock'         => $product->stock,
                'Subcategoría'  => $product->subcategory->nombre ?? '-',
                'Categoría'     => $product->subcategory->category->nombre ?? '-',
            ];
        });

        // Exportar a storage
        $filePath = storage_path('app/productos.xlsx');
        (new \Rap2hpoutre\FastExcel\FastExcel($products))->export($filePath);

        // Retornar como descarga
        return response()->download($filePath)->deleteFileAfterSend(true);
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        $path = $request->file('file')->getRealPath();

        (new FastExcel)->import($path, function ($line) {
            // Validamos los datos del Excel
            $validator = Validator::make($line, [
                'Nombre'        => 'required|string|max:255',
                'Presentación'  => 'nullable|string|max:255',
                'Descripción'   => 'nullable|string',
                'Precio Costo'  => 'required|numeric|min:0',
                'Precio Venta'  => 'required|numeric|min:0',
                'Stock'         => 'required|integer|min:0',
                'Subcategoría'  => 'required|string|exists:subcategories,nombre',
            ]);

            if ($validator->fails()) {
                // Si falla validación, lo saltamos
                return null;
            }

            // Buscar subcategoría
            $subcategory = \App\Models\Subcategory::where('nombre', $line['Subcategoría'])->first();

            // Crear producto
            return \App\Models\Product::create([
                'nombre'        => $line['Nombre'],
                'presentacion'  => $line['Presentación'] ?? null,
                'descripcion'   => $line['Descripción'] ?? null,
                'precio'        => $line['Precio Costo'],
                'precio_venta'  => $line['Precio Venta'],
                'stock'         => $line['Stock'],
                'subcategory_id'=> $subcategory->id ?? null,
            ]);
        });

        return redirect()->route('products.index')->with('success', 'Productos importados correctamente.');
    }
}
