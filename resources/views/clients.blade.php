@extends('layout')

@section('contenu')
  <h1>Clients</h1>

  <!-- Même formulaire pour ajouter et modifier -->
  <form method="post" action="/clients" class="bloc grille">
    @csrf
    <input type="hidden" name="id_client" value="{{ old('id_client', $client->id_client) }}">

    <!-- old() : garde la saisie si le formulaire est refusé -->
    <label>Nom
      <input name="nom" value="{{ old('nom', $client->nom) }}" required>
    </label>
    <label>Prénom
      <input name="prenom" value="{{ old('prenom', $client->prenom) }}" required>
    </label>
    <label>CIN
      <input name="CIN" value="{{ old('CIN', $client->CIN) }}" required>
    </label>
    <label>Numéro de permis
      <input name="numero_permis" value="{{ old('numero_permis', $client->numero_permis) }}" required>
    </label>
    <label>Téléphone
      <input name="telephone" value="{{ old('telephone', $client->telephone) }}" required>
    </label>
    <label>Email
      <input type="email" name="email" value="{{ old('email', $client->email) }}">
    </label>
    <label>Adresse
      <input name="adresse" value="{{ old('adresse', $client->adresse) }}">
    </label>

    <div class="actions">
      <button>{{ $client->exists ? 'Modifier' : 'Ajouter' }}</button>
      @if ($client->exists)
        <a href="/clients" class="bouton simple">Annuler</a>
      @endif
    </div>
  </form>

  <div class="bloc">
    <!-- Liste des clients -->
    <table>
      <tr>
        <th>Client</th>
        <th>CIN</th>
        <th>Permis</th>
        <th>Téléphone</th>
        <th>Email</th>
        <th>Adresse</th>
        <th></th>
      </tr>
      @foreach ($clients as $ligne)
        <tr>
          <td>{{ $ligne->nom }} {{ $ligne->prenom }}</td>
          <td>{{ $ligne->CIN }}</td>
          <td>{{ $ligne->numero_permis }}</td>
          <td>{{ $ligne->telephone }}</td>
          <td>{{ $ligne->email }}</td>
          <td>{{ $ligne->adresse }}</td>
          <td>
            <a href="/clients?modifier={{ $ligne->id_client }}" class="bouton simple">Modifier</a>
            <form method="post" action="/clients/{{ $ligne->id_client }}" onsubmit="return confirm('Supprimer ce client ?')">
              @csrf
              <!-- HTML n'a pas DELETE, Laravel le simule -->
              @method('delete')
              <button class="supprimer">Supprimer</button>
            </form>
          </td>
        </tr>
      @endforeach
    </table>
  </div>
@endsection
