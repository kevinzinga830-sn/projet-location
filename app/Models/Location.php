<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'groupe_id',     // Ajoute ceci si tu utilises le numéro de facture
        'client_id',
        'vehicule_id',
        'date_aller',
        'heure_aller',   // <-- IL MANQUAIT ICI
        'date_retour',
        'heure_retour',  // <-- IL MANQUAIT ICI
        'jours',
        'montant_un',
        'montant_total',
        'statut'
    ];

    // CLIENT
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // VEHICULE
    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class);
    }
}