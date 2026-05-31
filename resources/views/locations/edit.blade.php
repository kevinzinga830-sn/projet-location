@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">✏️ Modifier la Location</h2>
        <a href="{{ route('locations.index') }}" class="btn btn-secondary">← Retour</a>
    </div>

    <div class="card shadow border-0">
        <div class="card-body">

            <form action="{{ route('locations.update', $location->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="fw-bold">Numéro de Facture</label>
                    <input type="text" name="groupe_id" class="form-control" value="{{ $location->groupe_id }}" readonly>
                </div>

                <div class="mb-3">
                    <label>Client</label>
                    <select name="client_id" class="form-control" required>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ $location->client_id == $client->id ? 'selected' : '' }}>
                                {{ $client->nom }} {{ $client->prenom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Véhicule</label>
                    <select name="vehicule_id" class="form-control" required>
                        @foreach($vehicules as $vehicule)
                            <option value="{{ $vehicule->id }}" {{ $location->vehicule_id == $vehicule->id ? 'selected' : '' }}>
                                {{ $vehicule->marque }} {{ $vehicule->modele }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Date Aller</label>
                        <input type="date" name="date_aller" class="form-control" value="{{ $location->date_aller }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Heure Aller</label>
                        <input type="time" name="heure_aller" class="form-control" value="{{ substr($location->heure_aller, 0, 5) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Date Retour</label>
                        <input type="date" name="date_retour" class="form-control" value="{{ $location->date_retour }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Heure Retour</label>
                        <input type="time" name="heure_retour" class="form-control" value="{{ substr($location->heure_retour, 0, 5) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Montant par jour (FCFA)</label>
                    <input type="number" name="montant_un" class="form-control" value="{{ $location->montant_un }}" required>
                </div>

                <div class="mb-3">
                    <label>Statut</label>
                    <select name="statut" class="form-control" required>
                        <option value="Disponible" {{ $location->statut == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="Loué" {{ $location->statut == 'Loué' ? 'selected' : '' }}>Loué</option>
                        <option value="Terminé" {{ $location->statut == 'Terminé' ? 'selected' : '' }}>Terminé</option>
                    </select>
                </div>

                <button class="btn btn-primary w-100">💾 Enregistrer les modifications</button>

            </form>

        </div>
    </div>
</div>

@endsection