<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::all();
        return view('locations.index', compact('locations'));
    }

    public function create()
    {
        return view('locations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:locations,name',
        ], [
            'name.unique' => 'El nombre de la ubicación ya está registrado.',
        ]);

        Location::create($request->all());

        return redirect()->route('locations.index')->with('success', 'Ubicación creada correctamente.');
    }

    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:locations,name,' . $location->id,
        ], [
            'name.unique' => 'El nombre de la ubicación ya está registrado.',
        ]);

        $location->update($request->all());

        return redirect()->route('locations.index')->with('success', 'Ubicación actualizada correctamente.');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return redirect()->route('locations.index')->with('success', 'Ubicación eliminada correctamente.');
    }
}
