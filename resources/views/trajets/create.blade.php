@extends('layouts.app')

@section('title','Créer un trajet')

@section('content')
<div class="container">
    <h1>Proposer un trajet</h1>
    <form method="POST" action="{{ route('trajets.store') }}">
        @csrf

        <label>Quartier de départ</label>
        <select name="depart" id="depart" required>
            @foreach($quartiers as $quartier)
                <option value="{{ $quartier }}">{{ $quartier }}</option>
            @endforeach
        </select>

        <label>Destination</label>
        <select name="destination" required>
            @foreach($destinations as $destination)
                <option value="{{ $destination }}">{{ $destination }}</option>
            @endforeach
        </select>

        <label>Date de départ</label>
        <input type="date" name="date_depart" required>

        <label>Heure de départ</label>
        <input type="time" name="heure_depart" required>

        <label>Nombre de places</label>
        <input type="number" name="places_disponibles" min="1" max="4" required>

        <label>Prix par passager (MAD)</label>
        <input type="number" name="prix" min="0" required>

        <label>Commentaire</label>
        <textarea name="commentaire"></textarea>

        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone du conducteur</label>
            <input type="text" class="form-control" id="telephone" name="telephone" placeholder="Ex: 0601234567" value="{{ old('telephone') }}"required>
            @error('telephone')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

       
        <input type="hidden" name="lat" id="lat">
        <input type="hidden" name="lng" id="lng">

      
        <div id="map" style="height: 300px; margin-bottom:20px;"></div>

        <button type="submit" class="btn btn-success">Publier le trajet</button>
    </form>
</div>
@endsection

@section('scripts')

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    var initialLat = 31.6295;
    var initialLng = -7.9811;

 
    var map = L.map('map').setView([initialLat, initialLng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);


    var marker = L.marker([initialLat, initialLng], {draggable:true}).addTo(map);
    document.getElementById('lat').value = initialLat;
    document.getElementById('lng').value = initialLng;

    marker.on('dragend', function() {
        var latlng = marker.getLatLng();
        document.getElementById('lat').value = latlng.lat;
        document.getElementById('lng').value = latlng.lng;
    });

   
    var quartiers = {
        "Guéliz": [31.6300, -7.9880],
        "Hivernage": [31.6200, -7.9820],
        "Massira": [31.6250, -7.9800],
        "Daoudiat": [31.6350, -7.9750],
        "Agdal": [31.6500, -7.9700],
        "Sidi Youssef": [31.6400, -7.9850],
        "Mhamid": [31.6150, -7.9900],
        "Targa": [31.6450, -7.9600]
    };

    document.getElementById('depart').addEventListener('change', function() {
        var quartier = this.value;
        if(quartiers[quartier]){
            var coords = quartiers[quartier];
            marker.setLatLng(coords);
            map.setView(coords, 13);
            document.getElementById('lat').value = coords[0];
            document.getElementById('lng').value = coords[1];
        }
    });
});
</script>
@endsection
