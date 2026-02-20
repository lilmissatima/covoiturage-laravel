@extends('layouts.app')

@section('title', 'Réserver un trajet')

@section('content')
<div class="container">
    <h1>Réserver ce trajet</h1>

    <form method="POST" action="{{ route('reservations.store', $trajet->id) }}">
        @csrf

        <div>
            <label>Nombre de places à réserver :</label>
            <input type="number" name="places_reservees" min="1" max="{{ $trajet->places_disponibles }}" required>
        </div>

        <div>
            <label>Commentaire :</label>
            <textarea name="commentaire" rows="3" placeholder="Optionnel"></textarea>
        </div>

        <button type="submit">Réserver</button>
    </form>
</div>
@endsection
