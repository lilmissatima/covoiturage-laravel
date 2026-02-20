@extends('layouts.app')

@section('title','Trajets disponibles')

@section('content')
<div class="container">
    <h1>Trajets disponibles</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <ul>
        @forelse($trajets as $trajet)
            <li>
                <strong>Trajet :</strong>
                {{ $trajet->depart }} → {{ $trajet->destination }} |
                {{ $trajet->date_depart }} {{ $trajet->heure_depart }} <br>

                <strong>Conducteur :</strong>
                {{ $trajet->conducteur->name ?? 'Non défini' }} |
                {{ $trajet->conducteur->email ?? '' }} <br>

                <strong>Places :</strong> {{ $trajet->places_disponibles }} |
                <strong>Prix :</strong> {{ $trajet->prix }} MAD <br>

                <strong>Téléphone :</strong>
                <a href="tel:{{ $trajet->telephone }}">{{ $trajet->telephone }}</a> <br>

                <strong>Commentaire :</strong>
                {{ $trajet->commentaire }} <br><br>

                {{-- Bouton Réserver (passager) --}}
                @if(Auth::user()->role === 'passager')
                    <a href="{{ route('reservations.create', $trajet->id) }}" class="btn btn-primary">Réserver</a>
                    <a href="{{ route('evaluations.create', $trajet->id) }}" class="btn btn-secondary">Évaluer</a>
                @endif

                {{-- Boutons Conducteur : Annuler / Terminer --}}
                @if(Auth::user()->role === 'conducteur' && $trajet->conducteur_id === Auth::id() && $trajet->statut === 'Disponible')
                    <form method="POST" action="{{ route('trajets.annuler', $trajet->id) }}" style="display:inline">
                        @csrf
                        <button class="btn btn-danger btn-sm">Annuler le trajet</button>
                    </form>

                    <form method="POST" action="{{ route('trajets.terminer', $trajet->id) }}" style="display:inline">
                        @csrf
                        <button class="btn btn-success btn-sm">Terminer le trajet</button>
                    </form>
                @endif

            </li>
            <hr>
        @empty
            <li>Aucun trajet disponible.</li>
        @endforelse
    </ul>
</div>
@endsection
