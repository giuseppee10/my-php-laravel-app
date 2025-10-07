@extends('layouts.app')

@section('title', 'Gestione Clienti')

@section('content')
<h1>Gestione Clienti</h1>

{{-- Messaggi di successo --}}
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

{{-- Messaggi di errore --}}
@if ($errors->any())
    <div class="alert alert-error">
        <ul style="margin-left:18px;">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Form Aggiungi Cliente --}}
<form action="{{ route('clienti.store') }}" method="POST" class="form-section">
    @csrf
    <div class="form-grid">
        <div>
            <label for="Nome"><strong>Nome</strong></label>
            <input type="text" id="Nome" name="Nome" required>
        </div>
        <div>
            <label for="Cognome"><strong>Cognome</strong></label>
            <input type="text" id="Cognome" name="Cognome" required>
        </div>
        <div>
            <label for="Email"><strong>Email</strong></label>
            <input type="email" id="Email" name="Email" required>
        </div>
        <div class="full-width" style="text-align:center; margin-top:15px;">
            <button type="submit" class="add-button">Aggiungi Cliente</button>
        </div>
    </div>
</form>

{{-- Elenco Clienti --}}
<h2 style="text-align:center; margin-top:40px;">Elenco Clienti</h2>
@if($clienti->isEmpty())
    <p class="no-clients">Nessun cliente registrato.</p>
@else
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Cognome</th>
                <th>Email</th>
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
        @foreach($clienti as $cliente)
            <tr>
                <td data-label="ID">{{ $cliente->ClienteID }}</td>
                <td data-label="Nome">{{ $cliente->Nome }}</td>
                <td data-label="Cognome">{{ $cliente->Cognome }}</td>
                <td data-label="Email">{{ $cliente->Email }}</td>
                <td class="actions" data-label="Azioni">
                    <a href="{{ route('clienti.edit', $cliente) }}">Modifica</a>
                    <form action="{{ route('clienti.destroy', $cliente) }}" method="POST" style="display:inline;" onsubmit="return confirm('Vuoi davvero eliminare questo cliente?');">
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