@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="container">
    <h1>Créer un compte</h1>
    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div>
            <label>Nom</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>
        <div>
            <label>Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" required>
        </div>
        <div>
            <label>Je suis :</label>
            <select name="role" required>
                <option value="conducteur">Conducteur</option>
                <option value="passager">Passager</option>
            </select>
        </div>
        <button type="submit">S’inscrire</button>
    </form>
</div>
@endsection
