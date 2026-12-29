@extends('layout')

@section('contenu')
  <h1>L'agence aujourd'hui</h1>

  <!-- %03d : trois chiffres, 7 s'affiche 007 -->
  <div class="grille">
    <div class="bloc">
      <h2>Voitures disponibles</h2>
      <div class="compteur">{{ sprintf('%03d', $voituresDisponibles) }}</div>
      <a href="/voitures" class="bouton">Voir</a>
    </div>

    <div class="bloc">
      <h2>Locations en cours</h2>
      <div class="compteur">{{ sprintf('%03d', $locationsEnCours) }}</div>
      <a href="/reservations" class="bouton">Voir</a>
    </div>

    <div class="bloc">
      <h2>Clients</h2>
      <div class="compteur">{{ sprintf('%03d', $nombreClients) }}</div>
      <a href="/clients" class="bouton">Voir</a>
    </div>
  </div>
@endsection
