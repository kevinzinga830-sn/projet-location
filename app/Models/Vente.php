<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
   protected $fillable = [
    'nom_client',
    'marque_vehicule',
    'modele_vehicule',
    'prix_vente',
    'date_heure_vente',
    'vendeur_nom',
    'vendeur_prenom',
    'mode_paiement',
    'devise',
];
}