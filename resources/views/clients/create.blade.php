@extends('layouts.app')

@section('content')

<div class="container py-5">

    <div class="card shadow border-0 rounded-4">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Ajouter un Client</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('clients.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <!-- PRÉNOM -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Prénom</label>
                        <input type="text"
                               name="prenom"
                               class="form-control"
                               placeholder="Entrer le prénom"
                               required>
                    </div>

                    <!-- NOM -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nom</label>
                        <input type="text"
                               name="nom"
                               class="form-control"
                               placeholder="Entrer le nom"
                               required>
                    </div>

                    <!-- TELEPHONE -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Téléphone</label>
                        <input type="text"
                               name="telephone"
                               class="form-control"
                               placeholder="771252670"
                               required>
                    </div>

                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn btn-success px-5">
                        Enregistrer
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection