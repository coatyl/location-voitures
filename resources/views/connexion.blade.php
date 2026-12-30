@extends('layout')

@section('contenu')
  <h1>Connexion</h1>

  <!-- Vérifié par la méthode connecter du contrôleur Connexion -->
  <form method="post" action="/connexion" class="bloc connexion">
    @csrf
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <label>Mot de passe <input type="password" name="password" required></label>
    <button>Se connecter</button>
  </form>
@endsection
