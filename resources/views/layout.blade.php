<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Location de voitures</title>
  <link rel="stylesheet" href="/style.css">
</head>
<body>
  <!-- Menu commun à toutes les pages -->
  <nav class="menu">
    <a href="/" class="marque">Location de voitures</a>
    <!-- auth : visible seulement quand on est connecté -->
    @auth
      <div>
        <a href="/voitures">Voitures</a>
        <a href="/clients">Clients</a>
        <a href="/reservations">Réservations</a>
        <form method="post" action="/deconnexion">
          @csrf
          <button>Déconnexion</button>
        </form>
      </div>
    @endauth
  </nav>

  <main>
    <!-- Message après une action réussie -->
    @if (session('message'))
      <div class="message">{{ session('message') }}</div>
    @endif

    <!-- Erreurs si le formulaire est refusé -->
    @foreach ($errors->all() as $erreur)
      <div class="message erreur">{{ $erreur }}</div>
    @endforeach

    <!-- Ici s'affiche le contenu de chaque page -->
    @yield('contenu')
  </main>
</body>
</html>
