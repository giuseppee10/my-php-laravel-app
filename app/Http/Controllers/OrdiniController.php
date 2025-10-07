<?php

namespace App\Http\Controllers;

use App\Models\Ordine;
use App\Models\Cliente;
use App\Models\Prodotto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdiniController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));

        $query = Ordine::query()
            ->with(['cliente','prodotto'])
            ->orderByDesc('DataOrdine')
            ->orderByDesc('OrdineID');

        if ($search !== '') {
            $like = "%{$search}%";
            $query->where(function($q) use ($like) {
                $q->whereHas('cliente', function($qc) use ($like) {
                    $qc->where('Nome','like',$like)
                       ->orWhere('Cognome','like',$like);
                })->orWhereHas('prodotto', function($qp) use ($like) {
                    $qp->where('NomeProdotto','like',$like);
                })->orWhere(DB::raw('DATE(`DataOrdine`)'),'like',$like);
            });
        }

        $ordini   = $query->paginate(12)->withQueryString();
        $clienti  = Cliente::orderBy('Nome')->orderBy('Cognome')->get();
        $prodotti = Prodotto::orderBy('NomeProdotto')->get();

        // se è presente edit_id, prendo l’ordine (per form di modifica)
        $edit = null;
        if ($request->has('edit_id') && ctype_digit($request->get('edit_id'))) {
            $edit = Ordine::find($request->get('edit_id'));
        }

        return view('ordini.index', compact('ordini','clienti','prodotti','search','edit'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ClienteID'  => 'required|integer|min:1|exists:Clienti,ClienteID',
            'ProdottoID' => 'required|integer|min:1|exists:Prodotti,ProdottoID',
            'Quantita'   => 'required|integer|min:1',
            'DataOrdine' => 'nullable|date',
        ]);

        $data['DataOrdine'] = $data['DataOrdine'] ?? now();

        DB::transaction(function() use ($data) {
            Ordine::create($data);
            // aggiorna stock
            DB::table('Prodotti')
                ->where('ProdottoID', $data['ProdottoID'])
                ->decrement('QuantitaDisponibile', $data['Quantita']);
        });

        return back()->with('message','Ordine aggiunto con successo!');
    }

    public function update(Request $request, $ordineId)
    {
        $ordine = Ordine::findOrFail($ordineId);

        $data = $request->validate([
            'ClienteID'  => 'required|integer|min:1|exists:Clienti,ClienteID',
            'ProdottoID' => 'required|integer|min:1|exists:Prodotti,ProdottoID',
            'Quantita'   => 'required|integer|min:1',
            'DataOrdine' => 'nullable|date',
        ]);

        // Nota: per semplicità non ricalcoliamo lo stock (come nel tuo codice)
        $ordine->update($data);

        return back()->with('message', "Ordine ID {$ordine->OrdineID} aggiornato con successo!");
    }

    public function destroy($ordineId)
    {
        $ordine = Ordine::findOrFail($ordineId);

        DB::transaction(function() use ($ordine) {
            // ripristina stock prima di cancellare
            DB::table('Prodotti')
                ->where('ProdottoID', $ordine->ProdottoID)
                ->increment('QuantitaDisponibile', $ordine->Quantita);

            $ordine->delete();
        });

        return back()->with('message', "Ordine ID {$ordineId} eliminato con successo!");
    }
}