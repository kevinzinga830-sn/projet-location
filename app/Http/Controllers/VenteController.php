<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vente;
use App\Models\Client;
use App\Models\Vehicule;

class VenteController extends Controller
{
    /**
     * LISTE DES VENTES
     */
    public function index()
    {
        $ventes = Vente::latest()->get();
        return view('ventes.index', compact('ventes'));
    }

    /**
     * FORMULAIRE CREATE
     */
    public function create()
    {
        return view('ventes.create', [
            'clients' => Client::all(),
            'vehicules' => Vehicule::all()
        ]);
    }

    /**
     * ENREGISTREMENT
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_client' => 'required|string|max:255',
            'marque_vehicule' => 'required|string|max:255',
            'modele_vehicule' => 'required|string|max:255',
            'prix_vente' => 'required|numeric|min:0',
            'date_heure_vente' => 'required|date',
            'vendeur_nom' => 'required|string|max:255',
            'vendeur_prenom' => 'required|string|max:255',
        ]);

        Vente::create([
            'nom_client' => $validated['nom_client'],
            'marque_vehicule' => $validated['marque_vehicule'],
            'modele_vehicule' => $validated['modele_vehicule'],
            'prix_vente' => $validated['prix_vente'],
            'date_heure_vente' => $validated['date_heure_vente'],
            'vendeur_nom' => $validated['vendeur_nom'],
            'vendeur_prenom' => $validated['vendeur_prenom'],
            'mode_paiement' => 'Non défini',
            'devise' => 'XOF',
        ]);

        return redirect()->route('ventes.index')
            ->with('success', 'Vente enregistrée avec succès');
    }

    /**
     * EDIT
     */
    public function edit($id)
    {
        $vente = Vente::findOrFail($id);

        return view('ventes.edit', [
            'vente' => $vente,
            'clients' => Client::all(),
            'vehicules' => Vehicule::all()
        ]);
    }

    /**
     * UPDATE
     */
    public function update(Request $request, $id)
    {
        $vente = Vente::findOrFail($id);

        $validated = $request->validate([
            'nom_client' => 'required|string|max:255',
            'marque_vehicule' => 'required|string|max:255',
            'modele_vehicule' => 'required|string|max:255',
            'prix_vente' => 'required|numeric|min:0',
            'date_heure_vente' => 'required|date',
            'vendeur_nom' => 'required|string|max:255',
            'vendeur_prenom' => 'required|string|max:255',
        ]);

        $vente->update($validated);

        return redirect()->route('ventes.index')
            ->with('success', 'Vente mise à jour avec succès');
    }

    /**
     * DELETE
     */
    public function destroy($id)
    {
        Vente::destroy($id);

        return back()->with('success', 'Vente supprimée avec succès');
    }
}