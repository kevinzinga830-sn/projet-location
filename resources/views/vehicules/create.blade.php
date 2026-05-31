@extends('layouts.app')

@section('content')

<h2>Ajouter un véhicule</h2>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form action="{{ route('vehicules.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-2">
        <label>Marque</label>
        <input type="text" name="marque" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Modèle</label>
        <input type="text" name="modele" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Immatriculation</label>
        <input type="text" name="immatriculation" class="form-control" required>
    </div>

    <!-- STATUT -->
    <div class="mb-2">
        <label>Statut</label>
        <select name="statut" class="form-control" required>
            <option value="disponible">Disponible</option>
            <option value="loué">Loué</option>
            <option value="vendu">Vendu</option>
        </select>
    </div>

    <div class="mb-2">
        <label>Prix location</label>
        <input type="number" name="prix_location" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Prix vente</label>
        <input type="number" name="prix_vente" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-success">Enregistrer</button>

    <a href="{{ route('vehicules.index') }}" class="btn btn-secondary">
        Annuler
    </a>

</form>

@endsection