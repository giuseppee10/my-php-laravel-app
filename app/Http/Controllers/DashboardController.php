<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Prodotto;
use App\Models\Ordine;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totClienti'  => Cliente::count(),
            'totProdotti' => Prodotto::count(),
            'totOrdini'   => Ordine::count(),
            'totQuantita' => (int) Ordine::sum('Quantita'),
        ]);
    }
}