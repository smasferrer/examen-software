<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use Illuminate\Database\QueryException;

class ClientController extends Controller
{
    public function index()
    {
        $items = Client::latest('id')->paginate(10);
        return view('clientes.index', compact('items'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(StoreClientRequest $request)
    {
        Client::create($request->validated());
        return redirect()->route('clientes.index')->with('success','Cliente creado correctamente.');
    }

    public function show(Client $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Client $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(UpdateClientRequest $request, Client $cliente)
    {
        $cliente->update($request->validated());
        return redirect()->route('clientes.index')->with('success','Cliente actualizado correctamente.');
    }

    public function destroy(Client $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado');
    }
}
