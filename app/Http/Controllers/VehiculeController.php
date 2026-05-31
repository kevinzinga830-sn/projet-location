<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicule;
use Illuminate\Support\Facades\Storage;

class VehiculeController extends Controller
{
    public function index()
    {
        $vehicules = Vehicule::latest()->get();
        return view('vehicules.index', compact('vehicules'));
    }

    public function create()
    {
        return view('vehicules.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'marque' => 'required',
            'modele' => 'required',
            'immatriculation' => 'required',
            'statut' => 'required',
            'prix_location' => 'required',
            'prix_vente' => 'required',
            'image' => 'nullable|image'
        ]);

        if (Vehicule::where('immatriculation', $request->immatriculation)->exists()) {
            return back()->with('error', 'Immatriculation existe déjà');
        }

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('vehicules', 'public');
        }

        Vehicule::create([
            'marque' => $request->marque,
            'modele' => $request->modele,
            'immatriculation' => $request->immatriculation,
            'statut' => $request->statut,
            'prix_location' => $request->prix_location,
            'prix_vente' => $request->prix_vente,
            'image' => $imagePath
        ]);

        return redirect()->route('vehicules.index')
            ->with('success', 'Véhicule ajouté');
    }

    public function edit($id)
    {
        $vehicule = Vehicule::findOrFail($id);
        return view('vehicules.edit', compact('vehicule'));
    }

    public function update(Request $request, $id)
    {
        $vehicule = Vehicule::findOrFail($id);

        $request->validate([
            'marque' => 'required',
            'modele' => 'required',
            'immatriculation' => 'required',
            'statut' => 'required',
            'prix_location' => 'required',
            'prix_vente' => 'required',
            'image' => 'nullable|image'
        ]);

        if ($request->hasFile('image')) {

            // supprimer ancienne image
            if ($vehicule->image && Storage::disk('public')->exists($vehicule->image)) {
                Storage::disk('public')->delete($vehicule->image);
            }

            $vehicule->image = $request->file('image')->store('vehicules', 'public');
        }

        $vehicule->update([
            'marque' => $request->marque,
            'modele' => $request->modele,
            'immatriculation' => $request->immatriculation,
            'statut' => $request->statut,
            'prix_location' => $request->prix_location,
            'prix_vente' => $request->prix_vente,
            'image' => $vehicule->image
        ]);

        return redirect()->route('vehicules.index')
            ->with('success', 'Véhicule modifié');
    }

    public function destroy($id)
    {
        $vehicule = Vehicule::findOrFail($id);

        if ($vehicule->image && Storage::disk('public')->exists($vehicule->image)) {
            Storage::disk('public')->delete($vehicule->image);
        }

        $vehicule->delete();

        return back()->with('success', 'Véhicule supprimé');
    }
}