<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use Illuminate\Support\Facades\DB;

class ClientiController extends Controller
{
    public function index()
    {
        $clienti = Cliente::orderBy('ClienteID', 'asc')->get();
        return view('clienti.index', compact('clienti'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nome' => 'required|string|max:100',
            'Cognome' => 'required|string|max:100',
            'Email' => 'required|email|max:150',
        ]);

        Cliente::create([
            'Nome' => $request->Nome,
            'Cognome' => $request->Cognome,
            'Email' => $request->Email,
            'DataRegistrazione' => now(),
        ]);

        return redirect()->route('clienti.index')->with('success', 'Cliente aggiunto con successo!');
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'Nome' => 'required|string|max:100',
            'Cognome' => 'required|string|max:100',
            'Email' => 'required|email|max:150',
        ]);

        $cliente->update($request->only(['Nome', 'Cognome', 'Email']));

        return redirect()->route('clienti.index')->with('success', 'Cliente aggiornato con successo!');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect()->route('clienti.index')->with('success', 'Cliente eliminato con successo!');
    }

    public function edit(Cliente $cliente)
    {
        return view('clienti.edit', compact('cliente'));
    }

}