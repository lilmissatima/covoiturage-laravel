@extends('layouts.app')

@section('title', 'Mes Évaluations')

@section('content')
<div class="container">
    <h1>Mes Évaluations</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($evaluations->isEmpty())
        <p>Vous n'avez encore évalué aucun conducteur.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Trajet</th>
                    <th>Conducteur</th>
                    <th>Note</th>
                    <th>Commentaire</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($evaluations as $evaluation)
                    <tr>
                        <td>{{ $evaluation->trajet->depart }} → {{ $evaluation->trajet->destination }}</td>
                        <td>{{ $evaluation->user->name }} | {{ $evaluation->user->email }}</td>
                        <td>{{ $evaluation->note }}/5</td>
                        <td>{{ $evaluation->commentaire ?? '-' }}</td>
                        <td>{{ $evaluation->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
