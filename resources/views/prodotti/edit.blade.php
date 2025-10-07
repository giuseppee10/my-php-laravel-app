@extends('layouts.app')

@section('title', 'Modifica Prodotto')

@section('content')
<h1>Modifica Prodotto</h1>

<form action="{{ route('prodotti.update', $prodotto) }}" method="POST" class="form-section">
    @csrf
    @method('PUT')
    <div class="form-grid">
        <div>
            <label for="NomeProdotto"><strong>Nome Prodotto</strong></label>
            <input type="text" id="NomeProdotto" name="NomeProdotto" value="{{ old('NomeProdotto', $prodotto->NomeProdotto) }}" required>
        </div>
        <div>
            <label for="Prezzo"><strong>Prezzo (€)</strong></label>
            <input type="number" id="Prezzo" name="Prezzo" min="0" step="0.01" value="{{ old('Prezzo', $prodotto->Prezzo) }}" required>
        </div>
        <div>
            <label for="QuantitaDisponibile"><strong>Quantità Disponibile</strong></label>
            <input type="number" id="QuantitaDisponibile" name="QuantitaDisponibile" min="0" value="{{ old('QuantitaDisponibile', $prodotto->QuantitaDisponibile) }}" required>
        </div>
        <div class="full-width" style="text-align:center; margin-top:15px;">
            <button type="submit" class="add-button">Salva Modifiche</button>
            <a href="{{ route('prodotti.index') }}" class="home-button" style="margin-left:10px;">Annulla</a>
        </div>
    </div>
</form>
@endsection