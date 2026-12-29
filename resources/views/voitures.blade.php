@extends('layout')

@section('contenu')
  <h1>Voitures</h1>

  <!-- Même formulaire pour ajouter et modifier -->
  <form method="post" action="/voitures" class="bloc grille">
    @csrf
    <input type="hidden" name="id_voiture" value="{{ old('id_voiture', $voiture->id_voiture) }}">

    <!-- old() : garde la saisie si le formulaire est refusé -->
    <label>Marque
      <input name="marque" value="{{ old('marque', $voiture->marque) }}" required>
    </label>
    <label>Modèle
      <input name="modele" value="{{ old('modele', $voiture->modele) }}" required>
    </label>
    <label>Immatriculation
      <input name="immatriculation" value="{{ old('immatriculation', $voiture->immatriculation) }}" required>
    </label>
    <label>Année
      <input type="number" name="annee" value="{{ old('annee', $voiture->annee) }}" required>
    </label>
    <label>Kilométrage
      <input type="number" name="kilometrage" value="{{ old('kilometrage', $voiture->kilometrage) }}" required>
    </label>
    <label>Prix par jour (DH)
      <input type="number" step="0.01" name="prix_jour" value="{{ old('prix_jour', $voiture->prix_jour) }}" required>
    </label>
    <label>Catégorie
      <select name="id_categorie">
        @foreach ($categories as $categorie)
          <option value="{{ $categorie->id_categorie }}" @selected(old('id_categorie', $voiture->id_categorie) == $categorie->id_categorie)>{{ $categorie->nom_categorie }}</option>
        @endforeach
      </select>
    </label>
    <label>Statut
      <select name="statut">
        @foreach (['disponible', 'louée', 'entretien'] as $statut)
          <option @selected(old('statut', $voiture->statut) == $statut)>{{ $statut }}</option>
        @endforeach
      </select>
    </label>

    <div class="actions">
      <button>{{ $voiture->exists ? 'Modifier' : 'Ajouter' }}</button>
      @if ($voiture->exists)
        <a href="/voitures" class="bouton simple">Annuler</a>
      @endif
    </div>
  </form>

  <div class="bloc">
    <!-- Liste des voitures -->
    <table>
      <tr>
        <th>Voiture</th>
        <th>Immatriculation</th>
        <th>Catégorie</th>
        <th>Kilométrage</th>
        <th>Prix par jour</th>
        <th>Statut</th>
        <th>Entretiens</th>
        <th></th>
      </tr>
      @foreach ($voitures as $ligne)
        <tr>
          <td>{{ $ligne->marque }} {{ $ligne->modele }} ({{ $ligne->annee }})</td>
          <td><span class="plaque">{{ $ligne->immatriculation }}</span></td>
          <td>{{ $ligne->categorie->nom_categorie }}</td>
          <td>{{ $ligne->kilometrage }} km</td>
          <td>{{ $ligne->prix_jour }} DH</td>
          <td><span class="statut" data-statut="{{ $ligne->statut }}">{{ $ligne->statut }}</span></td>
          <td>
            <!-- details : s'ouvre au clic, sans JavaScript -->
            <details>
              <summary>{{ $ligne->entretiens->count() }}</summary>
              @foreach ($ligne->entretiens as $entretien)
                <div>{{ $entretien->date_entretien }} : {{ $entretien->description }}, {{ $entretien->cout }} DH</div>
              @endforeach
              <form method="post" action="/voitures/{{ $ligne->id_voiture }}/entretiens">
                @csrf
                <input type="date" name="date_entretien" value="{{ date('Y-m-d') }}" aria-label="Date" required>
                <input name="description" placeholder="Description" required>
                <input type="number" step="0.01" name="cout" placeholder="Coût" required>
                <button>Ajouter</button>
              </form>
            </details>
          </td>
          <td>
            <a href="/voitures?modifier={{ $ligne->id_voiture }}" class="bouton simple">Modifier</a>
            <form method="post" action="/voitures/{{ $ligne->id_voiture }}" onsubmit="return confirm('Supprimer cette voiture ?')">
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

  <!-- Nouvelle catégorie -->
  <form method="post" action="/categories" class="bloc grille">
    @csrf
    <label>Nouvelle catégorie
      <input name="nom_categorie" required>
    </label>
    <label>Description
      <input name="description">
    </label>
    <div class="actions">
      <button>Ajouter</button>
    </div>
  </form>
@endsection
