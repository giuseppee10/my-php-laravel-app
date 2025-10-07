@extends('layouts.app')

@section('title', 'Gestione Prodotti')

@section('content')
<h1>Gestione Prodotti</h1>

{{-- Messaggi di successo --}}
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Form Aggiungi Prodotto --}}
<form action="{{ route('prodotti.store') }}" method="POST" class="form-section">
    @csrf
    <div class="form-grid">
        <div>
            <label for="NomeProdotto"><strong>Nome Prodotto</strong></label>
            <input type="text" id="NomeProdotto" name="NomeProdotto" required>
        </div>
        <div>
            <label for="Prezzo"><strong>Prezzo (€)</strong></label>
            <input type="number" id="Prezzo" name="Prezzo" min="0" step="0.01" required>
        </div>
        <div>
            <label for="QuantitaDisponibile"><strong>Quantità Disponibile</strong></label>
            <input type="number" id="QuantitaDisponibile" name="QuantitaDisponibile" min="0" required>
        </div>
        <div class="full-width" style="text-align:center; margin-top:15px;">
            <button type="submit" class="add-button">Aggiungi Prodotto</button>
        </div>
    </div>
</form>

{{-- Elenco Prodotti --}}
<h2 style="text-align:center; margin-top:40px;">Elenco Prodotti</h2>
@if($prodotti->isEmpty())
    <p class="no-clients">Nessun prodotto disponibile.</p>
@else
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome Prodotto</th>
                <th>Prezzo (€)</th>
                <th>Quantità Disponibile</th>
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($prodotti as $prodotto)
            <tr>
                <td data-label="ID">{{ $prodotto->ProdottoID }}</td>
                <td data-label="Nome Prodotto">{{ $prodotto->NomeProdotto }}</td>
                <td data-label="Prezzo (€)">{{ number_format($prodotto->Prezzo, 2, ',', '.') }}</td>
                <td data-label="Quantità Disponibile">{{ $prodotto->QuantitaDisponibile }}</td>
                <td class="actions" data-label="Azioni">
                    <a href="{{ route('prodotti.edit', $prodotto) }}">Modifica</a>
                    <form action="{{ route('prodotti.destroy', $prodotto) }}" method="POST" style="display:inline;" onsubmit="return confirm('Eliminare questo prodotto?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn" style="background:none;border:none;color:#dc3545;cursor:pointer;font-weight:600;">Elimina</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif

<div class="home-wrapper">
    <a href="{{ route('dashboard') }}" class="home-button">Torna alla Home</a>
</div>
@endsection