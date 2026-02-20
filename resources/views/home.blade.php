@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="container">
    <h1>Bienvenue sur le site de covoiturage</h1>

    @guest
    <p>Merci de vous connecter ou de créer un compte :</p>

    <button id="loginBtn" class="btn btn-primary">Se connecter</button>
    <button id="registerBtn" class="btn btn-success">Créer un compte</button>


    <div id="message" style="margin-top:20px; color:red;">
        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        @endif
    </div>


    <div id="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
        background: rgba(0,0,0,0.5); justify-content:center; align-items:center;">
        <div style="background:white; padding:20px; border-radius:8px; width:350px; text-align:center; position:relative;">
            <span id="closeModal" style="cursor:pointer; position:absolute; top:5px; right:10px; font-size:20px;">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>
    @else
        <p>Bonjour {{ Auth::user()->name }} !</p>
        @if(Auth::user()->role === 'conducteur')
            <a href="{{ route('trajets.create') }}">Créer un trajet</a>
        @else
            <a href="{{ route('trajets.index') }}">Voir les trajets disponibles</a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Se déconnecter</button>
        </form>
    @endguest
</div>
@endsection

@section('scripts')
<script>
    
document.addEventListener('DOMContentLoaded', function() {
    const loginBtn = document.getElementById('loginBtn');
    const registerBtn = document.getElementById('registerBtn');
    const modal = document.getElementById('modal');
    const modalContent = document.getElementById('modalContent');
    const closeModal = document.getElementById('closeModal');

    
    function showLoginForm() {
        modalContent.innerHTML = `
            <h3>Connexion</h3>
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div>
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div>
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit">Se connecter</button>
            </form>
        `;
        modal.style.display = 'flex';
    }

    function showRegisterForm() {
        modalContent.innerHTML = `
            <h3>Inscription</h3>
            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div>
                    <label>Nom</label>
                    <input type="text" name="name" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div>
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>
                <div>
                    <label>Confirmer mot de passe</label>
                    <input type="password" name="password_confirmation" required>
                </div>
                <div>
                    <label>Rôle</label>
                    <select name="role" required>
                        <option value="">Sélectionnez</option>
                        <option value="conducteur">Conducteur</option>
                        <option value="passager">Passager</option>
                    </select>
                </div>
                <button type="submit">S'inscrire</button>
            </form>
        `;
        modal.style.display = 'flex';
    }

    loginBtn.addEventListener('click', showLoginForm);
    registerBtn.addEventListener('click', showRegisterForm);

    closeModal.addEventListener('click', () => modal.style.display = 'none');
    window.addEventListener('click', (e) => { if(e.target === modal) modal.style.display = 'none'; });
});


</script>
@endsection
