@extends('layout')

@section('contenu')
  <h1>Réservations</h1>

  <!-- reservation.js remplit les voitures libres et le prix -->
  <form method="post" action="/reservations" class="bloc grille">
    @csrf
    <label>Client
      <select name="id_client" required>
        @foreach ($clients as $client)
          <option value="{{ $client->id_client }}" @selected(old('id_client') == $client->id_client)>{{ $client->nom }} {{ $client->prenom }}</option>
        @endforeach
      </select>
    </label>
    <label>Début
      <input type="date" id="debut" name="date_debut" value="{{ old('date_debut') }}" min="{{ date('Y-m-d') }}" required>
    </label>
    <label>Fin
      <input type="date" id="fin" name="date_fin" value="{{ old('date_fin') }}" required>
    </label>
    <label>Voiture libre
      <select id="voiture" name="id_voiture" required></select>
    </label>
    <div class="actions">
      <p>Prix : <strong id="prix">Choisir les dates</strong></p>
      <button>Réserver</button>
    </div>
  </form>

  <div class="bloc">
    <!-- Liste des réservations, avec l'étape suivante -->
    <table>
      <tr>
        <th>Client</th>
        <th>Voiture</th>
        <th>Dates</th>
        <th>Prix</th>
        <th>Reste à payer</th>
        <th>Statut</th>
        <th>Action</th>
      </tr>
      @foreach ($reservations as $reservation)
        @php($adresse = '/reservations/'.$reservation->id_reservation)
        <tr>
          <td>{{ $reservation->client->nom }} {{ $reservation->client->prenom }}</td>
          <td>{{ $reservation->voiture->marque }} {{ $reservation->voiture->modele }}</td>
          <td>{{ date('d/m/Y', strtotime($reservation->date_debut)) }}<br>{{ date('d/m/Y', strtotime($reservation->date_fin)) }}</td>
          <td>{{ $reservation->montant_estime }} DH</td>
          <td>{{ $reservation->contrat ? $reservation->resteAPayer().' DH' : '' }}</td>
          <td><span class="statut" data-statut="{{ $reservation->statut }}">{{ $reservation->statut }}</span></td>
          <td>
            <!-- Étape 1 : signer le contrat, ou annuler -->
            @if ($reservation->statut == 'en attente')
              <details>
                <summary>Contrat</summary>
                <form method="post" action="{{ $adresse }}/contrat">
                  @csrf
                  <input type="number" step="0.01" name="montant_caution" placeholder="Caution" required>
                  <input name="conditions" placeholder="Conditions">
                  <button>Signer</button>
                </form>
              </details>
              <form method="post" action="{{ $adresse }}/annuler">
                @csrf
                <button class="supprimer">Annuler</button>
              </form>
            @endif

            <!-- Étape 2 : payer ce qui reste -->
            @if ($reservation->contrat && $reservation->resteAPayer() > 0)
              <details>
                <summary>Paiement</summary>
                <form method="post" action="{{ $adresse }}/paiement">
                  @csrf
                  <input type="number" step="0.01" name="montant" value="{{ $reservation->resteAPayer() }}" aria-label="Montant" required>
                  <select name="mode_paiement" aria-label="Mode de paiement">
                    <option>espèces</option>
                    <option>carte</option>
                    <option>virement</option>
                  </select>
                  <button>Payer</button>
                </form>
              </details>
            @endif

            <!-- Étape 3 : rendre la voiture -->
            @if ($reservation->statut == 'confirmée')
              <details>
                <summary>Retour</summary>
                <form method="post" action="{{ $adresse }}/retour">
                  @csrf
                  <input type="number" name="kilometrage_retour" placeholder="Kilométrage" min="{{ $reservation->voiture->kilometrage }}" required>
                  <input name="etat_voiture" placeholder="État de la voiture" required>
                  <input type="number" step="0.01" name="frais_supplementaires" value="0" aria-label="Frais supplémentaires" required>
                  <button>Rendre</button>
                </form>
              </details>
            @endif
          </td>
        </tr>
      @endforeach
    </table>
  </div>

  <script src="/reservation.js"></script>
@endsection
