<?php

namespace App\Http\Controllers;

use App\Models\Vente;

class FactureController extends Controller
{
    public function vente($id)
    {
        $vente = Vente::findOrFail($id);

        return view('factures.vente', compact('vente'));
    }
}