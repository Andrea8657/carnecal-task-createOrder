<?php

namespace App\Http\Controllers;

use App\Models\Subcategory;
use App\Models\Category;
use Illuminate\Http\Request;

class SubcategoryController extends Controller
{
    public function index()
    {
        $subcategories = Subcategory::with('category')->get();
        return view('subcategories.index', compact('subcategories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('subcategories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:subcategories,nombre,NULL,id,category_id,' . $request->category_id,
            'category_id' => 'required|exists:categories,id',
        ]);

        Subcategory::create($request->only('nombre', 'category_id'));

        return redirect()->route('subcategories.index')->with('success', 'Subcategoría creada correctamente.');
    }

    public function edit(Subcategory $subcategory)
    {
        $categories = Category::all();
        return view('subcategories.edit', compact('subcategory', 'categories'));
    }

    public function update(Request $request, Subcategory $subcategory)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:subcategories,nombre,NULL,id,category_id,' . $request->category_id,
            'category_id' => 'required|exists:categories,id',
        ]);

        $subcategory->update($request->only('nombre', 'category_id'));

        return redirect()->route('subcategories.index')->with('success', 'Subcategoría actualizada correctamente.');
    }

    public function destroy(Subcategory $subcategory)
    {
        $subcategory->delete();

        return redirect()->route('subcategories.index')->with('success', 'Subcategoría eliminada correctamente.');
    }
}
