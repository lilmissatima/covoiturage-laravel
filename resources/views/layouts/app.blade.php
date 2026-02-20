<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Covoiturage EMSI')</title>

    <!-- Bootstrap pour les boutons et badges -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Ton CSS perso -->
    <link rel="stylesheet" href="{{ asset('css/lakhor.css') }}?v={{ time() }}">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
</head>
<body>
    <header>
        <nav>
            <ul class="navbar">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('trajets.index') }}">Trajets</a></li>
                <li><a href="{{ route('trajets.create') }}">Créer un trajet</a></li>
                <li><a href="{{ route('reservations.index') }}">Mes Réservations</a></li>
            </ul>
        </nav>
    </header>

    <main class="container mt-4">
        @yield('content')
    </main>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    @yield('scripts')
</body>
</html>
