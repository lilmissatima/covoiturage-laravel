@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="container">
    <h1>Se connecter</h1>

   
    @if(session('error'))
        <div style="color:red; margin-bottom:10px;">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div style="color:red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label>Mot de passe</label>
            <input type="password" name="password" required>
            @error('password')
                <div style="color:red;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Se connecter</button>
    </form>
</div>
@endsection
