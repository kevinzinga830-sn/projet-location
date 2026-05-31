@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-dark text-white p-3" style="border-radius: 15px 15px 0 0;">
                    <h4 class="mb-0"><i class="fas fa-shopping-cart me-2"></i> Enregistrer une vente</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('ventes.store') }}" method="POST">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Client</label>
                                <input list="clientsList" name="nom_client" class="form-control" placeholder="Taper le nom ou choisir..." required>
                                <datalist id="clientsList">
                                    @foreach($clients as $c)
                                        <option value="{{ $c->prenom }} {{ $c->nom }}">
                                    @endforeach
                                </datalist>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Marque du véhicule</label>
                                <input type="text" name="marque_vehicule" class="form-control" placeholder="Ex: Toyota" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Modèle du véhicule</label>
                                <input type="text" name="modele_vehicule" class="form-control" placeholder="Ex: RAV4" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Prix de vente (XOF)</label>
                                <input type="number" name="prix_vente" class="form-control" placeholder="Ex: 5000000" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Date de vente</label>
                                <input type="date" name="date_heure_vente" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">Prénom Vendeur</label>
                                <input type="text" name="vendeur_prenom" class="form-control" placeholder="Prénom" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">Nom Vendeur</label>
                                <input type="text" name="vendeur_nom" class="form-control" placeholder="Nom" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between pt-3 border-top">
                            <a href="{{ route('ventes.index') }}" class="btn btn-outline-secondary px-4">Annuler</a>
                            <button type="submit" class="btn btn-dark px-5 shadow">Confirmer la vente</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection