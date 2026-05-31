<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use App\Models\Client;
use App\Models\Location;
use App\Models\Vente;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'vehicules' => Vehicule::all(),
            'clients'   => Client::count(),
            'locations' => Location::count(),
            'ventes'    => Vente::count(),
            'revenu'    => (Vente::sum('prix_vente') ?? 0) + (Location::sum('montant_total') ?? 0)
        ]);
    }
}