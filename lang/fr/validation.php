<?php

// Les messages d'erreur des formulaires
// :attribute est remplacé par le nom du champ
return [
    'required' => 'Le champ :attribute est obligatoire.',
    'unique' => 'Cette valeur existe déjà : :attribute.',
    'exists' => 'Le choix est invalide : :attribute.',
    'in' => 'Le choix est invalide : :attribute.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'numeric' => 'Le champ :attribute doit être un nombre.',
    'date' => 'Le champ :attribute doit être une date.',
    'email' => 'L\'adresse email est invalide.',
    'after' => 'La date de fin doit être après la date de début.',
    'after_or_equal' => 'La date de début est déjà passée.',
    'min' => ['numeric' => 'Le champ :attribute doit être au moins :min.'],
    'max' => [
        'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
        'string' => 'Le champ :attribute est trop long.',
    ],
    'between' => ['numeric' => 'Le champ :attribute doit être entre :min et :max.'],

    // Les noms à afficher, quand celui du champ n'est pas clair
    'attributes' => [
        'annee' => 'année',
        'CIN' => 'CIN',
        'cout' => 'coût',
        'date_debut' => 'date de début',
        'date_entretien' => 'date de l\'entretien',
        'date_fin' => 'date de fin',
        'etat_voiture' => 'état de la voiture',
        'frais_supplementaires' => 'frais supplémentaires',
        'id_categorie' => 'catégorie',
        'id_client' => 'client',
        'id_voiture' => 'voiture',
        'kilometrage' => 'kilométrage',
        'kilometrage_retour' => 'kilométrage',
        'mode_paiement' => 'mode de paiement',
        'modele' => 'modèle',
        'montant_caution' => 'caution',
        'nom_categorie' => 'nom de la catégorie',
        'numero_permis' => 'numéro de permis',
        'password' => 'mot de passe',
        'prenom' => 'prénom',
        'prix_jour' => 'prix par jour',
        'telephone' => 'téléphone',
    ],
];
