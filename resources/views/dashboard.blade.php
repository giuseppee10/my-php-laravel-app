@extends('layouts.app')

@section('title','Dashboard - E-commerce PHP')

@section('content')
<h1>Dashboard E-commerce</h1>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:25px;margin-top:40px;">
    <div class="card"><h2 style="font-size:2.2rem;color:#004085;margin-bottom:10px;">{{ $totClienti }}</h2><p>Clienti Registrati</p></div>
    <div class="card"><h2 style="font-size:2.2rem;color:#004085;margin-bottom:10px;">{{ $totProdotti }}</h2><p>Prodotti Totali</p></div>
    <div class="card"><h2 style="font-size:2.2rem;color:#004085;margin-bottom:10px;">{{ $totOrdini }}</h2><p>Ordini Effettuati</p></div>
    <div class="card"><h2 style="font-size:2.2rem;color:#004085;margin-bottom:10px;">{{ $totQuantita }}</h2><p>Articoli Venduti</p></div>
</div>

<div class="home-wrapper" style="margin-top:40px;">
    <a href="{{ route('ordini.index') }}" class="home-button">Vai a Gestione Ordini</a>
</div>
@endsection