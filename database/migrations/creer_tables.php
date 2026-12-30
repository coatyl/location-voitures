<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Les employés qui peuvent se connecter
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password');
        });

        // Ordre : une table vient après celles dont elle dépend
        Schema::create('categorie', function (Blueprint $table) {
            $table->id('id_categorie');
            $table->string('nom_categorie');
            $table->string('description')->nullable();
        });

        Schema::create('voiture', function (Blueprint $table) {
            $table->id('id_voiture');
            $table->string('marque');
            $table->string('modele');
            $table->string('immatriculation')->unique();
            $table->year('annee');
            $table->unsignedInteger('kilometrage')->default(0);
            $table->decimal('prix_jour', 8, 2);
            $table->string('statut')->default('disponible'); // disponible, louée, entretien
            // foreignId : clé étrangère
            $table->foreignId('id_categorie')->constrained('categorie', 'id_categorie');
        });

        Schema::create('client', function (Blueprint $table) {
            $table->id('id_client');
            $table->string('nom');
            $table->string('prenom');
            $table->string('CIN')->unique();
            $table->string('telephone');
            $table->string('email')->nullable();
            $table->string('adresse')->nullable();
            $table->string('numero_permis')->unique();
        });

        Schema::create('reservation', function (Blueprint $table) {
            $table->id('id_reservation');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('statut')->default('en attente'); // en attente, confirmée, terminée, annulée
            $table->decimal('montant_estime', 10, 2);
            $table->foreignId('id_client')->constrained('client', 'id_client');
            $table->foreignId('id_voiture')->constrained('voiture', 'id_voiture');
        });

        // unique : une réservation donne un seul contrat
        Schema::create('contrat_location', function (Blueprint $table) {
            $table->id('id_contrat');
            $table->date('date_signature');
            $table->decimal('montant_caution', 10, 2);
            $table->text('conditions')->nullable();
            $table->foreignId('id_reservation')->unique()->constrained('reservation', 'id_reservation');
        });

        Schema::create('paiement', function (Blueprint $table) {
            $table->id('id_paiement');
            $table->decimal('montant', 10, 2);
            $table->date('date_paiement');
            $table->string('mode_paiement'); // espèces, carte, virement
            $table->string('statut')->default('payé');
            $table->foreignId('id_contrat')->constrained('contrat_location', 'id_contrat');
        });

        // unique : un contrat a un seul retour
        Schema::create('retour_voiture', function (Blueprint $table) {
            $table->id('id_retour');
            $table->date('date_retour');
            $table->unsignedInteger('kilometrage_retour');
            $table->string('etat_voiture');
            $table->decimal('frais_supplementaires', 10, 2)->default(0);
            $table->foreignId('id_contrat')->unique()->constrained('contrat_location', 'id_contrat');
        });

        Schema::create('entretien', function (Blueprint $table) {
            $table->id('id_entretien');
            $table->date('date_entretien');
            $table->string('description');
            $table->decimal('cout', 10, 2);
            // cascade : supprimé avec la voiture
            $table->foreignId('id_voiture')->constrained('voiture', 'id_voiture')->cascadeOnDelete();
        });
    }

    // Annule tout, dans l'ordre inverse
    public function down(): void
    {
        Schema::dropIfExists('entretien');
        Schema::dropIfExists('retour_voiture');
        Schema::dropIfExists('paiement');
        Schema::dropIfExists('contrat_location');
        Schema::dropIfExists('reservation');
        Schema::dropIfExists('client');
        Schema::dropIfExists('voiture');
        Schema::dropIfExists('categorie');
        Schema::dropIfExists('users');
    }
};
