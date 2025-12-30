<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index() {
        $banners = Banner::latest()->paginate(10);
        return view('banners.index', compact('banners'));
    }

    public function create() {
        return view('banners.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'nombre' => 'required|unique:banners,nombre',
            'imagen' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ], [
            'imagen.required' => 'La imagen es obligatoria.',
            'imagen.image' => 'El archivo debe ser una imagen válida.',
            'imagen.mimes' => 'La imagen debe estar en formato JPG o PNG.',
            'imagen.max' => 'La imagen no debe superar los 5 MB.',
        ]);

        $path = $request->file('imagen')->store('banners', 'public');

        Banner::create([
            'nombre' => $validated['nombre'],
            'imagen' => $path,
        ]);

        return redirect()->route('banners.index')->with('success', 'Banner creado con éxito');
    }

    public function edit(Banner $banner) {
        return view('banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner) {
        $validated = $request->validate([
            'nombre' => 'required|unique:banners,nombre,' . $banner->id,
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ], [
            'imagen.image' => 'El archivo debe ser una imagen válida.',
            'imagen.mimes' => 'La imagen debe estar en formato JPG o PNG.',
            'imagen.max' => 'La imagen no debe superar los 5 MB.',
        ]);

        $data = ['nombre' => $validated['nombre']];

        if ($request->hasFile('imagen')) {
            // eliminar la imagen anterior
            Storage::disk('public')->delete($banner->imagen);

            $path = $request->file('imagen')->store('banners', 'public');
            $data['imagen'] = $path;
        }

        $banner->update($data);

        return redirect()->route('banners.index')->with('success', 'Banner actualizado con éxito');
    }

    public function destroy(Banner $banner) {
        Storage::disk('public')->delete($banner->imagen);
        $banner->delete();

        return redirect()->route('banners.index')->with('success', 'Banner eliminado');
    }
}
