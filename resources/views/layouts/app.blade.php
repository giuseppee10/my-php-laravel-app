<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title','E-commerce PHP')</title>
    <style>
        /* Reset & base */
        * { box-sizing:border-box; margin:0; padding:0; }
        body {
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
            color:#333; min-height:100vh; padding-bottom:40px;
        }
        .navbar { background:#004085; box-shadow:0 2px 8px rgba(0,64,133,.3); padding:12px 0; text-align:center; position:sticky; top:0; z-index:100; }
        .navbar a { color:#f8f9fa; font-weight:600; font-size:18px; padding:12px 24px; margin:0 8px; text-decoration:none; border-radius:6px; transition:.3s; display:inline-block; }
        .navbar a:hover, .navbar a:focus { background:#f8f9fa; color:#004085; outline:none; box-shadow:0 0 8px rgba(0,64,133,.5); }
        .container { max-width:1100px; margin:40px auto; background:#ffffffdd; padding:30px 40px; border-radius:15px; box-shadow:0 10px 30px rgba(0,0,0,.1); }
        h1 { font-size:2.8rem; font-weight:700; text-align:center; margin-bottom:30px; color:#002752; text-shadow:1px 1px 3px rgba(0,39,82,.3); }
        .add-button { display:block; width:max-content; margin:0 auto 30px; background:#28a745; color:#fff; font-weight:600; font-size:1.1rem; padding:12px 25px; border-radius:8px; text-decoration:none; box-shadow:0 4px 8px rgba(40,167,69,.3); transition:.3s; }
        .add-button:hover { background:#218838; box-shadow:0 6px 12px rgba(33,136,56,.5); }
        table { width:100%; border-collapse:separate; border-spacing:0 10px; margin-top:10px; font-size:1rem; color:#444; }
        th, td { padding:14px 18px; text-align:left; background:#fff; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,.05); }
        th { background:#e9ecef; color:#002752; font-weight:700; font-size:1.1rem; }
        .actions a { margin-right:12px; text-decoration:none; font-weight:600; color:#007bff; }
        .actions a.delete { color:#dc3545; }
        .no-clients { font-style:italic; color:#666; font-size:1.2rem; text-align:center; padding:40px 0; }
        .home-wrapper { text-align:center; margin-top:50px; }
        .home-button { display:inline-block; background:#007bff; color:#fff; font-weight:600; font-size:1.1rem; padding:12px 30px; border-radius:8px; text-decoration:none; box-shadow:0 4px 8px rgba(0,123,255,.3); transition:.3s; }
        .home-button:hover { background:#0056b3; box-shadow:0 6px 15px rgba(0,86,179,.5); }
        /* alerts */
        .alert { padding:12px 16px; border-radius:8px; margin-bottom:20px; }
        .alert-success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert-error { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
        /* responsive table */
        @media (max-width:720px){
            table, thead, tbody, th, td, tr { display:block; }
            thead tr { position:absolute; top:-9999px; left:-9999px; }
            tr { margin-bottom:15px; background:#fff; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,.1); padding:15px; }
            td { padding:12px 20px; border:none; position:relative; padding-left:50%; text-align:left; font-size:1rem; }
            td::before { position:absolute; top:12px; left:20px; width:45%; padding-right:10px; white-space:nowrap; font-weight:700; color:#002752; content:attr(data-label); }
            .actions a { margin-top:8px; display:inline-block; }
        }
        /* search */
        .search-bar { display:flex; justify-content:center; margin-bottom:25px; }
        .search-bar input[type=text]{ width:60%; padding:10px 15px; border:2px solid #007bff; border-radius:8px 0 0 8px; outline:none; font-size:1rem; }
        .search-bar button{ padding:10px 20px; border:none; background:#007bff; color:#fff; border-radius:0 8px 8px 0; cursor:pointer; font-weight:600; }
        .search-bar button:hover{ background:#0056b3; }
    </style>
    @stack('head')
</head>
<body>
    <div class="navbar">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ route('ordini.index') }}">Ordini</a>
        <a href="{{ route('clienti.index') }}">Clienti</a>
        <a href="{{ route('prodotti.index') }}">Prodotti</a>
    </div>


    <div class="container">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>