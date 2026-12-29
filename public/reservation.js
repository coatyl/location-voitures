// Quand une date change : demande les voitures libres à l'API, puis affiche le prix

const debut = document.getElementById('debut');
const fin = document.getElementById('fin');
const liste = document.getElementById('voiture');
const prix = document.getElementById('prix');

async function chargerVoitures() {
  let voitures = [];
  // Dates valides : on demande à l'API
  if (debut.value && fin.value > debut.value) {
    const reponse = await fetch(`/api/voitures?debut=${debut.value}&fin=${fin.value}`);
    voitures = await reponse.json();
  }

  // On vide la liste, puis on la remplit
  liste.innerHTML = '';
  for (const voiture of voitures) {
    const option = new Option(`${voiture.marque} ${voiture.modele}`, voiture.id_voiture);
    option.dataset.prix = voiture.prix_jour;
    liste.add(option);
  }
  afficherPrix();
}

function afficherPrix() {
  const voiture = liste.selectedOptions[0];
  // Différence en millisecondes, convertie en jours
  const jours = (new Date(fin.value) - new Date(debut.value)) / (1000 * 60 * 60 * 24);
  prix.textContent = voiture ? `${jours * voiture.dataset.prix} DH` : 'Choisir les dates';
}

// On recalcule à chaque changement
debut.addEventListener('change', chargerVoitures);
fin.addEventListener('change', chargerVoitures);
liste.addEventListener('change', afficherPrix);
chargerVoitures();
