@extends('layouts.app')

@section('title', 'Évaluer le trajet')

@section('content')
<div class="container">
    <h1>Évaluer le trajet de {{ $trajet->conducteur->name }}</h1>

    @if ($errors->any())
        <div style="color:red">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('evaluations.store', $trajet->id) }}">
        @csrf

        <div>
            <label>Note (1 à 5) :</label>
            <input type="number" name="note" min="1" max="5" required>
        </div>

        <div>
            <label>Commentaire :</label>
            <textarea name="commentaire" rows="3" placeholder="Optionnel"></textarea>
        </div>

        <input type="hidden" name="type" value="conducteur">

        <button type="submit">Envoyer l'évaluation</button>
    </form>
</div>
@endsection
