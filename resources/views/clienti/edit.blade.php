@extends('layouts.app')

@section('title', 'Modifica Cliente')

@section('content')
<h1>Modifica Cliente</h1>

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

{{-- Messaggi di successo --}}
@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form action="{{ route('clienti.update', $cliente) }}" method="POST" class="form-section">
    @csrf
    @method('PUT')

    <div class="form-grid">
        <div>
            <label for="Nome"><strong>Nome</strong></label>
            <input type="text" id="Nome" name="Nome" value="{{ old('Nome', $cliente->Nome) }}" required>
        </div>

        <div>
            <label for="Cognome"><strong>Cognome</strong></label>
            <input type="text" id="Cognome" name="Cognome" value="{{ old('Cognome', $cliente->Cognome) }}" required>
        </div>

        <div>
            <label for="Email"><strong>Email</strong></label>
            <input type="email" id="Email" name="Email" value="{{ old('Email', $cliente->Email) }}" required>
        </div>

        <div class="full-width" style="text-align:center; margin-top:15px;">
            <button type="submit" class="add-button">Salva Modifiche</button>
            <a href="{{ route('clienti.index') }}" class="home-button" style="margin-left:10px;">Annulla</a>
        </div>
    </div>
</form>
@endsection