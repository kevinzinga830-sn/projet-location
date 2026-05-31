<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->get();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
        ]);

        Client::create([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'telephone' => $request->telephone,
        ]);

        return redirect()->route('clients.index')
            ->with('success', 'Client ajouté avec succès');
    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'prenom' => 'required',
            'nom' => 'required',
            'telephone' => 'required',
        ]);

        $client = Client::findOrFail($id);

        $client->update([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'telephone' => $request->telephone,
        ]);

        return redirect()->route('clients.index')
            ->with('success', 'Client modifié avec succès');
    }

    public function destroy($id)
    {
        Client::findOrFail($id)->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé');
    }
}