<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Client;
use App\Models\Vehicule;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::with(['client', 'vehicule'])->latest()->get();
        return view('locations.index', compact('locations'));
    }

    public function create()
    {
        return view('locations.create', [
            'clients' => Client::all(),
            'vehicules' => Vehicule::where('statut', 'Disponible')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'vehicule_id' => 'required|array',
            'prix' => 'required|array',
            'aller' => 'required|array',
            'retour' => 'required|array',
        ]);

        $lastId = Location::max('id') ?? 0;
        $groupeId = 'FAC-' . date('Y') . '-' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);

        foreach ($request->vehicule_id as $index => $vId) {
            $start = Carbon::parse($request->aller[$index]);
            $end = Carbon::parse($request->retour[$index]);
            $jours = max(1, $start->diffInDays($end));
            $prix = (int) preg_replace('/[^0-9]/', '', $request->prix[$index]);

            Location::create([
                'groupe_id'     => $groupeId,
                'client_id'     => $request->client_id,
                'vehicule_id'   => $vId,
                'date_aller'    => $start->toDateString(),
                'heure_aller'   => $start->toTimeString(),
                'date_retour'   => $end->toDateString(),
                'heure_retour'  => $end->toTimeString(),
                'jours'         => $jours,
                'montant_un'    => $prix,
                'montant_total' => $prix * $jours,
                'statut'        => 'Loué'
            ]);
            
            Vehicule::where('id', $vId)->update(['statut' => 'Loué']);
        }

        return redirect()->route('locations.index')->with('success', 'Location enregistrée avec succès.');
    }

    public function edit($id)
    {
        return view('locations.edit', [
            'location' => Location::findOrFail($id),
            'clients' => Client::all(),
            'vehicules' => Vehicule::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $location = Location::findOrFail($id);
        
        $start = Carbon::parse($request->date_aller);
        $end = Carbon::parse($request->date_retour);
        $jours = max(1, $start->diffInDays($end));
        
        $location->update([
            'groupe_id'    => $request->groupe_id,
            'client_id'    => $request->client_id,
            'vehicule_id'  => $request->vehicule_id,
            'date_aller'   => $request->date_aller,
            'heure_aller'  => $request->heure_aller,
            'date_retour'  => $request->date_retour,
            'heure_retour' => $request->heure_retour,
            'jours'        => $jours,
            'montant_un'   => $request->montant_un,
            'montant_total'=> $request->montant_un * $jours,
            'statut'       => $request->statut
        ]);

        $statutVehicule = ($request->statut === 'Loué') ? 'Loué' : 'Disponible';
        Vehicule::where('id', $request->vehicule_id)->update(['statut' => $statutVehicule]);

        return redirect()->route('locations.index')->with('success', 'Mise à jour effectuée.');
    }

    public function facture($id)
    {
        $location = Location::with(['client', 'vehicule'])->findOrFail($id);
        
        // On récupère le groupe complet pour la facture
        $locations = Location::where('groupe_id', $location->groupe_id)->get();
        
        // On calcule les stats client
        $totalVehiculesLoues = Location::where('client_id', $location->client_id)->count();
        $montantTotalCumule = Location::where('client_id', $location->client_id)->sum('montant_total');

        return view('locations.facture', compact(
            'location', 
            'locations', 
            'totalVehiculesLoues', 
            'montantTotalCumule'
        ));
    }

    public function destroy($id)
    {
        $location = Location::findOrFail($id);
        $vId = $location->vehicule_id;

        $location->delete();
        Vehicule::where('id', $vId)->update(['statut' => 'Disponible']);

        return redirect()->route('locations.index')->with('success', 'Location supprimée et véhicule libéré.');
    }
}