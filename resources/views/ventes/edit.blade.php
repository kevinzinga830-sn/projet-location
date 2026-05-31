@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>✏ Modifier Vente</h2>

        <!-- BOUTON RETOUR -->
        <a href="{{ route('ventes.index') }}"
           class="btn btn-secondary">
            ← Retour
        </a>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <form method="POST"
                  action="{{ route('ventes.update', $vente->id) }}">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nom Client</label>

                    <input type="text"
                           name="nom_client"
                           class="form-control"
                           value="{{ $vente->nom_client }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Marque Véhicule</label>

                    <input type="text"
                           name="marque_vehicule"
                           class="form-control"
                           value="{{ $vente->marque_vehicule }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Modèle Véhicule</label>

                    <input type="text"
                           name="modele_vehicule"
                           class="form-control"
                           value="{{ $vente->modele_vehicule }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Prix Vente</label>

                    <input type="number"
                           name="prix_vente"
                           class="form-control"
                           value="{{ $vente->prix_vente }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Date Vente</label>

                    <input type="date"
                           name="date_heure_vente"
                           class="form-control"
                           value="{{ $vente->date_heure_vente }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Prénom Vendeur</label>

                    <input type="text"
                           name="vendeur_prenom"
                           class="form-control"
                           value="{{ $vente->vendeur_prenom }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>Nom Vendeur</label>

                    <input type="text"
                           name="vendeur_nom"
                           class="form-control"
                           value="{{ $vente->vendeur_nom }}"
                           required>
                </div>

                <button type="submit"
                        class="btn btn-primary">
                    💾 Modifier Vente
                </button>

            </form>

        </div>

    </div>

</div>

@endsection