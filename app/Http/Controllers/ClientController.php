<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::all();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string|max:255',
            'documento' => 'nullable|string|max:50|unique:clients,documento',
            'telefono'  => 'nullable|string|max:50',
            'email'     => 'nullable|email',
            'direccion' => 'nullable|string|max:255',
        ], [
            'documento.unique' => 'El documento ya está registrado en otro cliente.',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')->with('success', 'Cliente creado correctamente.');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'nombre'    => 'required|string|max:255',
            'documento' => 'nullable|string|max:50|unique:clients,documento,' . $client->id,
            'telefono'  => 'nullable|string|max:50',
            'email'     => 'nullable|email',
            'direccion' => 'nullable|string|max:255',
        ], [
            'documento.unique' => 'El documento ya está registrado en otro cliente.',
        ]);

        $client->update($request->all());

        return redirect()->route('clients.index')->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Cliente eliminado correctamente.');
    }
}
