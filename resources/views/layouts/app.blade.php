<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>LEVY-SERVICES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body { overflow-x: hidden; background: #f4f6fb; }
        
        /* SIDEBAR */
        .sidebar { width: 260px; height: 100vh; position: fixed; top: 0; left: 0; background: linear-gradient(180deg, #0d47a1, #b71c1c); color: white; padding: 20px; box-shadow: 3px 0 12px rgba(0,0,0,0.3); }
        .sidebar a { display: block; color: #ffffff; text-decoration: none; padding: 10px 12px; border-radius: 8px; margin-bottom: 6px; transition: 0.3s; font-weight: 500; }
        .sidebar a:hover { background: rgba(255,255,255,0.15); transform: translateX(5px); }
        .logo { width: 80px; border-radius: 12px; margin-bottom: 10px; border: 2px solid white; }
        .info-box { font-size: 13px; margin-top: 20px; color: #e0e0e0; border-top: 1px solid rgba(255,255,255,0.3); padding-top: 10px; }
        .logout-btn { width: 100%; background: #ff1744; border: none; padding: 10px; border-radius: 8px; color: white; font-weight: bold; transition: 0.3s; }
        .logout-btn:hover { background: #d50000; }

        /* CONTENU */
        .content { margin-left: 260px; padding: 25px; }

        /* STYLE MODERNE CARTES */
        .card {
            border-radius: 20px !important;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none !important;
            background: #ffffff;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }

        /* TYPOGRAPHIE */
        h2 { color: #1a237e; font-weight: 800 !important; }
        .text-muted { letter-spacing: 1px; text-transform: uppercase; }

        /* BOUTONS */
        .btn-primary {
            border-radius: 50px;
            padding: 10px 30px;
            background: linear-gradient(45deg, #0d47a1, #1976d2);
            border: none;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="text-center mb-3">
        <img src="{{ asset('logo.png') }}" class="logo">
        <h5 class="mt-2">LEVY-SERVICES</h5>
        <small>Location & Vente Véhicules</small>
    </div>
    <hr>
    <a href="{{ route('dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('clients.index') }}">👤 Clients</a>
    <a href="{{ route('vehicules.index') }}">🚙 Véhicules</a>
    <a href="{{ route('locations.index') }}">🚗 Locations</a>
    @if(Route::has('ventes.index'))
        <a href="{{ route('ventes.index') }}">💰 Ventes</a>
    @endif
    <hr>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">🔴 Déconnexion</button>
    </form>
    <div class="info-box">
        📞  +242 05 050 92 92<br>
        📧 levyservices@gmail.com
    </div>
</div>

<div class="content">
    @if(session('success')) 
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div> 
    @endif
    
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>