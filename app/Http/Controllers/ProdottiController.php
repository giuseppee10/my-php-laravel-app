<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prodotto;

class ProdottiController extends Controller
{
    public function index()
    {
        $prodotti = Prodotto::orderBy('ProdottoID', 'asc')->get();
        return view('prodotti.index', compact('prodotti'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NomeProdotto' => 'required|string|max:150',
            'Prezzo' => 'required|numeric|min:0',
            'QuantitaDisponibile' => 'required|integer|min:0',
        ]);

        Prodotto::create($request->only(['NomeProdotto', 'Prezzo', 'QuantitaDisponibile']));

        return redirect()->route('prodotti.index')->with('success', 'Prodotto aggiunto con successo!');
    }

    public function update(Request $request, Prodotto $prodotto)
    {
        $request->validate([
            'NomeProdotto' => 'required|string|max:150',
            'Prezzo' => 'required|numeric|min:0',
            'QuantitaDisponibile' => 'required|integer|min:0',
        ]);

        $prodotto->update($request->only(['NomeProdotto', 'Prezzo', 'QuantitaDisponibile']));

        return redirect()->route('prodotti.index')->with('success', 'Prodotto aggiornato con successo!');
    }

    public function destroy(Prodotto $prodotto)
    {
        $prodotto->delete();
        return redirect()->route('prodotti.index')->with('success', 'Prodotto eliminato con successo!');
    }

    public function edit(Prodotto $prodotto)
    {
        return view('prodotti.edit', compact('prodotto'));
    }

}