@extends('layouts.app')

@section('title', 'Mes Réservations')

@section('content')
<div class="container">
    <h1>Mes Réservations</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($reservations->isEmpty())
        <p>Vous n'avez aucune réservation.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Trajet</th>
                    <th>Date & Heure</th>
                    <th>Conducteur</th>
                    <th>Places réservées</th>
                    <th>Prix total</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservations as $reservation)
                    <tr>
                        <td>{{ $reservation->trajet->depart }} → {{ $reservation->trajet->destination }}</td>
                        <td>{{ $reservation->trajet->date_depart }} {{ $reservation->trajet->heure_depart }}</td>
                        <td>{{ $reservation->trajet->conducteur->name }} | {{ $reservation->trajet->conducteur->email }}</td>
                        <td>{{ $reservation->places_reservees }}</td>
                        <td>{{ number_format($reservation->places_reservees * $reservation->trajet->prix, 2) }} MAD</td>
                        <td>
                            @if($reservation->statut === 'active')
                                <span class="badge bg-primary">Active</span>
                            @elseif($reservation->statut === 'annulee')
                                <span class="badge bg-danger">Annulée</span>
                            @elseif($reservation->statut === 'terminee')
                                <span class="badge bg-success">Terminé</span>
                            @endif
                        </td>
                        <td>
                            {{-- Bouton annuler si actif --}}
                            @if($reservation->statut === 'active')
                                <form method="POST" action="{{ route('reservations.annuler', $reservation->id) }}" style="display:inline">
                                    @csrf
                                    <button class="btn btn-danger btn-sm">Annuler</button>
                                </form>
                            @endif

                            {{-- Bouton terminer si actif --}}
                            @if($reservation->statut === 'active')
                                <form method="POST" action="{{ route('reservations.terminer', $reservation->id) }}" style="display:inline">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Terminer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
