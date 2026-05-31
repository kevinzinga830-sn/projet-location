@extends('layouts.app')

@section('content')

<h2>Modifier véhicule</h2>

<form action="{{ route('vehicules.update', $vehicule->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="mb-2">
        <label>Marque</label>
        <input type="text" name="marque" value="{{ $vehicule->marque }}" class="form-control">
    </div>

    <div class="mb-2">
        <label>Modèle</label>
        <input type="text" name="modele" value="{{ $vehicule->modele }}" class="form-control">
    </div>

    <div class="mb-2">
        <label>Immatriculation</label>
        <input type="text" name="immatriculation" value="{{ $vehicule->immatriculation }}" class="form-control">
    </div>

    <!-- STATUT -->
    <div class="mb-2">
        <label>Statut</label>
        <select name="statut" class="form-control">
            <option value="disponible" {{ $vehicule->statut == 'disponible' ? 'selected' : '' }}>
                Disponible
            </option>

            <option value="loué" {{ $vehicule->statut == 'loué' ? 'selected' : '' }}>
                Loué
            </option>

            <option value="vendu" {{ $vehicule->statut == 'vendu' ? 'selected' : '' }}>
                Vendu
            </option>
        </select>
    </div>

    <div class="mb-2">
        <label>Prix location</label>
        <input type="number" name="prix_location" value="{{ $vehicule->prix_location }}" class="form-control">
    </div>

    <div class="mb-2">
        <label>Prix vente</label>
        <input type="number" name="prix_vente" value="{{ $vehicule->prix_vente }}" class="form-control">
    </div>

    <div class="mb-2">
        <label>Image</label>
        <input type="file" name="image" class="form-control">

        @if($vehicule->image)
            <img src="{{ asset('storage/' . $vehicule->image) }}" width="100" class="mt-2">
        @endif
    </div>

    <button class="btn btn-primary">Modifier</button>

    <a href="{{ route('vehicules.index') }}" class="btn btn-secondary">
        Annuler
    </a>

</form>

@endsection