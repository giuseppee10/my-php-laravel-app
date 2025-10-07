@extends('layouts.app')

@section('title','Gestione Ordini')

@section('content')
<h1>Gestione Ordini</h1>

@if (session('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-error">
        <ul style="margin-left:18px;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="search-bar">
    <form method="GET" action="{{ route('ordini.index') }}" style="display:flex;width:100%;justify-content:center;">
        <input type="text" name="search" placeholder="Cerca per cliente, prodotto o data..." value="{{ $search }}">
        <button type="submit">🔍 Cerca</button>
    </form>
</div>

{{-- Form Aggiungi / Modifica --}}
@php
    $isEdit = (bool) $edit;
@endphp

<form action="{{ $isEdit ? route('ordini.update', $edit->OrdineID) : route('ordini.store') }}" method="POST" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:40px;">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div>
        <label for="ClienteID"><strong>Cliente:</strong></label>
        <select id="ClienteID" name="ClienteID" required>
            <option value="">Seleziona Cliente</option>
            @foreach ($clienti as $c)
                <option value="{{ $c->ClienteID }}" @selected($isEdit && $edit->ClienteID == $c->ClienteID)>
                    {{ $c->Nome }} {{ $c->Cognome }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="ProdottoID"><strong>Prodotto:</strong></label>
        <select id="ProdottoID" name="ProdottoID" required>
            <option value="">Seleziona Prodotto</option>
            @foreach ($prodotti as $p)
                <option value="{{ $p->ProdottoID }}" data-quantita="{{ $p->QuantitaDisponibile }}" @selected($isEdit && $edit->ProdottoID == $p->ProdottoID)>
                    {{ $p->NomeProdotto }} (Disp: {{ $p->QuantitaDisponibile }})
                </option>
            @endforeach
        </select>
        <small id="prodotto-disponibilita" style="color:#666;"></small>
    </div>

    <div>
        <label for="Quantita"><strong>Quantità:</strong></label>
        <input type="number" id="Quantita" name="Quantita" min="1" value="{{ $isEdit ? $edit->Quantita : 1 }}" required>
    </div>

    <div>
        <label for="DataOrdine"><strong>Data Ordine:</strong></label>
        <input type="datetime-local" id="DataOrdine" name="DataOrdine" value="{{ $isEdit ? $edit->DataOrdine->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i') }}">
    </div>

    <div style="grid-column:1/3;text-align:center;margin-top:15px;">
        <button type="submit" class="add-button">
            {{ $isEdit ? 'Salva Modifiche Ordine' : 'Aggiungi Ordine' }}
        </button>
        @if ($isEdit)
            <a href="{{ route('ordini.index') }}" class="home-button" style="background-color:#6c757d;">Annulla</a>
        @endif
    </div>
</form>

{{-- Tabella Ordini --}}
@if ($ordini->count() === 0)
    <p class="no-clients">Nessun ordine trovato{{ $search ? " per '$search'" : "" }}.</p>
@else
    <table>
        <thead>
            <tr>
                <th>ID Ordine</th>
                <th>Cliente</th>
                <th>Prodotto</th>
                <th>Quantità</th>
                <th>Data Ordine</th>
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($ordini as $o)
            <tr>
                <td data-label="ID Ordine">{{ $o->OrdineID }}</td>
                <td data-label="Cliente">{{ $o->cliente?->Nome }} {{ $o->cliente?->Cognome }}</td>
                <td data-label="Prodotto">{{ $o->prodotto?->NomeProdotto }}</td>
                <td data-label="Quantità">{{ $o->Quantita }}</td>
                <td data-label="Data Ordine">{{ optional($o->DataOrdine)->format('Y-m-d H:i') }}</td>
                <td class="actions" data-label="Azioni">
                    <a href="{{ route('ordini.index', ['edit_id' => $o->OrdineID, 'search' => $search]) }}">Modifica</a>
                    <form action="{{ route('ordini.destroy', $o->OrdineID) }}" method="POST" style="display:inline" onsubmit="return confirm('Vuoi davvero eliminare questo ordine?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="actions a delete" style="background:none;border:none;color:#dc3545;cursor:pointer;font-weight:600;">Elimina</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div style="margin-top:20px;">
        {{ $ordini->links() }}
    </div>
@endif

<div class="home-wrapper">
    <a href="{{ route('dashboard') }}" class="home-button">Torna alla Home</a>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const prodottoSelect = document.getElementById('ProdottoID');
    const quantitaInput = document.getElementById('Quantita');
    const prodottoDisponibilita = document.getElementById('prodotto-disponibilita');

    function updateDisponibilita() {
        const opt = prodottoSelect.options[prodottoSelect.selectedIndex];
        const disp = opt ? opt.getAttribute('data-quantita') : null;
        if (disp !== null) {
            prodottoDisponibilita.textContent = `Disponibilità attuale: ${disp}`;
            quantitaInput.setAttribute('max', disp);
        } else {
            prodottoDisponibilita.textContent = '';
            quantitaInput.removeAttribute('max');
        }
    }

    prodottoSelect.addEventListener('change', updateDisponibilita);
    updateDisponibilita();
});
</script>
@endpush